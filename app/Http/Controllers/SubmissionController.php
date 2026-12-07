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
            'supervisor_name' => 'required|string|max:255',
            'research_title' => 'required|string|max:255',
            'research' => 'required|file|mimes:pdf|max:10240', 
            'comment' => 'nullable|string|max:1000'
        ]);

        // 
        $validatedData['research_path']= $request->file('research')->store('submissions');
        
        $submission = Submissions::create($validatedData);

        return redirect('/register')
                ->with('success', 'Thank you! Your submission ID is ' . $submission->id);
    }
}
