<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobVacancy->title }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />
        {{-- back button --}}
        <a href="{{ route('job-vacancies.index') }}"
            class="inline-block mb-2 bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
            ← Back
        </a>

        {{-- wrabber --}}
        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            {{-- jobVacancy details --}}
            <div>
                <h3 class="text-lg font-bold">Job vacancy Informations</h3>
                <p> <strong>Owner</strong> : {{ $jobVacancy->company->name }}</p>
                <p> <strong>Address</strong> : {{ $jobVacancy->location }}</p>
                <p> <strong>Type</strong> : {{ $jobVacancy->type }}</p>
                <p> <strong>Salary</strong> : ${{ number_format($jobVacancy->salary, 2) }}</p>
                <p> <strong>Description</strong> : {{ $jobVacancy->description }}</p>
            </div>

            {{-- Edit and Archive buttons --}}
            <div class="flex justify-end mt-4 mb-6 space-x-4">
                <a href="{{ route('job-vacancies.edit', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => 'false']) }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                    Edit
                </a>

                @if ($jobVacancy->archived)
                    <form action="{{ route('job-vacancies.restore', $jobVacancy->id) }}" method="POST" class="ml-2">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 focus:outline-none focus:ring focus:ring-green-500">
                            Restore
                        </button>
                    </form>
                @else
                    <form action="{{ route('job-vacancies.destroy', $jobVacancy->id) }}" method="POST" class="ml-2">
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
                        <a href="{{ route('job-vacancies.show', ['job_vacancy' => $jobVacancy->id, 'tab' => 'applications']) }}"
                            class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'applications' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}">Applications</a>
                    </li>
                </ul>
            </div>
            {{-- Tabs Content --}}
            <div>

                {{-- Applications Tab --}}
                <div class="{{ request('tab') == 'applications' || request('tab') == '' ? 'block' : 'hidden' }}"
                    id="applications">
                    <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Applicant Name</th>
                                <th class="py-2 px-4 text-left bg-gray-100">Job Title</th>
                                <th class="py-2 px-4 text-left bg-gray-100">Status</th>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jobVacancy->jopApplications as $application)
                                <tr>
                                    <td class="py-2 px-4 border-b">{{ $application->user->name }}</td>
                                    <td class="py-2 px-4 border-b">{{ $application->jopVacancy->title }}</td>
                                    <td class="py-2 px-4 border-b">{{ $application->status }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <a href="{{ route('job-applications.show', $application->id) }}"
                                            class="text-blue-500 hover:text-blue-800 hover:underline">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-2 px-4 text-center">No applications yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                </div>
            </div>
        </div>
</x-app-layout>