<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @property string $address
 * @property string $industry
 * @property string|null $website
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $ownerId
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopApplication> $jobApplications
 * @property-read int|null $job_applications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopVacancy> $jopVacancies
 * @property-read int|null $jop_vacancies_count
 * @property-read \App\Models\User|null $owner
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereIndustry($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereOwnerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Company withoutTrashed()
 */
	class Company extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $status
 * @property float $aiGenratedScore
 * @property string|null $aiGeneratedFeedback
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $jopVacancyId
 * @property string $userId
 * @property string $resumeId
 * @property-read \App\Models\JopVacancy|null $jopVacancy
 * @property-read \App\Models\Resume|null $resume
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereAiGeneratedFeedback($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereAiGenratedScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereJopVacancyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereResumeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopApplication withoutTrashed()
 */
	class JopApplication extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopVacancy> $jopVacancies
 * @property-read int|null $jop_vacancies_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopCategory withoutTrashed()
 */
	class JopCategory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $title
 * @property string $description
 * @property string $location
 * @property string $salary
 * @property string $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $jopCategoryId
 * @property string $companyId
 * @property int $viewCount
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopApplication> $jopApplications
 * @property-read int|null $jop_applications_count
 * @property-read \App\Models\JopCategory|null $jopCategory
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereJopCategoryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereSalary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy whereViewCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|JopVacancy withoutTrashed()
 */
	class JopVacancy extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $filename
 * @property string $fileUrl
 * @property string $contactDetails
 * @property string $education
 * @property string $experience
 * @property string $skills
 * @property string $summary
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string $userId
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopApplication> $jopApplications
 * @property-read int|null $jop_applications_count
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereContactDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereEducation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereExperience($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereFileUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereFilename($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereSkills($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereSummary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Resume withoutTrashed()
 */
	class Resume extends \Eloquent {}
}

namespace App\Models{
/**
 * @property string $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $role
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property string|null $last_login_at
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JopApplication> $jopApplications
 * @property-read int|null $jop_applications_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Resume> $resumes
 * @property-read int|null $resumes_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

