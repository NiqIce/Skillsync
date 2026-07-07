<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Skill;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $search = request('search');

        $employees = Employee::with('skills')
            ->when($search, function ($query) use ($search) {
                $query->where('full_name', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $skills = Skill::orderBy('skill_name')->get();

        return view('employees.create', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone_number' => 'required|max:20',
            'department' => 'required',
            'position' => 'required',
        ]);

        $employee = Employee::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'department' => $request->department,
            'position' => $request->position,
            'employment_status' => 'Active',
        ]);

        $employee->skills()->sync($request->skills ?? []);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function edit(Employee $employee)
    {
        $skills = Skill::orderBy('skill_name')->get();

        return view('employees.edit', compact('employee', 'skills'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'full_name' => 'required|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone_number' => 'required|max:20',
            'department' => 'required',
            'position' => 'required',
            'employment_status' => 'required',
        ]);

        $employee->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'department' => $request->department,
            'position' => $request->position,
            'employment_status' => $request->employment_status,
        ]);

        $employee->skills()->sync($request->skills ?? []);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}