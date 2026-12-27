<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Job Vacancy') }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-4">

            <form method="POST" action="{{ route('job-vacancies.update', ['job_vacancy' => $jobVacancy->id, 'redirectToList' => request()->query('redirectToList')]) }}">
                @csrf
                @method('PUT')

                {{-- Job Vacancy Details --}}
                <div class="mb-4 p-6 bg-gray-50 border-gray-100 rounded-lg shadow-sm">
                    <h3 class="text-lg font-bold mb-4">Job Vacancy Details</h3>
                    <p class="text-sm mb-2 ">Enter the job vacancy information</p>
                    <div class="mb-4">
                        <label for="title" class="block text-gray-700 font-semibold mb-2">Job Vacancy Title:</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $jobVacancy->title) }}"
                            class="{{ $errors->has('title') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('title')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="location" class="block text-gray-700 font-semibold mb-2">Location:</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $jobVacancy->location) }}"
                            class="{{ $errors->has('location') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('location')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="salary" class="block text-gray-700 font-semibold mb-2">Expected Salary (USD):</label>
                        <input type="number" name="salary" id="salary" value="{{ old('salary', $jobVacancy->salary) }}"
                            class="{{ $errors->has('salary') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                        @error('salary')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="type" class="block text-gray-700 font-semibold mb-2">Type:</label>
                        <select name="type" id="type" class="{{ $errors->has('type') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            <option value="">Select Type</option>
                                <option value="Full-Time" {{ old('type', $jobVacancy->type) == 'Full-Time' ? 'selected' : '' }}>Full-Time</option>
                                <option value="Contract" {{ old('type', $jobVacancy->type) == 'Contract' ? 'selected' : '' }}>Contract</option>
                                <option value="Remote" {{ old('type', $jobVacancy->type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                                <option value="Hybrid" {{ old('type', $jobVacancy->type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                            
                        </select>
                        @error('type')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    {{-- Company select drop down--}}
                    <div class="mb-4">
                        <label for="companyId" class="block text-gray-700 font-semibold mb-2">Company:</label>
                        <select name="companyId" id="companyId" class="{{ $errors->has('companyId') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            <option value="">Select Company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" {{ old('companyId', $jobVacancy->companyId) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                        @error('companyId')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    {{-- Job Category select drop down--}}
                    <div class="mb-4">
                        <label for="jopCategoryId" class="block text-gray-700 font-semibold mb-2">Job Category:</label>
                        <select name="jopCategoryId" id="jopCategoryId"
                            class="{{ $errors->has('jopCategoryId') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            <option value="">Select Job Category</option>
                            @foreach($jobcategories as $jobcategory)
                                <option value="{{ $jobcategory->id }}" {{ old('jopCategoryId', $jobVacancy->jopCategoryId) == $jobcategory->id ? 'selected' : '' }}>{{ $jobcategory->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('jopCategoryId')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Job Description --}}
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 font-semibold mb-2">Job Description:</label>
                        <textarea name="description" id="description" rows="4"
                            class="{{ $errors->has('description') ? 'outline-red-500' : '' }} outline outline-1 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
                            {{ old('description', $jobVacancy->description) }}
                        </textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror

                </div>


                
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('job-vacancies.index') }}" class="px-4 py-2 rounded-md text-gray-500 hover:text-gray-700">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                        Update Job Vacancy
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>