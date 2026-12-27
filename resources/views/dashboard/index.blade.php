<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 px-6 flex flex-col gap-4">
        {{-- Overview Cards --}}
        <div class="grid grid-cols-3 gap-4">

            <div class="p-6 bg-white overflow-hidden rounded-lg shadow-sm">
                <h3 class="text-lg font-medium text-gray-900">Active Users</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analyticsData['activeUsers'] }}</p>
                <p class="text-sm text-gray-500">Last 30 days</p>
            </div>

            <div class="p-6 bg-white overflow-hidden rounded-lg shadow-sm">
                <h3 class="text-lg font-medium text-gray-900">Total Jobs</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analyticsData['totalJobs'] }}</p>
                <p class="text-sm text-gray-500">All Time</p>
            </div>

            <div class="p-6 bg-white overflow-hidden rounded-lg shadow-sm">
                <h3 class="text-lg font-medium text-gray-900">Total Applications</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analyticsData['totalApplications'] }}</p>
                <p class="text-sm text-gray-500">All Time</p>
            </div>
        </div>

        {{--  Most Applied Jobs  --}}
            <div class="p-6 bg-white overflow-hidden rounded-lg shadow-sm">
                <h3 class="text-lg font-medium text-gray-900">Most Applied Jobs</h3>
                <div>
                    <table class="w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="text-left">
                                <th class="uppercase text-gray-500 py-2">Job Title</th>
                                @if(Auth::user()->role === 'admin')
                                <th class="uppercase text-gray-500 py-2">Company</th>
                                @endif
                                <th class="uppercase text-gray-500 py-2">Total Applications</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($analyticsData['mostAppliedJobs'] as $job)
                                <tr>
                                    <td class="py-4">{{ $job->title }}</td>
                                    @if(Auth::user()->role === 'admin')
                                    <td class="py-4">{{ $job->company->name }}</td>
                                    @endif
                                    <td class="py-4">{{ $job->totalCount }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        {{--  Conversion Rates  --}}
            <div class="p-6 bg-white overflow-hidden rounded-lg shadow-sm">
                <h3 class="text-lg font-medium text-gray-900">Conversion Rates</h3>
                <div>
                    <table class="w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="text-left">
                                <th class="uppercase text-gray-500 py-2">Job Title</th>
                                <th class="uppercase text-gray-500 py-2">Views</th>
                                <th class="uppercase text-gray-500 py-2">Applications</th>
                                <th class="uppercase text-gray-500 py-2">Conversion Rate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($analyticsData['conversionRates'] as $conversionRate)
                                <tr>
                                    <td class="py-4">{{ $conversionRate->title }}</td>
                                    <td class="py-4">{{ $conversionRate->viewCount }}</td>
                                    <td class="py-4">{{ $conversionRate->totalCount }}</td>
                                    <td class="py-4">{{ $conversionRate->conversionRate }}%</td>
                                </tr>
                            
                            @endforeach
                           
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
</x-app-layout>
