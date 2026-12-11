<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Applicant Status') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form
                action="{{ route('job-applications.update', ["job_application" => $jobApplication->id, "redirectToList" => request()->query("redirectToList")]) }}"
                method="POST">
                @csrf
                @method("PUT")
                <!-- Job Application Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">Job Application Details</h3>
                    <p class="mb-2 text-sm">Enter The Job Application Details Below</p>
                    <!-- Applicant Name -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700">
                            Applicant Name
                        </label>
                        <span>{{ $jobApplication->user->name }}</span>
                    </div>
                    <!-- Title -->
                    <div class="mb-6">
                        <label for="location" class="block text-sm font-medium text-gray-700">
                            Job Title
                        </label>
                        <span>{{ $jobApplication->jobVacancy->title }}</span>
                    </div>
                    <!-- Company -->
                    <div class="mb-6">
                        <label for="salary" class="block text-sm font-medium text-gray-700">
                            Company Name
                        </label>
                        <span>{{ $jobApplication->jobVacancy->company->name }}</span>
                    </div>
                    <!-- AI Score -->
                    <div class="mb-6">
                        <label for="salary" class="block text-sm font-medium text-gray-700">
                            AI Score
                        </label>
                        <span>{{ $jobApplication->aiGeneratedScore }}</span>
                    </div>
                    <!-- AI Feedback -->
                    <div class="mb-6">
                        <label for="salary" class="block text-sm font-medium text-gray-700">
                            AI Feedback
                        </label>
                        <span>{{ $jobApplication->aiGeneratedFeedback }}</span>
                    </div>
                    <!-- Stauts -->
                    <div class="mb-6">
                        <label for="type" class="block text-sm font-medium text-gray-700">
                            Type
                        </label>
                        <select name="status" id="status"
                            class="mt-1 block w-full rounded-md border-gray-200 focus:border-indigo-500" {{ $errors->has("status") ? "outline-red-500" : "" }}>
                            <option value="pending" {{ old("status", $jobApplication->status) == "pending" ? "selected" : ""}}>
                                Pending
                            </option>
                            <option value="approved" {{ old("status", $jobApplication->status) == "approved" ? "selected" : ""}}>
                                Approved
                            </option>
                            <option value="rejected" {{ old("status", $jobApplication->status) == "rejected" ? "selected" : ""}}>
                                Rejected
                            </option>
                        </select>
                        @error("status")
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end items-center space-x-4">
                        <a href="{{ route("job-applications.index") }}"
                            class="text-gray-500 hover:text-gray-700 ml-2 items-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                            Update Job Status
                        </button>
                    </div>
            </form>
        </div>
    </div>
</x-app-layout>
