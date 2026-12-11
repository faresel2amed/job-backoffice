<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $company->name }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        @if(auth()->user()->role == "admin")
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route("companies.index") }}"
                    class="bg-gray-500 text-white hover:bg-gray-700 rounded-lg px-5 py-3 ">← Back</a>
            </div>
        @endif
        <div class="full-w mx-auto p-6 bg-white rounded-lg shadow">
            <!-- Company details -->
            <div>
                <h3 class="text-lg font-semibold">Company Information</h3>
                <p><span class="font-semibold">Owner Name:</span> {{ $company->owner->name }}</p>
                <p><span class="font-semibold">Owner Email:</span> {{ $company->owner->email }}</p>
                <p><span class="font-semibold">Address:</span> {{ $company->address }}</p>
                <p><span class="font-semibold">Industry:</span> {{ $company->industry }}</p>
                <p><span class="font-semibold">Website:</span> <a href="{{ $company->website }}" target="blank"
                        class="text-blue-400 hover:text-blue-700 underline">{{ $company->website }}</a></p>
            </div>
            <!-- Edit and Archive companies -->
            <div class="flex justify-end space-x-4 mb-6">
                @if (auth()->user()->role === "admin")
                    <a href="{{ route('companies.edit', ['company' => $company->id, 'redirectToList' => 'false']) }}"
                        class="px-4 py-3 bg-blue-500 hover:bg-blue-600 rounded-lg text-white">Edit</a>
                @elseif (auth()->user()->role === "company-owner")
                    <a href="{{ route('my-company.edit') }}"
                        class="px-4 py-3 bg-blue-500 hover:bg-blue-600 rounded-lg text-white">Edit</a>
                @endif
                @if(auth()->user()->role == "admin")
                    <form action="{{ route("companies.destroy", $company->id) }}" method="post" class="inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="bg-red-500 px-4 py-3 hover:bg-red-600 rounded-lg text-white">Archive</button>
                    </form>
                @endif
            </div>
            @if(auth()->user()->role == "admin")
                <!-- Tabs Navigation -->
                <div class="mb-6">
                    <ul class="flex space-x-4">
                        <li><a href="{{ route("companies.show", ["company" => $company->id, "tab" => "jobs"]) }}"
                                class="bg-gray-300 hover:bg-gray-500 text-white rounded-lg px-4 py-3">Jobs</a>
                        </li>
                        <li><a href="{{ route("companies.show", ["company" => $company->id, "tab" => "applications"]) }}"
                                class="bg-gray-300 hover:bg-gray-500 text-white rounded-lg px-4 py-3">Applicantions</a></li>
                    </ul>
                </div>
                <!-- Tabs Cotent  -->
                <div>
                    <!-- Jobs -->
                    <div id="jobs" class="{{ request("tab") == "jobs" || request("tab") == "" ? "block" : "hidden" }}">
                        <table class="min-w-full bg-gray-50 rounded-lg shadow">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tl-lg text-left">Title</th>
                                    <th class="py-2 px-4 bg-gray-100 text-left">Type</th>
                                    <th class="py-2 px-4 bg-gray-100 text-left">Location</th>
                                    <th class="py-2 px-4 bg-gray-100 rounded-tr-lg text-left">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($company->jobVacancy as $job)
                                    <tr>
                                        <td class="py-2 px-4">{{ $job->title }}</td>
                                        <td class="py-2 px-4">{{ $job->type }}</td>
                                        <td class="py-2 px-4">{{ $job->location }}</td>
                                        <td class="py-2 px-4">
                                            <a href="{{ route(name: 'job-vacancies.show', parameters: $job->id) }}"
                                                class="text-blue-500 hover:text-blue-700 underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Applications -->
                    <div id="applications" class="{{ request("tab") == "applications" ? "block" : "hidden" }}">
                        <table class="min-w-full bg-gray-50 rounded-lg shadow">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Applicant Name</th>
                                    <th class="py-2 px-4 text-left bg-gray-100">Job Title</th>
                                    <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Status</th>
                                    <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($company->jobApplicatoin as $application)
                                    <tr>
                                        <td class="py-2 px-4">{{ $application->user->name }}</td>
                                        <td class="py-2 px-4">{{ $application->jobVacancy->title }}</td>
                                        <td class="py-2 px-4">{{ $application->status }}</td>
                                        <td class="py-2 px-4">
                                            <a href="{{ route("job-applications.show", $application->id) }}"
                                                class="text-blue-500 hover:text-blue-700 underline">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
