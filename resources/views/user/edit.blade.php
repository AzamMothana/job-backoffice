<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit User Password') }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-4">

            <form method="POST" action="{{ route('users.update', ['user' => $user->id, 'redirectToList' => request()->query('redirectToList')]) }}">
                @csrf
                @method('PUT')

                {{-- User Details --}}
                <div class="mb-4 p-6 bg-gray-50 border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold mb-4">User Details</h3>
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-semibold mb-2"> Name:</label>
                        <span>{{ $user->name ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-gray-700 font-semibold mb-2"> User Email:</label>
                        <span>{{ $user->email ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="block text-gray-700 font-semibold mb-2">User Role:</label>
                        <span>{{ $user->role ?? 'N/A' }}</span>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-semibold mb-2">Change User Password</label>
                        <div class="relative" x-data="{ showPassword: false }">
                    
                            <x-text-input id="password" class="block mt-1 w-full" name="password"
                                autocomplete="current-password" x-bind:type="showPassword ? 'text' : 'password'" />
                    
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-2 flex items-center text-gray-800">
                    
                                <!--Eye closed -->
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                                <!--Eye open -->
                                <svg x-show="showPassword" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Update User Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>