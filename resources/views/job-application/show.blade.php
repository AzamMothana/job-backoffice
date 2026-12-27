<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobApplications->user->name }} || Apllied to {{ $jobApplications->jobVacancy->title ?? 'N/A' }} ||
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />
        {{-- back button --}}
        <a href="{{ route('job-applications.index') }}"
            class="inline-block mb-2 bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
            ← Back
        </a>

        {{-- wrabber --}}
        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            {{-- jobApplication details --}}
            <div>
                <h3 class="text-lg font-bold">Job Application Details</h3>
                <p> <strong>Applicant</strong> : {{ $jobApplications->user->name }}</p>
                <p> <strong>Job vacancy</strong> : {{ $jobApplications->jobVacancy->title ?? 'N/A' }}</p>
                <p> <strong>Company</strong> : {{ $jobApplications->jobVacancy->company->name ?? 'N/A' }}</p>
                <p> <strong>status</strong> : <span class="@if($jobApplications->status == 'accepted') text-green-500 @elseif($jobApplications->status === 'rejected') text-red-500 @else text-gray-800 @endif capitalize">{{ $jobApplications->status }}</span></p>
                <p> <strong>resume</strong> :
                    <a class="text-blue-500 hover:text-blue-800 underline" href="{{ $jobApplications->resume->fileUrl }}"
                        target="_blank">
                        {{ $jobApplications->resume->fileUrl }}
                    </a>
                </p>
            </div>

            {{-- Edit and Archive buttons --}}
            <div class="flex justify-end mt-4 mb-6 space-x-4">
                <a href="{{ route('job-applications.edit', ['job_application' => $jobApplications->id, 'redirectToList' => 'false']) }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                    Edit
                </a>

                @if ($jobApplications->archived)
                    <form action="{{ route('job-applications.restore', $jobApplications->id) }}" method="POST" class="ml-2">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 focus:outline-none focus:ring focus:ring-green-500">
                            Restore
                        </button>
                    </form>
                @else
                    <form action="{{ route('job-applications.destroy', $jobApplications->id) }}" method="POST" class="ml-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 focus:outline-none focus:ring focus:ring-red-500">
                            Archive
                        </button>
                    </form>
                @endif
            </div>
            {{-- Tabs Navigation --}}
            <div class="mb-6">
                <ul class="flex space-x-4">
                    <li>
                        <a href="{{ route('job-applications.show', ['job_application' => $jobApplications->id, 'tab' => 'resume']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'resume' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}">Resume</a>
                    </li>

                    <li>
                        <a href="{{ route('job-applications.show', ['job_application' => $jobApplications->id, 'tab' => 'AIFeedback']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'AIFeedback' ? 'border-b-2 border-blue-500' : '' }}">AI
                            Feedback</a>
                    </li>
                </ul>
            </div>
            {{-- Tabs Content --}}
            <div>

                {{-- Applications Tab --}}
                <div class="{{ request('tab') == 'resume' || request('tab') == '' ? 'block' : 'hidden' }}" id="resume">
                    <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Summary</th>
                                <th class="py-2 px-4 text-left bg-gray-100">Skills</th>
                                <th class="py-2 px-4 text-left bg-gray-100">Experience</th>
                                <th class="py-2 px-4 text-left bg-gray-100">Education</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-2 px-4 border-b">{{ $jobApplications->resume->summary }}</td>
                                <td class="py-2 px-4 border-b">{{ $jobApplications->resume->skills }}</td>
                                <td class="py-2 px-4 border-b">{{ $jobApplications->resume->experience }}</td>
                                <td class="py-2 px-4 border-b">{{ $jobApplications->resume->education }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Ai Feedback Tab --}}
                <div class="{{ request('tab') == 'AIFeedback' ? 'block' : 'hidden' }}" id="AIFeedback">
                    <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Ai Score</th>
                                <th class="py-2 px-4 text-left bg-gray-100">FeedBack</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td class="py-2 px-4 border-b">{{ $jobApplications->aiGenratedScore }}</td>
                                    <td class="py-2 px-4 border-b">{{ $jobApplications->aiGeneratedFeedback }}</td>
                                </tr>                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</x-app-layout>