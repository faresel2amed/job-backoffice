<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Vacancy') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form action="{{ route('job-vacancies.update', ["job_vacancy" => $jobVacancy->id, "redirectToList" => request()->query("redirectToList")]) }}" method="POST">
                @csrf
                @method("PUT")
                <!-- Job Vacancies Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">Job Details</h3>
                    <p class="mb-2 text-sm">Enter The Job Details Below</p>
                    <!-- Job Title -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700">
                            Job Title
                        </label>
                        <input type="text" name="title" id="title" value="{{ old("title", $jobVacancy->title) }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error("title")
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <!-- Locatoin -->
                        <div class="mb-6">
                            <label for="location" class="block text-sm font-medium text-gray-700">
                                Location
                            </label>
                            <input type="text" name="location" id="location" value="{{ old("location", $jobVacancy->location) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error("location")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Salary -->
                        <div class="mb-6">
                            <label for="salary" class="block text-sm font-medium text-gray-700">
                                Expected Salary (USD)
                            </label>
                            <input type="number" name="salary" id="salary" value="{{ old("salary", $jobVacancy->salary) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error("salary")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Type -->
                        <div class="mb-6">
                            <label for="type" class="block text-sm font-medium text-gray-700">
                                Type
                            </label>
                            <select name="type" id="type"
                                class="mt-1 block w-full rounded-md border-gray-200 focus:border-indigo-500" {{ $errors->has("type") ? "outline-red-500" : "" }}>
                                <option value="Full-Time" {{ old("type", $jobVacancy->type) == "Full-Time" ? "selected" : ""}}>Full Time
                                </option>
                                <option value="Contract" {{ old("type", $jobVacancy->type) == "Contract" ? "selected" : ""}}>Contract
                                </option>
                                <option value="Remote" {{ old("type", $jobVacancy->type) == "Remote" ? "selected" : ""}}>Remote</option>
                                <option value="Hybrid" {{ old("type", $jobVacancy->type) == "Hybrid" ? "selected" : ""}}>Hybrid</option>
                            </select>
                            @error("type")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Company Select Dropdown -->
                        <div class="mb-6">
                            <label for="companyId" class="block text-sm font-medium text-gray-7000">Company</label>
                            <select name="companyId" id="companyId"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 sm:text-sm" {{ $errors->has("companyId") ? "outline-red-500" : "" }}>
                                @foreach ($companies as $company)
                                    <option {{ old("companyId", $jobVacancy->companyId) == $company->id ? "selected" : "" }} value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                            @error("companyId")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Job Category Select Dropdown -->
                        <div class="mb-6">
                            <label for="categoryId" class="block text-sm font-medium text-gray-7000">Job
                                Category</label>
                            <select name="categoryId" id="categoryId"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 sm:text-sm" {{ $errors->has("categoryId") ? "outline-red-500" : "" }}>
                                @foreach ($jobCategories as $jobCategory)
                                    <option {{ old("categoryId", $jobVacancy->categoryId) == $jobCategory->id ? "selected" : "" }} value="{{ $jobCategory->id }}">{{ $jobCategory->name }}</option>
                                @endforeach
                            </select>
                            @error("categoryId")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Job Description -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-7000">Job
                                Description</label>
                            <textarea rows="4" name="description" id="description"
                                class="{{ $errors->has("description") ? "outline-red-500" : "" }} mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 sm:text-sm">{{ old("description", $jobVacancy->description) }}</textarea>
                            @error("description")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex justify-end items-center space-x-4">
                            <a href="{{ route("job-vacancies.index") }}"
                                class="text-gray-500 hover:text-gray-700 ml-2 items-center">
                                Cancel
                            </a>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                                Update Job Vacancy
                            </button>
                        </div>
            </form>
        </div>
    </div>
</x-app-layout>
