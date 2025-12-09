@extends('layouts.app')

@section('content')
<h1>Edit Department</h1>
<div class="card mt-3">
    <div class="card-body">
        <form action="{{ route('departments.update', $department->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Department Name</label>
                <input type="text" name="name" value="{{ $department->name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Enable" {{ $department->status == 'Enable' ? 'selected' : '' }}>Enable</option>
                    <option value="Disable" {{ $department->status == 'Disable' ? 'selected' : '' }}>Disable</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
