<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobApplicationUpdateRequest;
use App\Models\JopApplication;
use Illuminate\Http\Request;

class JobApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Active
        $query = JopApplication::latest();

        //Archive
        if ($request->input('archived') == 'true') {
            $query->onlyTrashed();
        }

        $jobApplications = $query->paginate(10)->onEachSide(1);
        return view('job-application.index', compact('jobApplications'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobApplications = JopApplication::findOrFail($id);
        return view('job-application.show', compact('jobApplications'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jobApplications = JopApplication::findOrFail($id);
        return view('job-application.edit', compact('jobApplications'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobApplicationUpdateRequest $request, string $id)
    {
        $jobApplication = JopApplication::findOrFail($id);
        $jobApplication->update([
            'status' =>$request->input('status'),
        ]);

        if ($request->query('redirectToList') == 'false') {
            return redirect()->route('job-applications.show', $id)->with('success', 'Job applicant status updated successfully.');
        }
        return redirect()->route('job-applications.index')->with('success', 'Job applicant status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jobApplication = JopApplication::findOrFail($id);
        $jobApplication->delete();
        return redirect()->route('job-applications.index')->with('success', 'Job application deleted successfully.');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $jobApplication = JopApplication::withTrashed()->findOrFail($id);
        $jobApplication->restore();
        return redirect()->route('job-applications.index' , ['archived' => 'true'])->with('success', 'Job application restored successfully.');
    }
}
