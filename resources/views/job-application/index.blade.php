<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Applications {{ request()->input("archived") == "true" ? "(Archived)" : "" }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <div class="flex justify-end items-center">
            <div>
                @if (request()->input("archived") == "true")
                    <!-- Active -->
                    <a href="{{ route('job-applications.index') }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-red-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-red-700 transition duration-200">
                        Active Job Vacancies
                    </a>
                @else
                    <!-- Archive -->
                    <a href="{{ route('job-applications.index', ["archived" => "true"]) }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-purple-800 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-purple-900 transition duration-200">
                        Archived Job Vacancies
                    </a>
                @endif

            </div>
        </div>
        <!-- Job Vacancies table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr class="border-b">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Applicant Name</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Positions (Job Vacancy)</th>
                    @if(auth()->user()->role == "admin")
                        <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Company</th>
                    @endif
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($jobApplications as $jobAppliaction)
                    <tr>
                        <td class="px-6 py-4 text-gray-800">
                            @if (request()->input("archived") === "true")
                                <span>{{ $jobAppliaction->user->name }}</span>
                            @else
                                <a class="text-blue-400 hover:text-blue-700 underline"
                                    href="{{ route("job-applications.show", $jobAppliaction->id) }}">{{ $jobAppliaction->user->name }}
                                </a>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-800">{{ $jobAppliaction->jobVacancy?->title ?? "N/A" }}</td>
                        @if(auth()->user()->role == "admin")
                            <td class="px-6 py-4 text-gray-800">{{ $jobAppliaction->jobVacancy?->company?->name ?? "N/A" }}</td>
                        @endif
                        <td class="px-6 py-4">
                            <span @class([
                                'text-green-600' => strtolower((string) $jobAppliaction->status) === 'approved',
                                'text-red-600' => strtolower((string) $jobAppliaction->status) === 'rejected',
                                'text-blue-600' => strtolower((string) $jobAppliaction->status) === 'pending',
                                'text-gray-800' => !in_array(strtolower((string) $jobAppliaction->status), ['approved', 'rejected', 'pending']),
                            ])>{{ $jobAppliaction->status }}</span>
                        </td>
                        <td>
                            <div class="flex-space-x-4">
                                @if (request()->input("archived") == "true")
                                    <!-- Restore -->
                                    <form
                                        action="{{ route(name: 'job-applications.restore', parameters: $jobAppliaction->id) }}"
                                        method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700">
                                            🔄 Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- Edit -->
                                    <a href="{{ route("job-applications.edit", $jobAppliaction->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit</a>
                                    <!-- Delete -->
                                    <form action="{{ route("job-applications.destroy", $jobAppliaction->id) }}" method="post"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">🗃️ Archive</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-gray-800">No Job Applications Found </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $jobApplications->links() }}
        </div>
    </div>
</x-app-layout>
