<div class="flex flex-wrap items-center gap-2">
    <a href="{{ route('students.show', $student) }}" class="inline-flex items-center rounded bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-200">
        View
    </a>

    @can('update-student')
        <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700">
            Edit
        </a>
    @endcan

    @can('delete-student')
        <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline">
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="inline-flex items-center rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700"
                onclick="return confirm('Delete this student?')"
            >
                Delete
            </button>
        </form>
    @endcan
</div>
