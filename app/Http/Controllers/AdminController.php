<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Score;
use App\Models\Setting;

class AdminController extends Controller
{
    #to show all submissions
    public function index()
    {
        $submissions = Submissions::all();
        return view('admin.submissions', compact('submissions'));
    }

    #open pdf in browser
    public function openPdf($id)
    {
        $submission = Submissions::findOrFail($id);
        return Storage::response($submission->research_path);
    }

    //OPEN / CLOSE SUBMISSIONS
    public function toggleSubmissions()
    {
        $closed = Setting::submissionsClosed();
        Setting::updateOrCreate(['key' => 'submissions_closed'], ['value' => $closed ? '0' : '1']);

        return redirect('/admin')->with('success', $closed ? 'Submissions are now open.' : 'Submissions are now closed.');
    }

    //EDIT
    public function edit($id)
    {
        $submission = Submissions::findOrFail($id);
        return view('admin.edit', compact('submission'));
    }

    //UPDATE
    public function update(Request $request, $id)
    {
        $submission = Submissions::findOrFail($id);

        $validatedData = $request->validate([
        'full_name' => 'required|string|max:255',
        'phone' => 'required|digits:8',
        'email' => 'required|email|max:255',
        'cpr' => 'required|digits:9',
        'university' => 'required|string|max:255',
        'college' => 'required|string|max:255',
        'academic_level' => 'required|in:Bachelor,Master',
        'supervisor_name' => 'required|string|max:255',
        'research_title' => 'required|string|max:255',
        'submission_type' => 'required|in:individual,group',
        'team_members' => 'nullable|string|max:1000',
        'panel' => 'nullable|integer|min:1',
        'comment' => 'nullable|string|max:255',

        ]);

         if ($submission->panel != $validatedData['panel'] && $submission->scores()->count() > 0) {
        return back()->with('error', 'This submission already has scores, so its panel cannot be changed.');
    }

    $submission->update($validatedData);

    return redirect("/admin/submissions")->with('success', 'Submission updated successfully.');

    }

    //DESTROY (soft delete)
    public function destroy($id)
    {
        $submission = Submissions::findOrFail($id);
        $submission->delete();
        return redirect("/admin/submissions")->with('success', 'Submission deleted successfully.');
    }

    //TRASH
    public function trash()
    {
        $submissions = Submissions::onlyTrashed()->latest('deleted_at')->get();
        return view('admin.trash', compact('submissions'));
    }

    //RESTORE
    public function restore($id)
    {
        Submissions::onlyTrashed()->findOrFail($id)->restore();
        return redirect("/admin/trash")->with('success', 'Submission restored successfully.');
    }

    //PANEL ASSIGNMENT
    #divide submissions between panels
    public function assignPanels()
    {
    #panel numbers from the judges
    $panels = User::where('role', 'judge')->whereNotNull('panel')->distinct()->orderBy('panel')->pluck('panel');

    if ($panels->isEmpty()) {
        return redirect('/admin/judges')->with('error', 'Add judges first.');
    }

    #only submissions that were not sent yet
    $newSubmissions = Submissions::whereNull('panel')->orderBy('id')->get();

    if ($newSubmissions->isEmpty()) {
        return redirect('/admin/judges')->with('error', 'No new submissions to send.');
    }

    #how many each panel already has, like [1 => 10, 2 => 9, 3 => 10]
    $counts = [];
    foreach ($panels as $panel) {
        $counts[$panel] = Submissions::where('panel', $panel)->count();
    }

    #give each new one to the panel with the fewest
    foreach ($newSubmissions as $submission) {
        $smallest = array_search(min($counts), $counts);
        $submission->panel = $smallest;
        $submission->save();
        $counts[$smallest]++;
    }

    return redirect('/admin/judges')->with('success', $newSubmissions->count() . ' new submissions sent to the judges.');
}

    //RESULTS
    #results per panel
    public function results(Request $request)
    {
    #panels come from the judges
        $panels = User::where('role', 'judge')->whereNotNull('panel')->distinct()->orderBy('panel')->pluck('panel');

        #how many judges each panel has, like [1 => 2, 2 => 2, 3 => 2]
        $judgeCounts = User::where('role', 'judge')->selectRaw('panel, count(*) as total')->groupBy('panel')->pluck('total', 'panel');

        #chosen from dropdown, all by default
        $panel = $request->query('panel', 'all');

        $query = Submissions::whereNotNull('panel')
            ->with('scores.user')
            ->withAvg('scores', 'score')
            ->withCount('scores');

        if ($panel !== 'all') {
            $query->where('panel', $panel);
        }

        $submissions = $query->orderBy('panel')->orderByDesc('scores_avg_score')->get();

        #rank inside each panel (1, 2, 3...)
        foreach ($submissions->groupBy('panel') as $items) {
            foreach ($items->values() as $i => $submission) {
                $submission->rank = $i + 1;
            }
        }

        return view('admin.results', compact('panels', 'panel', 'judgeCounts', 'submissions'));
        }
        #open the presentation pdf in browser
        public function openPresentation($id)
        {
            $submission = Submissions::findOrFail($id);
            return Storage::response($submission->presentation_path);
        }
          //EXPORT
    #export the ticked submissions as a csv file (opens in excel)
    public function exportCsv(Request $request)
    {
        $ids = $request->input('ids', []); #ticked ids, empty list if none

        if (empty($ids)) {
            return back()->with('error', 'Select at least one submission to export.');
        }

        #only the ticked submissions, with scores and average
        $submissions = Submissions::whereIn('id', $ids)
            ->with('scores.user')
            ->withAvg('scores', 'score')
            ->orderBy('panel')
            ->orderByDesc('scores_avg_score')
            ->get();

        return response()->streamDownload(function () use ($submissions) {
            $file = fopen('php://output', 'w'); #write straight into the download
            fwrite($file, "\xEF\xBB\xBF"); #so excel reads arabic names correctly

            #header row
            fputcsv($file, ['Panel', 'ID', 'Name', 'Email', 'Phone', 'University', 'Level', 'Research Title', 'Scores', 'Average']);

            #one row per submission
            foreach ($submissions as $s) {
                $scores = $s->scores->map(fn ($sc) => ($sc->user->name ?? 'Deleted judge') . ': ' . ($sc->flagged ? 'issue' : $sc->score))->implode(' | ');

                fputcsv($file, [
                    $s->panel, $s->id, $s->full_name, $s->email, $s->phone,
                    $s->university, $s->academic_level, $s->research_title,
                    $scores, $s->scores_avg_score ? number_format($s->scores_avg_score, 2) : '-',
                ]);
            }

            fclose($file);
        }, 'results.csv');
    }
}  
    