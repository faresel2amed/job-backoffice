<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobVacancy->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route("job-vacancies.index") }}"
                class="bg-gray-500 text-white hover:bg-gray-700 rounded-lg px-5 py-3 ">← Back</a>
        </div>

        <div class="full-w mx-auto p-6 bg-white rounded-lg shadow">
            <!-- job Vacancy details -->
            <div>
                <h3 class="text-lg font-bold">Job Vacancy Information</h3>
                <p><strong>Company:</strong> {{ $jobVacancy->company->name }}</p>
                <p><strong>Location:</strong> {{ $jobVacancy->location }}</p>
                <p><strong>Type:</strong> {{ $jobVacancy->type }}</p>
                <p><strong>Salary:</strong> ${{ number_format(num: $jobVacancy->salary, decimals: 2) }}</p>
                <p><strong>Description:</strong> {{ $jobVacancy->description }}</p>
                <p><a href="{{ $jobVacancy->website }}" target="_blank">{{ $jobVacancy->website }}</a></p>
            </div> <!-- Edit and Archive Job Vacancies -->
            <div class="flex justify-end space-x-4 mb-6">
                <a href="{{ route('job-vacancies.edit', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => 'false',]) }}"
                    class="px-4 py-3 bg-blue-500 hover:bg-blue-600 rounded-lg text-white">Edit</a>
                <form action="{{ route("job-vacancies.destroy", $jobVacancy->id) }}" method="post" class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-500 px-4 py-3 hover:bg-red-600 rounded-lg text-white">Archive</button>
                </form>
            </div>
            <!-- Tabs Navigation -->
            <div class="mb-6">
                <ul class="flex space-x-4">
                    <li>
                        <a href="{{ route("job-vacancies.show", ["job_vacancy" => $jobVacancy->id, "tab" => "applications"]) }}"
                            class="bg-gray-300 hover:bg-gray-500 text-white rounded-lg px-4 py-3">Applications</a>
                    </li>
                </ul>
            </div>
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
                    @forelse ($jobVacancy->jobApplication as $application)
                        <tr>
                            <td class="py-2 px-4">{{ $application->user->name }}</td>
                            <td class="py-2 px-4">{{ $application->jobVacancy->title }}</td>
                            <td class="py-2 px-4">{{ $application->status }}</td>
                            <td class="py-2 px-4">
                                <a href="{{ route("job-applications.show", $application->id) }}"
                                    class="text-blue-500 hover:text-blue-700 underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 px-2 text-center text-gray-600">No applications found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
