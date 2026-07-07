<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Skill;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $search = request('search');

        $tasks = Task::with('skill')
            ->when($search, function ($query) use ($search) {
                $query->where('task_name', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $skills = Skill::orderBy('skill_name')->get();

        return view('tasks.create', compact('skills'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'task_name' => 'required|max:255',
            'department' => 'required',
            'skill_id' => 'required|exists:skills,id',
            'priority' => 'required',
            'task_description' => 'nullable',
        ]);

        Task::create($request->all());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $skills = Skill::orderBy('skill_name')->get();

        return view('tasks.edit', compact('task', 'skills'));
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'task_name' => 'required|max:255',
            'department' => 'required',
            'skill_id' => 'required|exists:skills,id',
            'priority' => 'required',
            'task_description' => 'nullable',
        ]);

        $task->update($request->all());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
