@php($student = $student ?? null)

<div class="grid grid-cols-1 gap-6 md:grid-cols-2">
    <div>
        <label for="first_name" class="block text-sm font-medium text-gray-700">First Name</label>
        <input
            type="text"
            name="first_name"
            id="first_name"
            value="{{ old('first_name', $student?->first_name ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('first_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="last_name" class="block text-sm font-medium text-gray-700">Last Name</label>
        <input
            type="text"
            name="last_name"
            id="last_name"
            value="{{ old('last_name', $student?->last_name ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('last_name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input
            type="email"
            name="email"
            id="email"
            value="{{ old('email', $student?->email ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
        <input
            type="text"
            name="phone"
            id="phone"
            value="{{ old('phone', $student?->phone ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('phone')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
        <input
            type="text"
            name="address"
            id="address"
            value="{{ old('address', $student?->address ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('address')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="birthday" class="block text-sm font-medium text-gray-700">Birthday</label>
        <input
            type="date"
            name="birthday"
            id="birthday"
            value="{{ old('birthday', $student?->birthday ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('birthday')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
        <select
            name="gender"
            id="gender"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
            <option value="">Select gender</option>
            @foreach (['Male', 'Female', 'Other'] as $genderOption)
                <option value="{{ $genderOption }}" @selected(old('gender', $student?->gender ?? '') === $genderOption)>
                    {{ $genderOption }}
                </option>
            @endforeach
        </select>
        @error('gender')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="course" class="block text-sm font-medium text-gray-700">Course</label>
        <input
            type="text"
            name="course"
            id="course"
            value="{{ old('course', $student?->course ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('course')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
        <input
            type="number"
            name="year_level"
            id="year_level"
            min="1"
            value="{{ old('year_level', $student?->year_level ?? '') }}"
            required
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >
        @error('year_level')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('students.index') }}" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">
        Cancel
    </a>
    <button type="submit" class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
        {{ $submitLabel }}
    </button>
</div>
