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
            'supervisor_name' => 'required|string|max:255',
            'research_title' => 'required|string|max:255',
            'comment' => 'nullable|string|max:1000',
        ]);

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

        #chosen panel from dropdown, first panel by default
        $panel = $request->query('panel', $panels->first());

        #judges of this panel
        $judges = User::where('role', 'judge')->where('panel', $panel)->get();

        #submissions with their scores and average, highest first
        $submissions = Submissions::where('panel', $panel)
            ->with('scores')
            ->withAvg('scores', 'score')
            ->withCount('scores')
            ->orderByDesc('scores_avg_score')
            ->get();

        return view('admin.results', compact('panels', 'panel', 'judges', 'submissions'));
    }
}