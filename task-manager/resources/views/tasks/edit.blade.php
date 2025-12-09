@extends('layouts.app')

@section('content')
<h1>{{ auth()->user()->role === 'admin' ? 'Edit Task' : 'Update Task Status' }}</h1>
<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
            @method('PUT')

            @if(auth()->user()->role === 'admin')
                <div class="mb-3">
                    <label>Task Title</label>
                    <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $task->description }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Department</label>
                        <select name="department_id" class="form-control" required>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ $task->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Assign To</label>
                        <select name="assigned_to" class="form-control" required>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->first_name }} {{ $user->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ $task->start_date }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ $task->end_date }}" class="form-control" required>
                    </div>
                </div>
            @else
                <div class="mb-3">
                    <label>Task Title</label>
                    <input type="text" class="form-control" value="{{ $task->title }}" disabled>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" disabled>{{ $task->description }}</textarea>
                </div>
            @endif

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Pending" {{ $task->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Viewed" {{ $task->status == 'Viewed' ? 'selected' : '' }}>Viewed</option>
                    <option value="In Progress" {{ $task->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="Completed" {{ $task->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Delayed" {{ $task->status == 'Delayed' ? 'selected' : '' }}>Delayed</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Completion Description / Remarks</label>
                <textarea name="completion_description" class="form-control" rows="3">{{ $task->completion_description }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
