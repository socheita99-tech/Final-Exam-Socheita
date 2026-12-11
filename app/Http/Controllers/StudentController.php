<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('department');

        // Search by name, email, or department
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('department', function ($dq) use ($search) {
                      $dq->where('dept_name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by Department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Filter by Gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Sort
        if ($request->sort == 'oldest') {
            $query->oldest('student_id');
        } else {
            $query->latest('student_id');
        }

        $students = $query->paginate(10)->withQueryString();
        $departments = Department::all();
        $totalStudents = Student::count();
        $totalDepartments = Department::count();

        return view('students.index', compact('students', 'departments', 'totalStudents', 'totalDepartments'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('students.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'gender' => 'required|in:Male,Female',
            'enrollment_date' => 'required|date',
            'department_id' => 'required|exists:departments,dept_id',
            'description' => 'nullable|string',
        ]);

        Student::create($request->all());
        return redirect()->route('students.index')->with('success', 'Student registered successfully!');
    }

    public function edit(Student $student)
    {
        $departments = Department::all();
        return view('students.edit', compact('student', 'departments'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->student_id . ',student_id',
            'gender' => 'required|in:Male,Female',
            'enrollment_date' => 'required|date',
            'department_id' => 'required|exists:departments,dept_id',
            'description' => 'nullable|string',
        ]);

        $student->update($request->all());
        return redirect()->route('students.index')->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
    }
}
