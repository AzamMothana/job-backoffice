<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobVacancyCreateRequest;
use App\Http\Requests\JobVacancyUpdateRequest;
use App\Models\Company;
use App\Models\JopCategory;
use App\Models\JopVacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobVacancyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Active
        $query = JopVacancy::latest();

        if (Auth::user()->role == 'company-owner') {
            $query->where('companyId' , Auth::user()->company->id);
        }
        
        //Archive
        if ($request->input('archived') == 'true') {
            $query->onlyTrashed();
        }

        $jobvacancies = $query->paginate(10)->onEachSide(1);
        return view('job-vacancy.index', compact('jobvacancies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companies = Company::all();
        $jobcategories = JopCategory::all();
        return view('job-vacancy.create', compact('companies', 'jobcategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(JobVacancyCreateRequest $request)
    {
        $validatedData = $request->validated();
        JopVacancy::create($validatedData);
        return redirect()->route('job-vacancies.index')->with('success', 'Job vacancy created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        return view('job-vacancy.show', compact('jobVacancy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        $companies = Company::all();
        $jobcategories = JopCategory::all();
        return view('job-vacancy.edit', compact('jobVacancy', 'companies', 'jobcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(JobVacancyUpdateRequest $request, string $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        $validatedData = $request->validated();
        $jobVacancy->update($validatedData);

        if ($request->query('redirectToList') == 'false') {
            return redirect()->route('job-vacancies.show', $id)->with('success', 'Job vacancy updated successfully.');
        }
        return redirect()->route('job-vacancies.index')->with('success', 'Job vacancy updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $jobVacancy = JopVacancy::findOrFail($id);
        $jobVacancy->delete();
        return redirect()->route('job-vacancies.index')->with('success', 'Job vacancy deleted successfully.');
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $jobVacancy = JopVacancy::withTrashed()->findOrFail($id);
        $jobVacancy->restore();
        return redirect()->route('job-vacancies.index', ['archived' => 'true'])->with('success', 'Job vacancy restored successfully.');
    }
}
