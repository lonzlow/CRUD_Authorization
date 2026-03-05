<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pet Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ $pet->name }}</h3>
                        
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Species</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->species }}</dd>
                            </div>

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Breed</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->breed ?? 'Not specified' }}</dd>
                            </div>

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Age</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->age ? $pet->age . ' years' : 'Not specified' }}</dd>
                            </div>

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Owner</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->owner->name }}</dd>
                            </div>

                            @if($pet->medical_notes && !auth()->user()->isGuest())
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Medical Notes</dt>
                                    <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $pet->medical_notes }}</dd>
                                </div>
                            @endif

                            @if(auth()->user()->isGuest() && $pet->medical_notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-sm font-medium text-gray-500">Medical Notes</dt>
                                    <dd class="mt-1 text-sm text-gray-500 italic">Private information - visible to owner and doctors only</dd>
                                </div>
                            @endif

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Registered On</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->created_at->format('F d, Y') }}</dd>
                            </div>

                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $pet->updated_at->format('F d, Y') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('pets.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                            Back to List
                        </a>

                        @can('update-pet', $pet)
                            <a href="{{ route('pets.edit', $pet) }}" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                Edit Pet
                            </a>
                        @endcan

                        @can('delete-pet', $pet)
                            <form action="{{ route('pets.destroy', $pet) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this pet?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    Delete Pet
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
