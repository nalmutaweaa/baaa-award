<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    #admin
    \App\Models\User::create(['name' => 'Admin', 'email' => 'admin@baaa.com', 'password' => 'Admin123', 'role' => 'admin']);

    #test judges (2 per panel)
    \App\Models\User::create(['name' => 'Judge One', 'email' => 'j1@test.com', 'password' => '1111', 'role' => 'judge', 'panel' => 1]);
    \App\Models\User::create(['name' => 'Judge Two', 'email' => 'j2@test.com', 'password' => '2222', 'role' => 'judge', 'panel' => 1]);
    \App\Models\User::create(['name' => 'Judge Three', 'email' => 'j3@test.com', 'password' => '3333', 'role' => 'judge', 'panel' => 2]);
    \App\Models\User::create(['name' => 'Judge Four', 'email' => 'j4@test.com', 'password' => '4444', 'role' => 'judge', 'panel' => 2]);
    \App\Models\User::create(['name' => 'Judge Five', 'email' => 'j5@test.com', 'password' => '5555', 'role' => 'judge', 'panel' => 3]);
    \App\Models\User::create(['name' => 'Judge Six', 'email' => 'j6@test.com', 'password' => '6666', 'role' => 'judge', 'panel' => 3]);



    #copy the test pdf into private storage
Storage::put('submissions/sample.pdf', file_get_contents(database_path('seeders/sample.pdf')));

#6 test submissions (2 per panel)
$titles = [
    'Impact of AI on Auditing',
    'IFRS 16 Adoption in Bahrain',
    'Islamic Banking Disclosures',
    'Fraud Detection in SMEs',
    'ESG Reporting Practices',
    'Cloud Accounting Adoption',
];

foreach ($titles as $i => $title) {
    \App\Models\Submissions::create([
        'full_name' => 'Student ' . ($i + 1),
        'phone' => '3600000' . ($i + 1),
        'email' => 'student' . ($i + 1) . '@test.com',
        'cpr' => '00000000' . ($i + 1),
        'university' => ['UOB', 'AUBH', 'RUW'][$i % 3],
        'college' => 'Business',
        'supervisor_name' => 'Dr. Test',
        'research_title' => $title,
        'research_path' => 'submissions/sample.pdf',
        'presentation_path' => 'submissions/sample.pdf',
        'academic_level' => 'Bachelor',
        'submission_type' => 'individual',  
    ]);
}
    }
}
