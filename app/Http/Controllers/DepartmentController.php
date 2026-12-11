<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate(['dept_name' => 'required|string|max:255']);
        Department::create($request->only(['dept_name', 'manager_id', 'location_id']));
        return back()->with('success', 'Department added!');
    }

    public function update(Request $request, Department $department)
    {
        $request->validate(['dept_name' => 'required|string|max:255']);
        $department->update($request->only(['dept_name', 'manager_id', 'location_id']));
        return back()->with('success', 'Department updated!');
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return back()->with('success', 'Department deleted!');
    }
}
