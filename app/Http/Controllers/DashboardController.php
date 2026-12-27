<?php

namespace App\Http\Controllers;

use App\Models\JopApplication;
use Illuminate\Http\Request;
use App\Models\JopVacancy;
use App\Models\User;
use Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if(Auth::user()->role == 'admin'){
            $analyticsData = $this->adminDashboard();
        } else {
            $analyticsData = $this->companyOwnerDashboard();
        }

        return view('dashboard.index', compact(['analyticsData']));
    }
    private function adminDashboard(){
        //last 30 days
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->where('role', 'jop-seeker')->count();


        $totalJobs = JopVacancy::whereNull('deleted_at')->count();

        $totalApplications = JopApplication::whereNull('deleted_at')->count();


        //most applied jobs
        $mostAppliedJobs = JopVacancy::withCount('jopApplications as totalCount')
            ->whereNull('deleted_at')
            ->orderByDesc('totalCount')
            ->limit(5)
            ->get();

        //Convertion Rate
        $convertionRates = JopVacancy::withCount('jopApplications as totalCount')
            ->having('totalCount', '>', 0)
            ->whereNull('deleted_at')
            ->orderByDesc('totalCount')
            ->limit(5)
            ->get()
            ->each(
                function ($job) {

                    if ($job->viewCount) {
                        $job->conversionRate =
                            round($job->totalCount / $job->viewCount * 100, 2);
                    } else {
                        $job->conversionRate = 0;
                    }
                }
            );
        $analyticsData = [
            'activeUsers' => $activeUsers,
            'totalJobs' => $totalJobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $convertionRates
        ];

        return $analyticsData;
    }

    private function companyOwnerDashboard(){

        $company = Auth::user()->company;

        // filter active users by applying to jops of company 
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))->where('role', 'jop-seeker')
        ->whereHas('jopApplications', function ($query) use ($company) {
            $query->whereIn('jopVacancyId', $company->jopVacancies->pluck('id'));
            })
            ->count();

            // total jobs of company
            $totalJobs = $company->jopVacancies()->whereNull('deleted_at')->count();

            // total applications of company
            $totalApplications = JopApplication::whereNull('deleted_at')
            ->whereIn('jopVacancyId', $company->jopVacancies->pluck('id'))
            ->count();
            
            // most applied jobs of company
            $mostAppliedJobs = JopVacancy::withCount('jopApplications as totalCount')
            ->whereNull('deleted_at')
            ->whereIn('id', $company->jopVacancies->pluck('id'))
            ->orderByDesc('totalCount')
            ->limit(5)
            ->get();

        //Convertion Rate of company
        $conversionRate = JopVacancy::withCount('jopApplications as totalCount')
            ->having('totalCount', '>', 0)
            ->whereNull('deleted_at')
            ->whereIn('id', $company->jopVacancies->pluck('id'))
            ->orderByDesc('totalCount')
            ->limit(5)
            ->get()
            ->map(function ($job){
                if ($job->viewCount > 0) {
                    $job->conversionRate = round($job->totalCount / $job->viewCount * 100, 2);
                } else {
                    $job->conversionRate = 0;
                }
                return $job;
            });

        $analyticsData =[
            'activeUsers' => $activeUsers ,
            'totalJobs' => $totalJobs ,
            'totalApplications' => $totalApplications ,
            'mostAppliedJobs' => $mostAppliedJobs ,
            'conversionRates' => $conversionRate
        ];
        return $analyticsData;
    }
}

