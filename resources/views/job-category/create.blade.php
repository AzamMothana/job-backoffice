<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-right">
            {{ __('Add a Job Category') }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-4">

            <form method="POST" action="{{ route('job-categories.store') }}">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Category Name:</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                        class="{{ $errors->has('name') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500"
                        >
                    @error('name')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('job-categories.index') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Add Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>