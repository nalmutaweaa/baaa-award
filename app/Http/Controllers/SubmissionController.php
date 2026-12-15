<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;


class SubmissionController extends Controller
{
    public function create()
    {
        return view('register');
    }
    
    public function store(Request $request)
    {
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
        'presentation' => 'required|file|extensions:pptx|max:20480',
        'comment' => 'nullable|string|max:1000',
        'terms' => 'accepted',
        
            

        ]);

        // 
        $validatedData['research_path']= $request->file('research')->store('submissions');
        $validatedData['presentation_path']= $request->file('presentation')->store('submissions');
        
        $submission = Submissions::create($validatedData);

        return redirect('/register')
                ->with('success', 'Thank you! Your submission ID is ' . $submission->id);
    }
}
