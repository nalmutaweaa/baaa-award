<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class JudgeController extends Controller
{
    #list judges + add form
    public function index()
    {
        $judges = User::where('role', 'judge')->orderBy('panel')->get();
        return view('admin.judge', compact('judges'));
    }

    #add a judge
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'pin' => 'required|digits:4',
            'panel' => 'required|integer|min:1',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['pin'],
            'role' => 'judge',
            'panel' => $data['panel'],
        ]);

        return redirect('/admin/judges')->with('success', 'Judge added.');
    }

    #delete a judge
    public function destroy($id)
    {
        User::where('role', 'judge')->findOrFail($id)->delete();
        return redirect('/admin/judges')->with('success', 'Judge deleted. Their scores are kept.');
    }
}