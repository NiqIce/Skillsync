<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['employee','task'])
            ->latest()
            ->paginate(10);

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $tasks = Task::with('skill')->orderBy('task_name')->get();

        return view('assignments.create', compact('tasks'));
    }

    public function recommend(Request $request)
    {
        $request->validate([
            'task_id'=>'required|exists:tasks,id',
            'assigned_date'=>'required'
        ]);

        $task = Task::with('skill')->findOrFail($request->task_id);

        $recommendation = $this->findBestEmployee($task);

        return view(
            'assignments.create',
            [
                'tasks'=>Task::with('skill')->orderBy('task_name')->get(),
                'recommendation'=>$recommendation,
                'selectedTask'=>$task,
                'assignedDate'=>$request->assigned_date
            ]
        );
    }

    public function store(Request $request)
    {
        Assignment::create([
            'employee_id'=>$request->employee_id,
            'task_id'=>$request->task_id,
            'assigned_date'=>$request->assigned_date,
            'assignment_status'=>'Assigned',
            'match_score'=>$request->match_score,
            'recommendation_reason'=>$request->recommendation_reason,
        ]);

        return redirect()
            ->route('assignments.index')
            ->with('success','Assignment created successfully.');
    }

    private function findBestEmployee(Task $task)
    {
        $employees = Employee::with('skills')->get();

        $best = null;
        $highest = -1;
        $reason = '';

        foreach($employees as $employee){

            $score = 0;
            $messages = [];

            foreach($employee->skills as $skill){

                if($skill->id == $task->skill_id){

                    $score += 70;
                    $messages[] = "Required Skill";

                    if($employee->department == $task->department){
                        $score += 20;
                        $messages[] = "Department Match";
                    }

                    switch($skill->pivot->proficiency_level){

                        case "Expert":
                            $score += 10;
                            $messages[]="Expert";
                            break;

                        case "Advanced":
                            $score += 8;
                            $messages[]="Advanced";
                            break;

                        case "Intermediate":
                            $score += 5;
                            $messages[]="Intermediate";
                            break;

                        default:
                            $score += 2;
                            $messages[]="Beginner";

                    }

                }

            }

            if($score > $highest){

                $highest = $score;
                $best = $employee;
                $reason = implode(", ",$messages);

            }

        }

        if(!$best || $highest <= 0){
            return null;
        }

        return [
            'employee'=>$best,
            'score'=>$highest,
            'reason'=>$reason
        ];
    }

    public function show(Assignment $assignment){}
    public function edit(Assignment $assignment){}
    public function update(Request $request, Assignment $assignment){}

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();

        return redirect()
            ->route('assignments.index')
            ->with('success','Assignment deleted successfully.');
    }
}