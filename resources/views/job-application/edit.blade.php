<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Applicant Status') }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-4">

            <form method="POST" action="{{ route('job-applications.update', ['job_application' => $jobApplications->id, 'redirectToList' => request()->query('redirectToList')]) }}">
                @csrf
                @method('PUT')

                {{-- Job Application Details --}}
                <div class="mb-4 p-6 bg-gray-50 border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold mb-4">Job Application Details</h3>
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-semibold mb-2">Applicant Name:</label>
                        <span>{{ $jobApplications->user->name ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-gray-700 font-semibold mb-2"> Job Vacancy:</label>
                        <span>{{ $jobApplications->jobVacancy->title ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="block text-gray-700 font-semibold mb-2">Company:</label>
                        <span>{{ $jobApplications->jobVacancy->company->name ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="ai" class="block text-gray-700 font-semibold mb-2">AI Generated Score:</label>
                        <span>{{ $jobApplications->aiGenratedScore ?? 'N/A' }}</span>
                    </div>
                    <div class="mb-4">
                        <label for="salary" class="block text-gray-700 font-semibold mb-2">AI Generated Feedback:</label>
                        <span>{{ $jobApplications->aiGeneratedFeedback ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="block text-gray-700 font-semibold mb-2">Status:</label>
                        <select name="status" id="status" class="{{ $errors->has('status') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            <option value="">Select Status</option>
                            <option value="pending" {{ old('status', $jobApplications->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ old('status', $jobApplications->status) == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ old('status', $jobApplications->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        @error('status')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('job-applications.index') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Update Applicant Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>