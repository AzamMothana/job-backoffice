@php
if (auth()->user()->role == 'admin') {
    $formAction = route('companies.update', ['company' => $company->id, 'redirectToList' => request('redirectToList')]);
} else if (auth()->user()->role == 'company-owner') {
    $formAction = route('my-company.update');
}
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-right">
            {{ __('Edit Company') . ' - ' . $company->name }} 
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-4">

            <form method="POST" action="{{ $formAction }}">
                @csrf
                @method('PUT')

                {{-- Company Details --}}
                <div class="mb-4 p-6 bg-gray-50 border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold mb-4">Company Details</h3>
                    <p class="text-sm mb-2 ">Enter the company information</p>
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 font-semibold mb-2">Company Name:</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $company->name) }}"
                            class="{{ $errors->has('name') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('name')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="address" class="block text-gray-700 font-semibold mb-2">Address:</label>
                        <input type="text" name="address" id="address" value="{{ old('address', $company->address) }}"
                            class="{{ $errors->has('address') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('address')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="industry" class="block text-gray-700 font-semibold mb-2">Industry:</label>
                        <select name="industry" id="industry" class="{{ $errors->has('industry') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            <option value="">Select Industry</option>
                            @foreach ($industries as $industry)
                                <option value="{{ $industry }}" {{ old('industry', $company->industry) == $industry ? 'selected' : '' }}>
                                    {{ $industry }}
                                </option>
                            @endforeach
                        </select>
                        @error('industry')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="mb-4">
                        <label for="website" class="block text-gray-700 font-semibold mb-2">Website: (optional) </label>
                        <input type="text" name="website" id="website" value="{{ old('website', $company->website) }}"
                            class="{{ $errors->has('website') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('website')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                </div>
                {{-- Company Owner--}}
                <div class="mb-4 p-6 bg-gray-50 border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold mb-4">Company Owner</h3>
                    <p class="text-sm mb-2 ">Enter the company owner's information</p>
                    <div class="mb-4">
                        <label for="owner_name" class="block text-gray-700 font-semibold mb-2">Owner Name:</label>
                        <input type="text" name="owner_name" id="owner_name" value="{{ old('owner_name', $company->owner->name) }}"
                            class="{{ $errors->has('owner_name') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('owner_name')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- Owner Email is disabled and cannot be changed -->
                    <div class="mb-4">
                        <label for="owner_email" class="block text-gray-700 font-semibold mb-2">Owner Email:</label>
                        <input disabled type="email" name="owner_email" id="owner_email" value="{{ old('owner_email', $company->owner->email) }}"
                            class="{{ $errors->has('owner_email') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500 bg-gray-100">
                        @error('owner_email')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="owner_password" class="block text-gray-700 font-semibold mb-2">Change Owner Password:(leave blank to keep current)</label>
                        <div class="relative" x-data="{ showPassword: false }">

                            <x-text-input id="owner_password" class="block mt-1 w-full" name="owner_password" autocomplete="current-password"
                                x-bind:type="showPassword ? 'text' : 'password'" />
                        
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-2 flex items-center text-gray-800">
                        
                                <!--Eye closed -->
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                                <!--Eye open -->
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                </div>

                
                <div class="flex justify-end space-x-4">
                    @if(auth()->user()->role == 'company-owner')
                        <a href="{{ route('my-company.show') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                            Cancel
                        </a>
                    @endif

                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('companies.index') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                            Cancel
                        </a>
                    @endif
                    

                    <button type="submit"
                        class="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Update Company
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>


