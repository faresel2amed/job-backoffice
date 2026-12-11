<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User Password') }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            <form action="{{ route('users.update', ["user" => $user->id]) }}" method="POST">
                @csrf
                @method("PUT")
                <!-- User Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">User Details</h3>
                    <p class="mb-2 text-sm">Enter The Job Application Details Below</p>
                    <!-- User Name -->
                    <div class="mb-6">
                        <label for="title" class="block text-sm font-medium text-gray-700">
                            User's Name
                        </label>
                        <span>{{ $user->name }}</span>
                    </div>
                    <!-- Email -->
                    <div class="mb-6">
                        <label for="location" class="block text-sm font-medium text-gray-700">
                            User's Email
                        </label>
                        <span>{{ $user->email }}</span>
                    </div>
                    <!-- Role -->
                    <div class="mb-6">
                        <label for="salary" class="block text-sm font-medium text-gray-700">
                            User's role
                        </label>
                        <span>{{ $user->role }}</span>
                    </div>
                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Change The User Password
                        </label>
                        <div class="relative" x-data="{showPassword : false}">
                            <x-text-input id="password" class="block mt-1 w-full" name="password"
                                type="password" autocomplete="new-password"
                                x-bind:type="showPassword ? 'text' : 'password' " />
                            <button @click="showPassword = !showPassword" type="button"
                                class="absolute inset-y-0 right-2 flex items-center text-gray-600 ">
                                <!-- Closed Eye -->
                                <svg x-show="!showPassword" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2.99902 3L20.999 21M9.8433 9.91364C9.32066 10.4536 8.99902 11.1892 8.99902 12C8.99902 13.6569 10.3422 15 11.999 15C12.8215 15 13.5667 14.669 14.1086 14.133M6.49902 6.64715C4.59972 7.90034 3.15305 9.78394 2.45703 12C3.73128 16.0571 7.52159 19 11.9992 19C13.9881 19 15.8414 18.4194 17.3988 17.4184M10.999 5.04939C11.328 5.01673 11.6617 5 11.9992 5C16.4769 5 20.2672 7.94291 21.5414 12C21.2607 12.894 20.8577 13.7338 20.3522 14.5"
                                        stroke="#000000" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                <!-- Open Eye -->
                                <svg x-show="showPassword" class="w-5 h-5" width="800px" height="800px"
                                    viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M3 14C3 9.02944 7.02944 5 12 5C16.9706 5 21 9.02944 21 14M17 14C17 16.7614 14.7614 19 12 19C9.23858 19 7 16.7614 7 14C7 11.2386 9.23858 9 12 9C14.7614 9 17 11.2386 17 14Z"
                                        stroke="#000000" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                        </div>

                        @error("password")
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex justify-end items-center space-x-4">
                        <a href="{{ route("users.index") }}"
                            class="text-gray-500 hover:text-gray-700 ml-2 items-center">
                            Cancel
                        </a>
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                            Update User Password
                        </button>
                    </div>
            </form>
        </div>
    </div>
</x-app-layout>
