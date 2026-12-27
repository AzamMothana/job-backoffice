<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Applications {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />

        <div class="flex justify-end">
            <div class="flex  item-center space-x-4">
                @if (request()->input('archived') == 'true')

                    {{-- Active --}}
                    <a href="{{ route('job-applications.index') }}"
                        class="inline-flex item-center px-4 py-2 bg-black text-white rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Active Job Applications
                    </a>

                @else
                    {{-- Archive company button --}}
                    <a href="{{ route('job-applications.index', ['archived' => 'true'])  }}"
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 focus:outline-none focus:ring focus:ring-blue-500">
                        Archived Job Applications
                    </a>
                @endif

            </div>
        </div>
        {{-- job vacancy table --}}
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Applicant Name</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Position (Job Vacancy)</th>
                    @if (Auth::user()->role == 'admin')                
                        <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Company</th>
                    @endif
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Status</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jobApplications as $application)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            @if (request()->input('archived') == 'true')
                                <span class="text-gray-500">{{ $application->user->name }}</span>
                            @else
                                 <a class="text-blue-500 hover:text-blue-800 hover:underline"
                                    href="{{ route('job-applications.show', $application->id) }}"> {{ $application->user->name }}</a>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-800"> {{ $application->jobVacancy->title ?? 'N/A' }}</td>
                        @if (Auth::user()->role == 'admin')  
                            <td class="px-6 py-4 text-gray-800">{{ $application->jobVacancy->company->name ?? 'N/A' }}</td>
                        @endif
                        <td class="px-6 py-4 @if($application->status == 'accepted') text-green-500 @elseif($application->status === 'rejected') text-red-500 @else text-gray-800 @endif capitalize">{{ $application->status }}</td>
                        <td>
                            <div class="flex space-x-4">

                                @if (request()->input('archived') == 'true')
                                    {{-- restore button --}}
                                    <form action="{{ route('job-applications.restore', $application->id) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700">🔄 Restore</button>
                                    </form>
                                @else
                                            {{-- edit button --}}
                                            <a href="{{ route('job-applications.edit', $application->id) }}"
                                                class="text-blue-600 hover:text-blue-900">🖋️Edit</a>
                                    </td>
                                    {{-- delete button --}}
                                    <td>
                                        <form action="{{ route('job-applications.destroy', $application->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this job application?');"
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
            <td colspan="2" class="px-6 py-4 text-gray-800">No Job Applications found</td>
        </tr>
    @endforelse
    </tbody>
    </table>
    <div class="mt-4">
        {{ $jobApplications->links() }}
    </div>
    </div>
</x-app-layout>