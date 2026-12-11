<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Category {{ request()->input("archived") == "true" ? "(Archived)" : "" }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <div class="flex justify-end items-center">
            <div>
                @if (request()->input("archived") == "true")
                    <!-- Active -->
                    <a href="{{ route('job-categories.index') }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-red-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-red-700 transition duration-200">
                        Active Categories
                    </a>
                @else
                    <!-- Archive -->
                    <a href="{{ route('job-categories.index', ["archived" => "true"]) }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-purple-800 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-purple-900 transition duration-200">
                        Archived Categories
                    </a>
                @endif

                <!-- Add Job Category Button -->
                <a href="{{ route('job-categories.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-blue-700 transition duration-200">
                    + Add Category
                </a>
            </div>
        </div>
        <!-- Job category table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr class="border-b">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Category Name</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-6 py-4 text-gray-800">
                            {{ $category->name }}
                        </td>
                        <td>
                            <div class="flex-space-x-4">
                                @if (request()->input("archived") == "true")
                                    <!-- Restore -->
                                    <form action="{{ route(name: 'job-categories.restore', parameters: $category->id) }}"
                                        method="POST" class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700">
                                        🔄 Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- Edit -->
                                    <a href="{{ route("job-categories.edit", $category->id) }}"
                                        class="text-blue-500 hover:text-blue-700">✍️ Edit</a>

                                    <!-- Delete -->
                                    <form action="{{ route("job-categories.destroy", $category->id) }}" method="post"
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
                        <td colspan="2" class="px-6 py-4 text-gray-800">No Categories Found </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
