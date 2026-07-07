@extends('layouts.admin')

@section('content')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">

    <h2>Tasks</h2>

    <div class="d-flex">

        <form action="{{ route('tasks.index') }}" method="GET" class="d-flex me-2">

            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search task..."
                value="{{ request('search') }}">

            <button class="btn btn-primary ms-2">
                Search
            </button>

        </form>

        <a href="{{ route('tasks.create') }}" class="btn btn-success">
            Add Task
        </a>

    </div>

</div>

<table class="table table-bordered table-striped">

    <thead class="table-dark">

        <tr>
            <th>ID</th>
            <th>Task Name</th>
            <th>Department</th>
            <th>Required Skill</th>
            <th>Priority</th>
            <th>Description</th>
            <th width="170">Actions</th>
        </tr>

    </thead>

    <tbody>

    @forelse($tasks as $task)

        <tr>

            <td>{{ $task->id }}</td>
            <td>{{ $task->task_name }}</td>
            <td>{{ $task->department }}</td>
            <td>{{ $task->skill->skill_name }}</td>
            <td>{{ $task->priority }}</td>
            <td>{{ $task->task_description }}</td>

            <td>

                <a href="{{ route('tasks.edit',$task) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('tasks.destroy',$task) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this task?')">
                        Delete
                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>
            <td colspan="7" class="text-center">
                No tasks found.
            </td>
        </tr>

    @endforelse

    </tbody>

</table>

<div class="mt-3">
    {{ $tasks->links() }}
</div>

@endsection
