<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\JopCategory;
use App\Models\Company;
use App\Models\JopVacancy;
use App\Models\JopApplication;
use App\Models\Resume;
use Faker\Factory as Faker;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $faker = Faker::create();
        // seed the root admin 
        User::firstOrCreate([
            'email' => 'admin@admin.com',
        ], [
            'name' => 'Admin',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'email_verified_at' => now()
        ]);

        // seed data to test with
        $jobData = json_decode(file_get_contents(database_path('data/job_data.json')), true);
        $jobApplications = json_decode(file_get_contents(database_path('data/job_applications.json')), true);

        //create job Categories
        foreach ($jobData['jobCategories'] as $category) {
            JopCategory::firstOrCreate([
                'name' => $category,
            ]);
        }

        //create company

        foreach ($jobData['companies'] as $company) {
            //create company Owner
            $companyOwner = User::firstOrCreate([
                'email' => $faker->unique()->safeEmail(),
            ], [
                'name' => $company['name'],
                'password' => Hash::make(12345678),
                'role' => 'company-owner',
                'email_verified_at' => now()
            ]);
            Company::firstOrCreate([
                'name' => $company['name'],
            ], [
                'address' => $company['address'],
                'industry' => $company['industry'],
                'website' => $company['website'],
                'ownerId' => $companyOwner->id
            ]);
        }

        //create jopvacancies
        foreach ($jobData['jobVacancies'] as $job) {

            //get the company id by name
            $company = Company::where('name', $job['company'])->firstOrFail();

            //get thcreated job category by name
            $jobCategory = JopCategory::where('name', $job['category'])->firstOrFail();

            JopVacancy::firstOrCreate([
                'title' => $job['title'],
                'companyId' => $company->id
            ], [
                'description' => $job['description'],
                'location' => $job['location'],
                'type' => $job['type'],
                'salary' => $job['salary'],
                'jopCategoryId' => $jobCategory->id,

            ]);
        }

        //create job applications
        foreach ($jobApplications['jobApplications'] as $application) {
            //get random job vacancy
            $jobVacancy = JopVacancy::inRandomOrder()->first();
            //create applicant (job-seeker)
            $applicant = User::firstOrCreate([
                'email' => $faker->unique()->safeEmail(),
            ], [
                'name' => $faker->name(),
                'password' => Hash::make(12345678),
                'role' => 'jop-seeker',
                'email_verified_at' => now()
            ]);

            //create resume for the applicant
            $resume = Resume::create([
                'userId' => $applicant->id,
                'filename' => $application['resume']['filename'],
                'fileUrl' => $application['resume']['fileUrl'],
                'contactDetails' => $application['resume']['contactDetails'],
                'summary' => $application['resume']['summary'],
                'skills' => $application['resume']['skills'],
                'experience' => $application['resume']['experience'],
                'education' => $application['resume']['education'],
            ]);

            //create job application
            JopApplication::create([
                'userId' => $applicant->id,
                'jopVacancyId' => $jobVacancy->id,
                'resumeId' => $resume->id,
                'status' => $application['status'],
                'aiGenratedScore' => $application['aiGenratedScore'],
                'aiGeneratedFeedback' => $application['aiGeneratedFeedback'],
            ]);
        }
    }
}
