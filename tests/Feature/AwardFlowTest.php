<?php

namespace Tests\Feature;

use App\Models\Score;
use App\Models\Submissions;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

#full journey: student submits -> admin sends to judges -> judges score -> admin sees results and exports
#runs on a temporary in-memory database (see phpunit.xml), so real data is never touched
class AwardFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private array $judges = []; #panel => [judge, judge]

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => 'secret123', 'role' => 'admin']);

        #6 judges, 2 per panel
        foreach ([1, 2, 3] as $panel) {
            foreach ([1, 2] as $n) {
                $this->judges[$panel][] = User::create([
                    'name' => "Judge {$panel}{$n}", 'email' => "j{$panel}{$n}@test.com",
                    'password' => '1234', 'role' => 'judge', 'panel' => $panel,
                ]);
            }
        }
    }

    private function formData(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Test Student',
            'phone' => '36000000',
            'email' => 'student@test.com',
            'cpr' => '012345678',
            'university' => 'UOB',
            'college' => 'Business',
            'academic_level' => 'Bachelor',
            'supervisor_name' => 'Dr. Test',
            'research_title' => 'Some research',
            'submission_type' => 'individual',
            'research' => UploadedFile::fake()->create('research.pdf', 200, 'application/pdf'),
            'presentation' => UploadedFile::fake()->create('slides.pdf', 200, 'application/pdf'),
            'terms' => '1',
        ], $overrides);
    }

    private function submit(array $overrides = [])
    {
        return $this->post('/register', $this->formData($overrides));
    }

    public function test_student_can_submit_and_sees_their_id()
    {
        $response = $this->submit();
        $submission = Submissions::first();

        $response->assertRedirect('/register/thank-you');
        $this->followRedirects($response)->assertSee('#' . $submission->id);
        Storage::assertExists($submission->research_path);
        Storage::assertExists($submission->presentation_path);
    }

    public function test_powerpoint_presentation_is_rejected()
    {
        $this->submit(['presentation' => UploadedFile::fake()->create('slides.pptx', 200)])
            ->assertSessionHasErrors('presentation');
        $this->assertSame(0, Submissions::count());
    }

    public function test_group_submission_needs_team_members()
    {
        $this->submit(['submission_type' => 'group'])->assertSessionHasErrors('team_members');
        $this->submit(['submission_type' => 'group', 'team_members' => "A\nB"])->assertRedirect('/register/thank-you');
    }

    public function test_full_journey_from_submission_to_csv()
    {
        #7 students submit
        for ($i = 1; $i <= 7; $i++) {
            $this->submit(['research_title' => "Research $i"]);
        }
        $this->assertSame(7, Submissions::count());

        #admin sends them to the judges: divided 3/2/2
        $this->actingAs($this->admin)->post('/admin/assign-panels')->assertRedirect('/admin/judges');
        $counts = Submissions::selectRaw('panel, count(*) as c')->groupBy('panel')->pluck('c', 'panel')->all();
        $this->assertEquals([1 => 3, 2 => 2, 3 => 2], $counts);

        #a late submission arrives and is sent to a panel with the fewest
        $this->submit(['research_title' => 'Late research']);
        $this->actingAs($this->admin)->post('/admin/assign-panels');
        $this->assertSame(2, Submissions::where('research_title', 'Late research')->value('panel'));

        #judge of panel 1 sees only panel 1
        $judge = $this->judges[1][0];
        $mine = Submissions::where('panel', 1)->first();
        $other = Submissions::where('panel', 2)->first();

        $this->actingAs($judge)->get('/judge')
            ->assertSee($mine->research_title)
            ->assertDontSee($other->research_title);
        $this->actingAs($judge)->get("/judge/presentation/{$mine->id}")->assertOk();
        $this->actingAs($judge)->get("/judge/presentation/{$other->id}")->assertNotFound();
        $this->actingAs($judge)->get('/admin/submissions')->assertForbidden();

        #both panel 1 judges score the same submission
        $this->actingAs($this->judges[1][0])->post("/judge/score/{$mine->id}", ['score' => 18, 'comments' => 'Good'])->assertRedirect('/judge');
        $this->actingAs($this->judges[1][1])->post("/judge/score/{$mine->id}", ['score' => 15])->assertRedirect('/judge');

        #invalid scores are refused
        $this->actingAs($judge)->post("/judge/score/{$mine->id}", ['score' => 25])->assertSessionHasErrors('score');
        $this->actingAs($judge)->post("/judge/score/{$mine->id}", ['score' => 10, 'comments' => str_repeat('a', 256)])->assertSessionHasErrors('comments');

        #a judge can change their score later (no duplicate rows)
        $this->actingAs($judge)->post("/judge/score/{$mine->id}", ['score' => 19]);
        $this->assertSame(2, Score::where('submission_id', $mine->id)->count());

        #a judge can report an issue without a score
        $flaggedOne = Submissions::where('panel', 1)->skip(1)->first();
        $this->actingAs($judge)->post("/judge/score/{$flaggedOne->id}", ['flagged' => '1', 'comments' => 'Name on slides'])->assertRedirect('/judge');

        #admin sees the average (19 + 15) / 2 = 17.00 for all panels and for panel 1
        $this->actingAs($this->admin)->get('/admin/results')->assertOk()->assertSee('17.00')->assertSee('Late research');
        $this->actingAs($this->admin)->get('/admin/results?panel=1')->assertSee('17.00')->assertDontSee('Late research');

        #admin exports the ticked submissions
        $csv = $this->actingAs($this->admin)->post('/admin/results/export', ['ids' => [$mine->id, $flaggedOne->id]]);
        $csv->assertOk();
        $content = $csv->streamedContent();
        $this->assertStringContainsString($mine->research_title, $content);
        $this->assertStringContainsString('17.00', $content);
        $this->assertStringContainsString('issue', $content);

        #admin opens both files of a submission
        $this->actingAs($this->admin)->get("/admin/open-pdf/{$mine->id}")->assertOk();
        $this->actingAs($this->admin)->get("/admin/open-presentation/{$mine->id}")->assertOk();
    }

    public function test_judge_and_admin_can_log_in()
    {
        $this->post('/login', ['email' => 'j11@test.com', 'password' => '1234'])->assertRedirect('/judge');
        $this->post('/logout');
        $this->post('/login', ['email' => 'admin@test.com', 'password' => 'secret123'])->assertRedirect('/admin');
    }

    public function test_guests_cannot_open_admin_or_judge_pages()
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/judge')->assertRedirect('/login');
    }

    public function test_admin_can_close_and_reopen_submissions()
    {
        $this->actingAs($this->admin)->post('/admin/toggle-submissions');
        $this->get('/register')->assertSee('Submissions are closed');
        $this->submit();
        $this->assertSame(0, Submissions::count());

        $this->actingAs($this->admin)->post('/admin/toggle-submissions');
        $this->submit()->assertRedirect('/register/thank-you');
        $this->assertSame(1, Submissions::count());
    }

    public function test_make_admin_command_creates_an_admin_who_can_log_in()
    {
        $this->artisan('make:admin')
            ->expectsQuestion('Admin name', 'BAAA Admin')
            ->expectsQuestion('Admin email', 'new-admin@test.com')
            ->expectsQuestion('Password (at least 8 characters)', 'StrongPass1')
            ->assertExitCode(0);

        $this->post('/login', ['email' => 'new-admin@test.com', 'password' => 'StrongPass1'])->assertRedirect('/admin');
    }

    public function test_deleting_a_judge_keeps_their_scores()
    {
        $this->submit();
        $this->actingAs($this->admin)->post('/admin/assign-panels');
        $submission = Submissions::first();
        $judge = $this->judges[$submission->panel][0];

        $this->actingAs($judge)->post("/judge/score/{$submission->id}", ['score' => 12]);
        $this->actingAs($this->admin)->delete("/admin/judges/{$judge->id}");

        $this->assertSame(1, Score::where('submission_id', $submission->id)->count());
        $this->actingAs($this->admin)->get('/admin/results')->assertSee('Deleted judge');
    }
}
