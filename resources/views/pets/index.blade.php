<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pets') }}
            </h2>
            @can('create-pet')
                <a href="{{ route('pets.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Register New Pet
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($pets->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Species</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Breed</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Age</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($pets as $pet)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $pet->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $pet->species }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $pet->breed ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $pet->age ?? 'N/A' }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $pet->owner->name }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                @can('view-pet', $pet)
                                                    <a href="{{ route('pets.show', $pet) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                                @endcan
                                                
                                                @can('update-pet', $pet)
                                                    <a href="{{ route('pets.edit', $pet) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                @endcan
                                                
                                                @can('delete-pet', $pet)
                                                    <form action="{{ route('pets.destroy', $pet) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                                    </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-gray-500">No pets registered yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
