<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 px-6 flex-col gap-4">
        <!-- Overview Cards -->
        <div class="grid grid-cols-3 gap-4">
            <!-- Total Jobs -->
            <div class="p-6 bg-white overflow-hidden shadow-sm rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">Active Users</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analytics["activeUsers"] }}</p>
                <p class="text-sm text-gray-500">Last 30 Days</p>
            </div>
            <!-- Total Jobs -->
            <div class="p-6 bg-white overflow-hidden shadow-sm rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">Total Jobs</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analytics["totalJobs"] }}</p>
                <p class="text-sm text-gray-500">All Time</p>
            </div>
            <!-- Total Jobs -->
            <div class="p-6 bg-white overflow-hidden shadow-sm rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">Total Applications</h3>
                <p class="text-3xl font-bold text-indigo-600">{{ $analytics["totalApplications"] }}</p>
                <p class="text-sm text-gray-500">All Time</p>
            </div>
            <!-- Most Applied Jobs -->
            <div class="col-span-3 p-6 bg-white overflow-hidden shadow-sm rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">Most Applied Jobs</h3>
                <div>
                    <table class="w-full mt-4 divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Job Title</th>
                                @if(auth()->user()->role == "admin")
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Company</th>
                                @endif
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Total Applications
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($analytics["mostAppliedJobs"] as $jobs)
                                <tr>
                                    <td class="px-4 py-4 text-gray-800">{{$jobs->title}}</td>
                                    @if(auth()->user()->role == "admin")
                                        <td class="px-4 py-4 text-gray-800">{{$jobs->company->name}}</td>
                                    @endif
                                    <td class="px-4 py-4 text-gray-800">{{ $jobs->totalCount }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Conversion Rates -->
            <div class="col-span-3 p-6 bg-white overflow-hidden shadow-sm rounded-lg">
                <h3 class="text-lg font-medium text-gray-900">Conversion Rates</h3>
                <div>
                    <table class="w-full mt-4 divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Job Title</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Views</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Total Applications
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Conversion Rate</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($analytics["conversionRates"] as $conversionRate)
                                <tr>
                                    <td class="px-4 py-4 text-gray-800">{{ $conversionRate->title }}</td>
                                    <td class="px-4 py-4 text-gray-800">{{ $conversionRate->viewCount }}</td>
                                    <td class="px-4 py-4 text-gray-800">{{ $conversionRate->totalCount }}</td>
                                    <td class="px-4 py-4 text-gray-800">
                                        {{ number_format($conversionRate->conversionRate, 1) }}%
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
