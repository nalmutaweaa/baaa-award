<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Submissions;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    #to show all submissions
    public function index()
    {
        $submissions = Submissions::all();
        return view('admin', compact('submissions'));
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
         return view('edit', compact('submission'));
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
             'comment' => 'nullable|string|max:1000'
         ]);

         $submission->update($validatedData);

         return redirect("/admin")->with('success', 'Submission updated successfully.');
     }
     //DESTORY
    public function destroy($id)
    {
        $submission = Submissions::findOrFail($id);
        $submission->delete();
        return redirect("/admin")->with('success', 'Submission deleted successfully.');
    }

    // check trash (soft delete)
    public function trash()
    {
        $submissions = Submissions::onlyTrashed()->latest('deleted_at')->get();
        return view('trash', compact('submissions'));

    }
    // RESTORE
    public function restore($id)
    {
        Submissions::onlyTrashed()->findOrFail($id)->restore();
        return redirect("/admin/trash")->with('success', 'Submission restored successfully.');
    }
}
