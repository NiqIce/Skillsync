<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Skill;
use App\Models\Task;
use App\Models\Assignment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'employees' => Employee::count(),
            'skills' => Skill::count(),
            'tasks' => Task::count(),
            'assignments' => Assignment::count(),
        ]);
    }
}