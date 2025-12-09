<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;
use App\Models\User;
use App\Models\Department;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            $tasks = Task::with(['department', 'assignedUser'])->get();
        } else {
            $tasks = Task::with(['department', 'assignedUser'])->where('assigned_to', $user->id)->get();
        }
        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $departments = Department::where('status', 'Enable')->get();
        $users = User::where('status', 'Enable')->where('role', 'employee')->get();
        return view('tasks.create', compact('departments', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'department_id' => 'required',
            'assigned_to' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        Task::create($request->all());
        return redirect()->route('tasks.index')->with('success', 'Task assigned successfully.');
    }

    public function edit(Task $task)
    {
        // Users can only update status
        if (auth()->user()->role !== 'admin' && $task->assigned_to !== auth()->id()) {
            abort(403);
        }

        $departments = Department::where('status', 'Enable')->get();
        $users = User::where('status', 'Enable')->where('role', 'employee')->get();
        return view('tasks.edit', compact('task', 'departments', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        if (auth()->user()->role !== 'admin') {
            // User can only update status
            $request->validate(['status' => 'required']);
            $task->update(['status' => $request->status, 'completion_description' => $request->completion_description]);
        } else {
             $request->validate([
                'title' => 'required',
                'department_id' => 'required',
                'assigned_to' => 'required',
            ]);
            $task->update($request->all());
        }
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}

