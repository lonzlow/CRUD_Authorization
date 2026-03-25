<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        Gate::authorize('viewAny-student');

        return view('students.index');
    }

    public function getstudents(Request $request)
    {
        Gate::authorize('viewAny-student');

        return DataTables::of(Student::query())
            ->addColumn('action', fn (Student $student) => view('students.partials.actions', compact('student'))->render())
            ->rawColumns(['action'])
            ->make(true);
    }

    // Create
    public function create()
    {
        Gate::authorize('create-student');
        
        return view('students.create');
    }

    // Store
    public function store(Request $request)
    {
        Gate::authorize('create-student');

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email',
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'birthday' => 'required|date_format:Y-m-d',
            'gender' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1',
            
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student registered successfully!');
    }

    //display
    public function show(Student $student)
    {
        Gate::authorize('view-student', $student);

        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        Gate::authorize('update-student');

        return view('students.edit', compact('student'));
    }

    //update
    public function update(Request $request, Student $student)
    {
        Gate::authorize('update-student');

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'birthday' => 'required|date_format:Y-m-d',
            'gender' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_level' => 'required|integer|min:1',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        Gate::authorize('delete-student');

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
