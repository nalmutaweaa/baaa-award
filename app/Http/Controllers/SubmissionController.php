<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;
use App\Models\Setting;


class SubmissionController extends Controller
{
    public function create()
    {
        if (Setting::submissionsClosed()) {
            return view('closed'); #admin closed the submissions
        }
        return view('register');
    }
    
    public function store(Request $request)
    {
        if (Setting::submissionsClosed()) {
            return view('closed'); #closed while they were filling the form
        }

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
        'team_members' => 'nullable|required_if:submission_type,group|string|max:1000',
        'research' => 'required|file|mimes:pdf|max:10240',
        'presentation' => 'required|file|mimes:pdf|max:20480',
        'comment' => 'nullable|string|max:255',
        'terms' => 'accepted',
        
            

        ]);

        // 
        $validatedData['research_path']= $request->file('research')->store('submissions');
        $validatedData['presentation_path']= $request->file('presentation')->store('submissions');
        
        $submission = Submissions::create($validatedData);

        return redirect('/register/thank-you')->with('submission_id', $submission->id);
    }

    #confirmation page after submitting
    public function thankYou()
    {
        $id = session('submission_id');
        if (!$id) {
            return redirect('/'); #opened directly or refreshed, nothing to show
        }
        return view('thank-you', compact('id'));
    }
}
