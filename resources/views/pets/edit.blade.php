<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Pet') }} - {{ $pet->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('pets.update', $pet) }}">
                        @csrf
                        @method('PUT')

                        <!-- Pet Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700">Pet Name *</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $pet->name) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Species -->
                        <div class="mb-4">
                            <label for="species" class="block text-sm font-medium text-gray-700">Species *</label>
                            <input type="text" name="species" id="species" value="{{ old('species', $pet->species) }}" required
                                placeholder="e.g., Dog, Cat, Bird"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('species') border-red-500 @enderror">
                            @error('species')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Breed -->
                        <div class="mb-4">
                            <label for="breed" class="block text-sm font-medium text-gray-700">Breed</label>
                            <input type="text" name="breed" id="breed" value="{{ old('breed', $pet->breed) }}"
                                placeholder="e.g., Golden Retriever, Persian"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('breed') border-red-500 @enderror">
                            @error('breed')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Age -->
                        <div class="mb-4">
                            <label for="age" class="block text-sm font-medium text-gray-700">Age (years)</label>
                            <input type="number" name="age" id="age" value="{{ old('age', $pet->age) }}" min="0"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('age') border-red-500 @enderror">
                            @error('age')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Medical Notes -->
                        <div class="mb-4">
                            <label for="medical_notes" class="block text-sm font-medium text-gray-700">Medical Notes</label>
                            <textarea name="medical_notes" id="medical_notes" rows="4"
                                placeholder="Any allergies, medical conditions, or special notes..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('medical_notes') border-red-500 @enderror">{{ old('medical_notes', $pet->medical_notes) }}</textarea>
                            @error('medical_notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex items-center justify-end mt-4 space-x-3">
                            <a href="{{ route('pets.show', $pet) }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Update Pet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
