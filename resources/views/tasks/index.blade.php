@extends('layouts.app')

@section('content')
<h1 class="mb-4">Tasks</h1>
@if(auth()->user()->role === 'admin')
<a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">Add Task</a>
@endif

<div class="card">
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Department</th>
                    <th>Assigned To</th>
                    <th>Title</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->department->name ?? 'N/A' }}</td>
                    <td>{{ $task->assignedUser->first_name ?? 'N/A' }} {{ $task->assignedUser->last_name ?? '' }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->start_date }}</td>
                    <td>{{ $task->end_date }}</td>
                    <td>
                        <span class="badge bg-{{ match($task->status) { 'Completed' => 'success', 'Pending' => 'secondary', 'In Progress' => 'warning', 'Delayed' => 'danger', default => 'info' } }}">{{ $task->status }}</span>
                    </td>
                    <td>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-primary btn-sm">Edit/View</a>
                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
