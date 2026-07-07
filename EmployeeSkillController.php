<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Skill;
use Illuminate\Http\Request;

class EmployeeSkillController extends Controller
{
    public function index(Employee $employee)
    {
        $skills = Skill::orderBy('skill_name')->get();

        return view('employee-skills.index', compact('employee', 'skills'));
    }

    public function store(Request $request, Employee $employee)
    {
        $employee->skills()->attach($request->skill_id, [

            'proficiency_level' => $request->proficiency_level,
            'last_training_date' => $request->last_training_date

        ]);

        return redirect()
            ->route('employees.skills.index', $employee)
            ->with('success', 'Skill assigned successfully.');
    }

    public function destroy(Employee $employee, Skill $skill)
    {
        $employee->skills()->detach($skill->id);

        return redirect()
            ->route('employees.skills.index', $employee)
            ->with('success', 'Skill removed successfully.');
    }
}