<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobCategory;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Models\User;
use Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // seed the root admin

        User::firstOrCreate([
            "email" => "admin@admin.com"
        ], [
            "name" => "Admin",
            "password" => Hash::make("123123123"),
            "role" => "admin",
            "email_verified_at" => now(),
        ]);

        // seeding data for testing
        $jobData = json_decode(file_get_contents(database_path("data/job_data.json")), true);
        $jobApplication = json_decode(file_get_contents(database_path("data/job_applications.json")), true);

        //crate job categories
        foreach ($jobData["jobCategories"] as $category) {
            JobCategory::firstOrCreate([
                "name" => $category
            ]);
        }
        //crate job categories
        foreach ($jobData["companies"] as $company) {

            //create company owner
            $companyOwner = User::firstOrCreate([
                "email" => fake()->unique()->safeEmail(),
            ], [
                "name" => fake()->name(),
                "password" => Hash::make("123123123"),
                "role" => "company-owner",
                "email_verified_at" => now(),
            ]);

            Company::firstOrCreate([
                "name" => $company["name"],
            ], [
                "address" => $company["address"],
                "industry" => $company["industry"],
                "website" => $company["website"],
                "ownerId" => $companyOwner->id,
            ]);
        }

        foreach ($jobData["jobVacancies"] as $jobVacancy) {

            $company = Company::where(
                "name",
                $jobVacancy["company"]
            )->firstOrFail();

            $jobCategory = JobCategory::firstOrCreate([
                "name" => $jobVacancy["category"],
            ]);

            JobVacancy::firstOrCreate([
                "title" => $jobVacancy["title"],
                "companyId" => $company->id,
                "categoryId" => $jobCategory->id,
            ], [
                "description" => substr($jobVacancy["description"], 0, 255),
                "location" => $jobVacancy["location"],
                "salary" => $jobVacancy["salary"],
                "type" => $jobVacancy["type"] === "Full-time"
                    ? "Full-Time"
                    : $jobVacancy["type"],
            ]);
        }

        foreach ($jobApplication["jobApplications"] as $application) {
            $jobVacancy = JobVacancy::inRandomOrder()->firstOrFail();

            $applicant = User::createOrFirst([
                "email" => fake()->unique()->safeEmail(),
            ], [
                "name" => fake()->name(),
                "password" => Hash::make("12345678"),
                "role" => "job-seeker",
                "email_verified_at" => now(),
            ]);

            $resume = Resume::create([
                'userId' => $applicant->id,
                'fileName' => $application['resume']['filename'],
                'fileUrl' => $application['resume']['fileUri'],
                'contactDetails' => $application['resume']['contactDetails'],
                'summary' => $application['resume']['summary'],
                'skills' => $application['resume']['skills'],
                'experience' => $application['resume']['experience'],
                'education' => $application['resume']['education'],
            ]);

            JobApplication::create([
                'jobId' => $jobVacancy->id,
                'userId' => $applicant->id,
                'resumeId' => $resume->id,
                'status' => $application['status'] === 'accepted'
                    ? 'approved'
                    : $application['status'],
                'aiGeneratedScore' => $application['aiGeneratedScore'],
                'aiGeneratedFeedback' => $application['aiGeneratedFeedback'],
            ]);
        }
    }

}

