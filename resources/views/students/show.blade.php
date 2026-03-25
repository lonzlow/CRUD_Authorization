<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Student Details') }}
            </h2>
            <div class="flex items-center gap-3">
                @can('update-student')
                    <a href="{{ route('students.edit', $student) }}" class="rounded bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">
                        Edit
                    </a>
                @endcan
                <a href="{{ route('students.index') }}" class="rounded bg-gray-200 px-4 py-2 font-semibold text-gray-700 hover:bg-gray-300">
                    Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Personal Information --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Personal Information</h3>
                </div>
                <div class="grid grid-cols-1 divide-y divide-gray-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">First Name</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->first_name }}</p>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Last Name</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->last_name }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 divide-y divide-gray-100 border-t border-gray-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Birthday</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->birthday }}</p>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Gender</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->gender }}</p>
                    </div>
                </div>
            </div>

            {{-- Contact Information --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Contact Information</h3>
                </div>
                <div class="grid grid-cols-1 divide-y divide-gray-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Email</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->email }}</p>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Phone</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->phone }}</p>
                    </div>
                </div>
                <div class="border-t border-gray-100 px-6 py-4">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Address</p>
                    <p class="mt-1 text-base font-medium text-gray-800">{{ $student->address }}</p>
                </div>
            </div>

            {{-- Academic Information --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Academic Information</h3>
                </div>
                <div class="grid grid-cols-1 divide-y divide-gray-100 sm:grid-cols-2 sm:divide-x sm:divide-y-0">
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Course</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->course }}</p>
                    </div>
                    <div class="px-6 py-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Year Level</p>
                        <p class="mt-1 text-base font-medium text-gray-800">{{ $student->year_level }}</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
