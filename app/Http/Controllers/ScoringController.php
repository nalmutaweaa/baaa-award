<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;
use App\Models\Score;
use Illuminate\Support\Facades\Storage;

class ScoringController extends Controller
{
   // display submissions for the logged-in judge 
    public function index()
    {
        $judge = auth()->user(); #logs in as judge
        $submissions = Submissions::where('panel',$judge->panel)->orderBy('id')->get(); 
        $myScores = Score::where('user_id', $judge->id)->get()->keyBy('submission_id');
        return view('judge.index', compact('judge', 'submissions', 'myScores')); #show these in the judge index page
    }
    // Save score
    public function store(Request $request, $id)
    {
        $submission = Submissions::where('panel', auth()->user()->panel)->findOrFail($id);
        #store 
        $data = $request->validate([
            'score' =>'nullable|required_unless:flagged,1|numeric|min:0|max:20', #out of 20
            'comments' => 'nullable|string|max:255',
        ]);
        $flagged = $request->has('flagged'); #ture if ticked

        Score::updateOrCreate(
            ['submission_id' => $submission->id, 'user_id' => auth()->id()],
            ['score' => $flagged ? null :$data['score'],
             'comments' => $data['comments'] ?? null,
             'flagged' => $flagged
             ]
        );

        return redirect('/judge')->with('success','Score saved for submission #' . $submission->id);
    }

    //open the presentation pdf, only for their own panel (judges don't see the full research)
    public function openPresentation($id)
    {
        $submission = Submissions::where('panel', auth()->user()->panel)->findOrFail($id);
        return Storage::response($submission->presentation_path);
    }
}
