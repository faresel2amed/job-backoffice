<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Companies {{ request()->input("archived") == "true" ? "(Archived)" : "" }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <div class="flex justify-end items-center">
            <div>
                @if (request()->input("archived") == "true")
                    <!-- Active -->
                    <a href="{{ route('companies.index') }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-red-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-red-700 transition duration-200">
                        Active Companies
                    </a>
                @else
                    <!-- Archive -->
                    <a href="{{ route('companies.index', ["archived" => "true"]) }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-purple-800 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-purple-900 transition duration-200">
                        Archived Companies
                    </a>
                @endif

                <!-- Add Companies Button -->
                <a href="{{ route('companies.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-blue-700 transition duration-200">
                    + Add Company
                </a>
            </div>
        </div>
        <!-- Companies table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr class="border-b">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Address</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Industry</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Website</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($companies as $company)
                    <tr>
                        <td class="px-6 py-4 text-gray-800">
                            @if (request()->input("archived") === "true")
                                <span>{{ $company->name }}</span>
                            @else
                                <a class="text-blue-400 hover:text-blue-700 underline"
                                    href="{{ route("companies.show", $company->id) }}">{{ $company->name }}
                                </a>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-800">{{ $company->address }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $company->industry }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $company->website }}</td>
                        <td>
                            <div class="flex-space-x-4">
                                @if (request()->input("archived") == "true")
                                    <!-- Restore -->
                                    <form action="{{ route(name: 'companies.restore', parameters: $company->id) }}"
                                        method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700">
                                            🔄 Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- Edit -->
                                    <a href="{{ route("companies.edit", $company->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit</a>
                                    <!-- Delete -->
                                    <form action="{{ route("companies.destroy", $company->id) }}" method="post"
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
                        <td colspan="2" class="px-6 py-4 text-gray-800">No Companies Found </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $companies->links() }}
        </div>
    </div>
</x-app-layout>