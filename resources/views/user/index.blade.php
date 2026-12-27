<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Users {{ request()->input('archived') == 'true' ? '(Archived)' : '' }}
        </h2>
    </x-slot>

    <div class="over-flow-x-auto p-6">
        <x-toast-notification />

        <div class="flex justify-end">
            <div class="flex  item-center space-x-4">
                @if (request()->input('archived') == 'true')

                    {{-- Active --}}
                    <a href="{{ route('users.index') }}"
                        class="inline-flex item-center px-4 py-2 bg-black text-white rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Active Users
                    </a>

                @else
                    {{-- Archive company button --}}
                    <a href="{{ route('users.index', ['archived' => 'true'])  }}"
                        class="bg-black text-white px-4 py-2 rounded-md hover:bg-gray-800 focus:outline-none focus:ring focus:ring-blue-500">
                        Archived Users
                    </a>
                @endif

            </div>
        </div>
        {{-- job vacancy table --}}
        <table class="min-w-full divide-y divide-gray-200 rounded-lg shadow mt-4 bg-white">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Name</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Email</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Role</th>
                    <th class="px-6 py-3 text-center text-sm font-semibold text-gray-600"> Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="border-b">
                        <td class="px-6 py-4 text-gray-800">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-800"> {{ $user->email  }}</td>
                        <td class="px-6 py-4 text-gray-800">{{ $user->role }}</td>

                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">

                                @if (request()->input('archived') == 'true')

                                    {{-- restore button --}}
                                    <form action="{{ route('users.restore', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <button type="submit" class="text-green-500 hover:text-green-700">
                                            🔄 Restore
                                        </button>
                                    </form>

                                @else

                                    {{-- if role Admin dont show edit and archive button --}}
                                    @if ($user->role !== 'admin')

                                        {{-- edit button --}}
                                        <a href="{{ route('users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-900">
                                            🖋️ Edit
                                        </a>

                                        {{-- archive button --}}
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this user?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                🗃️ Archive
                                            </button>
                                        </form>

                                    @endif

                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-gray-800">No Users found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>