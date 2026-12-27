<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Vacancies {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />

        <div class="flex justify-end">
            <div class="flex  item-center space-x-4">
                @if (request()->input('archived') == 'true')

                    {{-- Active --}}
                    <a href="{{ route('job-vacancies.index') }}"
                        class="inline-flex item-center px-4 py-2 bg-black text-white rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Active Job Vacancies
                    </a>

                @else
                    {{-- Archive company button --}}
                    <a href="{{ route('job-vacancies.index', ['archived' => 'true'])  }}"
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 focus:outline-none focus:ring focus:ring-blue-500">
                        Archived Job Vacancies
                    </a>
                @endif


                {{-- job vacancy button --}}
                <a href="{{ route('job-vacancies.create') }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                    Add Job Vacancy
                </a>
            </div>
        </div>
        {{-- job vacancy table --}}
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Title</th>
                    @if (auth()->user()->role == 'amdin')
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Company</th>
                    @endif
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Location</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Type</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Salary</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobvacancies as $jobVacancy)
                                <tr class="border-b">
                                    <td class="px-6 py-4 text-gray-800"> <a class="text-blue-500 hover:text-blue-800 hover:underline"
                                            href="{{ route('job-vacancies.show', $jobVacancy->id) }}"> {{ $jobVacancy->title }}</a>
                                    </td>
                                    
                                    @if (Auth::user()->role == 'admin')  
                                        <td class="px-6 py-4 text-gray-800">{{ $jobVacancy->company->name }}</td>
                                    @endif
                                    <td class="px-6 py-4 text-gray-800"> {{ $jobVacancy->location }}</td>
                                    <td class="px-6 py-4 text-gray-800"> {{ $jobVacancy->type }}</td>
                                    <td class="px-6 py-4 text-gray-800"> ${{ number_format($jobVacancy->salary, 2) }}</td>

                                    <td>
                                        <div class="flex space-x-4">

                                            @if (request()->input('archived') == 'true')
                                                {{-- restore button --}}
                                                <form action="{{ route('job-vacancies.restore', $jobVacancy->id) }}" method="POST"
                                                    class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <button type="submit" class="text-green-500 hover:text-green-700">🔄 Restore</button>
                                                </form>
                                            @else
                                                        {{-- edit button --}}
                                                        <a href="{{ route('job-vacancies.edit', $jobVacancy->id) }}"
                                                            class="text-blue-600 hover:text-blue-900">🖋️Edit</a>
                                                </td>
                                                {{-- delete button --}}
                                                <td>
                                                    <form action="{{ route('job-vacancies.destroy', $jobVacancy->id) }}" method="POST"
                                                        onsubmit="return confirm('Are you sure you want to delete this job vacancy?');"
                                                        class="inline-block">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">🗃️Archive</button>
                                                    </form>
                                            @endif
                    </div>
                    </td>
                    </tr>
                @empty
        <tr>
            <td colspan="2" class="px-6 py-4 text-gray-800">No Job Vacancy found</td>
        </tr>
    @endforelse
    </tbody>
    </table>
    <div class="mt-4">
        {{ $jobvacancies->links() }}
    </div>
    </div>
</x-app-layout>