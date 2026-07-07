@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3>Edit Task</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('tasks.update',$task) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label>Task Name</label>

                <input type="text"
                       name="task_name"
                       class="form-control"
                       value="{{ $task->task_name }}"
                       required>

            </div>

            <div class="mb-3">

                <label>Department</label>

                <select name="department" class="form-select">

                    @foreach([
                        'Front Office',
                        'Housekeeping',
                        'Kitchen',
                        'Food & Beverage',
                        'Maintenance',
                        'Human Resources'
                    ] as $department)

                        <option value="{{ $department }}"
                            {{ $task->department == $department ? 'selected' : '' }}>
                            {{ $department }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Required Skill</label>

                <select name="skill_id" class="form-select">

                    @foreach($skills as $skill)

                        <option value="{{ $skill->id }}"
                            {{ $task->skill_id == $skill->id ? 'selected' : '' }}>

                            {{ $skill->skill_name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Priority</label>

                <select name="priority" class="form-select">

                    @foreach(['Low','Medium','High'] as $priority)

                        <option value="{{ $priority }}"
                            {{ $task->priority == $priority ? 'selected' : '' }}>
                            {{ $priority }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="task_description"
                    class="form-control"
                    rows="4">{{ $task->task_description }}</textarea>

            </div>

            <button class="btn btn-primary">
                Update Task
            </button>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection