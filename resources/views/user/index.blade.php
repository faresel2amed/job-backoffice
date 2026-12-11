<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Users {{ request()->input("archived") == "true" ? "(Archived)" : "" }}
        </h2>
    </x-slot>

    <div class="overflow-x-auto p-6">
        <x-toast-notification />
        <div class="flex justify-end items-center">
            <div>
                @if (request()->input("archived") == "true")
                    <!-- Active -->
                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-red-600 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-red-700 transition duration-200">
                        Active Users
                    </a>
                @else
                    <!-- Archive -->
                    <a href="{{ route('users.index', ["archived" => "true"]) }}"
                        class="inline-flex items-center px-4 py-2 mb-4 bg-purple-800 text-white font-semibold text-sm rounded-lg shadow-sm hover:bg-purple-900 transition duration-200">
                        Archived Users
                    </a>
                @endif

            </div>
        </div>
        <!-- Job Vacancies table -->
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead>
                <tr class="border-b">
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Email</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Role</th>
                    <th class="px-6 py-3 text-left text-sm text-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-6 py-4 text-gray-500">
                            <span class="text-gray-500 ">{{ $user->name }}</span>
                        </td>
                        <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $user->role }}</td>
                        <td class="px-6 py-4">
                            <div class="flex space-x-4">
                                @if (request()->input("archived") == "true")
                                    <!-- Restore -->
                                    <form action="{{ route(name: 'users.restore', parameters: $user->id) }}" method="POST"
                                        class="inline-block">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="text-green-500 hover:text-green-700">
                                            🔄 Restore
                                        </button>
                                    </form>
                                @else
                                    <!-- If Admin -->
                                    @if ($user->role != "admin")
                                        <!-- Edit -->
                                        <a href="{{ route("users.edit", $user->id) }}" class="text-blue-500 hover:text-blue-700">✍️
                                            Edit</a>
                                        <!-- Delete -->
                                        <form action="{{ route("users.destroy", $user->id) }}" method="post" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">🗃️ Archive</button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-gray-800">No Users Found </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
