<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;

class TrainingController extends Controller
{
    public function index()
    {
        $recommendations = [];

        $employees = Employee::with('skills')->get();
        $tasks = Task::with('skill')->get();

        foreach ($employees as $employee) {

            foreach ($tasks as $task) {

                if (!$employee->skills->contains('id', $task->skill_id)) {

                    $recommendations[] = [
                        'employee' => $employee->full_name,
                        'department' => $employee->department,
                        'required_skill' => $task->skill->skill_name,
                        'task' => $task->task_name,
                    ];

                }

            }

        }

        return view('training.index', compact('recommendations'));
    }
}