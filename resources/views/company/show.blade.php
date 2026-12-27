<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $company->name }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />
        {{-- back button --}}
        @if (auth()->user()->role == 'admin')
            <div class="mb-6">
                <a href="{{ route('companies.index') }}"
                    class="inline-block mb-2 bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300">
                    ← Back
                </a>
            </div>
        @endif

        {{-- wrabber --}}
        <div class="w-full mx-auto p-6 bg-white rounded-lg shadow">
            {{-- company details --}}
            <div>
                <h3 class="text-lg font-bold">Company Informations</h3>
                <p> <strong>Owner</strong> : {{ $company->owner->name }}</p>
                <p> <strong>Email</strong> : {{ $company->owner->email }}</p>
                <p> <strong>Address</strong> : {{ $company->address }}</p>
                <p> <strong>Industry</strong> : {{ $company->industry }}</p>
                <p> <strong>Website</strong> : <a href="{{ $company->website }}" target="_blank"
                        class="text-blue-500 hover:text-blue-800 hover:underline">{{ $company->website }}</a></p>
            </div>

            {{-- Edit and Archive buttons --}}
            <div class="flex justify-end mt-4 mb-6 space-x-4">
                @if (auth()->user()->role == 'admin')
                    <a href="{{ route('companies.edit', ['company' => $company->id, 'redirectToList' => 'false']) }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Edit
                    </a>
                @else
                    <a href="{{ route('my-company.edit') }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Edit
                    </a>
                @endif
                

                @if ($company->archived)
                    <form action="{{ route('companies.restore', $company->id) }}" method="POST" class="ml-2">
                        @csrf
                        @method('PUT')
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 focus:outline-none focus:ring focus:ring-green-500">
                            Restore
                        </button>
                    </form>
                @else
                    @if (auth()->user()->role == 'admin')
                        <form action="{{ route('companies.destroy', $company->id) }}" method="POST" class="ml-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 focus:outline-none focus:ring focus:ring-red-500">
                                Archive
                            </button>
                        </form>
                    @endif
                @endif
            </div>
            @if (auth()->user()->role == 'admin')
                {{-- Tabs Navigation --}}
                <div class="mb-6">
                    <ul class="flex space-x-4">
                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'jobs']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'jobs' || request('tab') == '' ? 'border-b-2 border-blue-500' : '' }}">Jobs</a>
                        </li>
                        <li>
                            <a href="{{ route('companies.show', ['company' => $company->id, 'tab' => 'applications']) }}"
                                class="px-4 py-2 text-gray-800 font-semibold {{ request('tab') == 'applications' ? 'border-b-2 border-blue-500' : '' }}">Applications</a>
                        </li>
                    </ul>
                </div>
                {{-- Tabs Content --}}
                <div>
                    {{-- Job Tab --}}
                    <div class="{{ request('tab') == 'jobs' || request('tab') == '' ? 'block' : 'hidden' }}" id="jobs">
                        <table class="min-w-full bg-gray-50 rounded-lg shadow">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Title</th>
                                    <th class="py-2 px-4 text-left bg-gray-100">Location</th>
                                    <th class="py-2 px-4 text-left bg-gray-100">Type</th>
                                    <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    @foreach ($company->jopVacancies as $job)
                                        <tr>
                                            <td class="py-2 px-4 border-b ">{{ $job->title }}</td>
                                            <td class="py-2 px-4 border-b ">{{ $job->location }}</td>
                                            <td class="py-2 px-4 border-b ">{{ $job->type }}</td>
                                            <td class="py-2 px-4 border-b ">
                                                <a href="{{ route('job-vacancies.show', $job->id) }}"
                                                    class="text-blue-500 hover:text-blue-800 hover:underline">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Applications Tab --}}
                    <div class="{{ request('tab') == 'applications' ? 'block' : 'hidden' }}" id="applications">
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
                                @foreach ($company->jobApplications as $application)
                                    <tr>
                                        <td class="py-2 px-4 border-b">{{ $application->user->name }}</td>
                                        <td class="py-2 px-4 border-b">{{ $application->jopVacancy->title }}</td>
                                        <td class="py-2 px-4 border-b">{{ $application->status }}</td>
                                        <td class="py-2 px-4 border-b">
                                            <a href="{{ route('job-applications.show', $application->id) }}"
                                                class="text-blue-500 hover:text-blue-800 hover:underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </div>

                </div>
            @endif
        </div>
</x-app-layout>