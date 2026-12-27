<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Job Category {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />

        <div class="flex justify-end">
            <div class="flex  item-center space-x-4">
                @if (request()->input('archived') == 'true')

                    {{-- Active --}}
                    <a href="{{ route('job-categories.index') }}"
                        class="inline-flex item-center px-4 py-2 bg-black text-white rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Active Categories
                    </a>

                @else
                    {{-- Archive job category button --}}
                    <a href="{{ route('job-categories.index', ['archived' => 'true'])  }}"
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 focus:outline-none focus:ring focus:ring-blue-500">
                        Archived Categories
                    </a>
                @endif


                {{-- job category button --}}
                <a href="{{ route('job-categories.create') }}"
                    class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring focus:ring-blue-500">
                    Add Job Category
                </a>
            </div>
        </div>
        {{-- job category table --}}
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600"> category Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600"> Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">
                            {{ $category->name }}
                        </td>
                        <td>
                            @if (request()->input('archived') == 'true')
                                {{-- restore button --}}
                                <form action="{{ route('job-categories.restore', $category->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="text-green-500 hover:text-green-700">🔄 Restore</button>
                                </form>
                            @else
                                    {{-- edit button --}}
                                    <a href="{{ route('job-categories.edit', $category->id) }}"
                                        class="text-blue-600 hover:text-blue-900">🖋️Edit</a>
                                </td>
                                {{-- delete button --}}
                                <td>
                                    <form action="{{ route('job-categories.destroy', $category->id) }}" method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this category?');"
                                        class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">🗃️Archive</button>
                                    </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-6 py-4 text-gray-800">No Categories found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>