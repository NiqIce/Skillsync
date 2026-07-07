@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h3>Add Task</h3>
    </div>

    <div class="card-body">

        <form action="{{ route('tasks.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Task Name</label>
                <input type="text"
                       name="task_name"
                       class="form-control"
                       required>
            </div>

            <div class="mb-3">
                <label>Department</label>

                <select name="department" class="form-select">

                    <option>Front Office</option>
                    <option>Housekeeping</option>
                    <option>Kitchen</option>
                    <option>Food & Beverage</option>
                    <option>Maintenance</option>
                    <option>Human Resources</option>

                </select>

            </div>

            <div class="mb-3">

                <label>Required Skill</label>

                <select name="skill_id" class="form-select">

                    @foreach($skills as $skill)

                        <option value="{{ $skill->id }}">
                            {{ $skill->skill_name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Priority</label>

                <select name="priority" class="form-select">

                    <option>Low</option>
                    <option>Medium</option>
                    <option>High</option>

                </select>

            </div>

            <div class="mb-3">

                <label>Description</label>

                <textarea
                    name="task_description"
                    class="form-control"
                    rows="4"></textarea>

            </div>

            <button class="btn btn-success">
                Save Task
            </button>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection