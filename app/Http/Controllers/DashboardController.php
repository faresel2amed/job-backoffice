<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role == "admin") {
            $analytics = $this->adminDashboard();
        } else {
            $analytics = $this->companyDashboard();
        }
        return view("dashboard.index", compact("analytics"));
    }

    private function adminDashboard()
    {
        //Last 30 days active users (job-seekers)
        $activeUsers = User::where("last_login_at", ">=", now()->subDays(30))
            ->where("role", "=", "job-seeker")
            ->count();

        //Total jobs (not deleted)
        $totalJobs = JobVacancy::whereNull("deleted_at")->count();

        //Total Applications (not-deleted)
        $totalApplications = JobApplication::whereNull("deleted_at")->count();


        //Most applied jobs
        $mostAppliedJobs = JobVacancy::withCount("jobApplication as totalCount")
            ->whereNull("deleted_at")
            ->orderByDesc("totalCount")
            ->limit(5)
            ->get();

        //Conversion rate
        $conversionRates = JobVacancy::withCount("jobApplication as totalCount")
            ->having("totalCount", ">", 0)
            ->orderByDesc("totalCount")
            ->limit(5)
            ->get()
            ->map(function ($job) {
                if ($job->viewCount > 0) {
                    $job->conversionRate = round($job->totalCount / $job->viewCount * 100, 2);
                } else {
                    $job->conversionRate = 0;
                }
                return $job;
            });

        $analytics = [
            "activeUsers" => $activeUsers,
            "totalJobs" => $totalJobs,
            "totalApplications" => $totalApplications,
            "mostAppliedJobs" => $mostAppliedJobs,
            "conversionRates" => $conversionRates,

        ];

        return $analytics;
    }

    private function companyDashboard()
    {
        $company = auth()->user()->company;
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))
            ->where('role', 'job-seeker')
            ->whereHas('jobApplication.jobVacancy', function ($query) use ($company) {
                $query->where('companyId', $company->id);
            })
            ->count();
        //Total jobs
        $totalJobs = $company->jobVacancy()->count();
        //Total applications
        $totalApplications = JobApplication::whereHas('jobVacancy', function ($query) use ($company) {
            $query->where('companyId', $company->id);
        })->count();
        // most applied jobs of the company
        $mostAppliedJobs = JobVacancy::withCount("jobApplication as totalCount")
            ->where("companyId", $company->id)
            ->limit(5)
            ->orderByDesc("totalCount")
            ->get();
        // conversion rates of the company
        $conversionRates = JobVacancy::withCount("jobApplication as totalCount")
            ->where("companyId", $company->id)
            ->having("totalCount", ">", 0)
            ->limit(5)
            ->orderByDesc("totalCount")
            ->get()
            ->map(function ($job) {
                $job->conversionRate = $job->viewCount > 0
                    ? round($job->totalCount / $job->viewCount * 100, 2)
                    : 0;
                return $job;
            });
        $analytics = [
            'activeUsers' => $activeUsers,
            'totalJobs' => $totalJobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $conversionRates
        ];
        return $analytics;
    }
}
