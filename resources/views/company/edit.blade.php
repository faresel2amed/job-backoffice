<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Company') . " - " . $company->name  }}
        </h2>
    </x-slot>
    <div class="overflow-x-auto p-6">
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow-md">
            @if (auth()->user()->role === "admin")
                <form action="{{ route('companies.update', ['company' => $company->id, 'redirectToList' => request('redirectToList')]) }}"
                    method="POST">
            @elseif (auth()->user()->role === "company-owner")
                <form action="{{ route('my-company.update') }}" method="POST">
            @endif
                @csrf
                @method("PUT")

                <!-- Company Details -->
                <div class="mb-4 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold">Company Details</h3>
                    <p class="mb-2 text-sm">Enter The Company Details Below</p>
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            Company Name
                        </label>
                        <input type="text" name="name" id="name" value="{{ old("name", $company->name) }}"
                            class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @error("name")
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="mb-6">
                            <label for="address" class="block text-sm font-medium text-gray-700">
                                Address
                            </label>
                            <input type="text" name="address" id="address"
                                value="{{ old("address", $company->address) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error("address")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="industry" class="block text-sm font-medium text-gray-700">
                                Industry
                            </label>
                            <select name="industry" id="industry">
                                @foreach ($industries as $industry)
                                    <option value="{{ $industry }}" @selected(old('industry', $company->industry) === $industry)>
                                        {{ $industry }}
                                    </option>
                                @endforeach
                            </select>
                            @error("industry")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label for="website" class="block text-sm font-medium text-gray-700">
                                Website (optional)
                            </label>
                            <input type="text" name="website" id="website"
                                value="{{ old("website", $company->website) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error("website")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Company Owner -->

                        <div class="mb-2 p-6 bg-gray-50 border border-gray-100 rounded-lg shadow-sm">
                            <h3 class="text-lg font-bold">Company Owner</h3>
                            <p class="mb-4 text-sm">Enter The Company Owner Details Below</p>
                        </div>

                        <!-- Owner Name -->
                        <div class="mb-6">
                            <label for="owner_name" class="block text-sm font-medium text-gray-700">
                                Owner Name
                            </label>
                            <input type="text" name="owner_name" id="owner_name"
                                value="{{ old("owner_name", $company->owner->name) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            @error("owner_name")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Owner Email (read only can't be changed) -->
                        <div class="mb-6">
                            <label for="owner_email" class="block text-sm font-medium text-gray-700">
                                Email
                            </label>
                            <input disabled type="email" name="owner_email" id="owner_email"
                                value="{{ old("owner_email", $company->owner->email) }}"
                                class="mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-gray-200">
                            @error("owner_email")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Owner Password (Can be updated) -->
                        <div class="mb-4">
                            <label for="owner_password" class="block text-sm font-medium text-gray-700">
                                Change The Owner Password (keep blank to keep the same)
                            </label>
                            <div class="relative" x-data="{showPassword : false}">
                                <x-text-input id="owner_password" class="block mt-1 w-full" name="owner_password"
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

                            @error("owner_password")
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end items-center space-x-4">
                            @if (auth()->user()->role === "admin")
                                <a href="{{ route('companies.index') }}"
                                    class="text-gray-500 hover:text-gray-700 ml-2 items-center">Cancel</a>
                            @elseif (auth()->user()->role === "company-owner")
                                <a href="{{ route('my-company.show') }}"
                                    class="text-gray-500 hover:text-gray-700 ml-2 items-center">Cancel</a>
                            @endif
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200">
                                Update Company
                            </button>
                        </div>
            </form>
        </div>
    </div>
</x-app-layout>