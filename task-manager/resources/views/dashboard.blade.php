@extends('layouts.app')

@section('content')
<h1 class="mt-4">Dashboard</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<div class="row mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body text-center">
                <div class="circle">{{ $stats['pending'] }}</div><br />
                <b>Pending Task</b>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body text-center">
                <div class="circle">{{ $stats['in_progress'] }}</div><br />
                <b>In Process Task</b>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body text-center">
                <div class="circle">{{ $stats['completed'] }}</div><br />
                <b>Completed Task</b>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body text-center">
                <div class="circle">{{ $stats['delayed'] }}</div><br />
                <b>Delayed Task</b>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <a href="{{ route('tasks.index') }}" class="btn btn-primary">View All Tasks</a>
    </div>
</div>
@endsection
