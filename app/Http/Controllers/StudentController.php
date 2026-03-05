<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return view('index');
    }
    
    public function getstudents(Request $request)
    {
        $students = Student::query();
        return DataTables::of($students)
        ->addColumn('action', function ($student) {
            return '<button class="btn btn-sm btn-primary">Edit</button>';
        })
        ->rawColumns(['action'])
        ->make(true);
    }
}
