<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Score;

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
        'comment' => 'nullable|string|max:1000',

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
        #stop if judging already started
        if (Score::count() > 0) {
            return redirect('/admin/judges')->with('error', 'Judging has started. Panels cannot be changed.');
        }

        #get the panel numbers from the judges
        $panels = User::where('role', 'judge')->whereNotNull('panel')->distinct()->orderBy('panel')->pluck('panel');

        if ($panels->isEmpty()) {
            return redirect('/admin/judges')->with('error', 'Add judges first.');
        }

        $submissions = Submissions::orderBy('id')->get();

        foreach ($submissions as $index => $submission) {
            $submission->panel = $panels[$index % $panels->count()];
            $submission->save();
        }

        return redirect('/admin/judges')->with('success', 'Submissions sent to ' . $panels->count() . ' panels.');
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
        #download the presentation
        public function openPresentation($id)
        {
            $submission = Submissions::findOrFail($id);
            return Storage::download($submission->presentation_path);
        }
    }