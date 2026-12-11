<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $jobApplication->user->name }} | Applied to {{ $jobApplication->jobVacancy->title }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />

        <!-- Back Button -->
        <div class="mb-6">
            <a href="{{ route("job-applications.index") }}"
                class="bg-gray-500 text-white hover:bg-gray-700 rounded-lg px-5 py-3 ">← Back</a>
        </div>

        <div class="full-w mx-auto p-6 bg-white rounded-lg shadow">
            <!-- Applicant details -->
            <div>
                <h3 class="text-lg font-bold">Application Details</h3>
                <p><strong>Applicant:</strong> {{ $jobApplication->user->name }}</p>
                <p><strong>Job Vacancy:</strong> {{ $jobApplication->jobVacancy->title }}</p>
                <p><strong>Company:</strong> {{ $jobApplication->jobVacancy->company->name }}</p>
                <p>
                    <strong>Status:</strong>
                    <span @class([
                        'text-green-600' => strtolower((string) $jobApplication->status) === 'approved',
                        'text-black' => strtolower((string) $jobApplication->status) === 'rejected',
                        'text-blue-600' => strtolower((string) $jobApplication->status) === 'pending',
                    ])>{{ $jobApplication->status }}</span>
                </p>
                <p><strong>Resume:</strong> <a class="text-blue-500 hover:text-blue-700 underline"
                        href="{{ $jobApplication->resume->fileUrl }}" target="_blank">{{ $jobApplication->resume->fileUrl }}</a>
                </p>
            </div>
            <!-- Edit and Archive companies -->
            <div class="flex justify-end space-x-4 mb-6">
                <a href="{{ route('job-applications.edit', ['job_application' => $jobApplication->id, 'redirectToList' => 'false',]) }}"
                    class="px-4 py-3 bg-blue-500 hover:bg-blue-600 rounded-lg text-white">Edit</a>
                <form action="{{ route("job-applications.destroy", $jobApplication->id) }}" method="post"
                    class="inline-block">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="bg-red-500 px-4 py-3 hover:bg-red-600 rounded-lg text-white">Archive</button>
                </form>
            </div>
            <!-- Tabs Navigation -->
            <div class="mb-6">
                <ul class="flex space-x-4">
                    <li><a href="{{ route("job-applications.show", ["job_application" => $jobApplication->id, "tab" => "resume"]) }}"
                            class="bg-gray-300 hover:bg-gray-500 text-white rounded-lg px-4 py-3">Resume</a>
                    </li>
                    <li><a href="{{ route("job-applications.show", ["job_application" => $jobApplication->id, "tab" => "AIFeedback"]) }}"
                            class="bg-gray-300 hover:bg-gray-500 text-white rounded-lg px-4 py-3">AI Feedback</a></li>
                </ul>
            </div>
            <!-- Tabs Content -->
            <div>
                <!-- Resume tab -->
                <div id="resume" class="{{ request("tab") == "resume" || request("tab") == "" ? "block" : "hidden" }}">
                    <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">Summary</th>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Skills</th>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Experience</th>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tr-lg">Education</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td class="py-2 px-4">{{ $jobApplication->resume->summary }}</td>
                                    <td class="py-2 px-4">{{ $jobApplication->resume->skills }}</td>
                                    <td class="py-2 px-4">{{ $jobApplication->resume->experience }}</td>
                                    <td class="py-2 px-4">{{ $jobApplication->resume->education }}</td>
                                </tr>
                        </tbody>
                    </table>
                </div>
                <!-- AI Feedback -->
                <div id="AIFeedback" class="{{ request("tab") == "AIFeedback" ? "block" : "hidden" }}">
                    <table class="min-w-full bg-gray-50 rounded-lg shadow">
                        <thead>
                            <tr>
                                <th class="py-2 px-4 text-left bg-gray-100 rounded-tl-lg">AI Score </th>
                                <th class="py-2 px-4 text-left bg-gray-100">Feedback</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td class="py-2 px-4">{{ $jobApplication->aiGeneratedScore }}</td>
                                    <td class="py-2 px-4">{{ $jobApplication->aiGeneratedFeedback }}</td>
                                </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
