<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Task::query();

        if ($user->role !== 'admin') {
            $query->where('assigned_to', $user->id);
        }

        $stats = [
            'pending' => (clone $query)->whereIn('status', ['Pending', 'Viewed'])->count(),
            'in_progress' => (clone $query)->where('status', 'In Progress')->count(),
            'completed' => (clone $query)->where('status', 'Completed')->count(),
            'delayed' => (clone $query)->where('status', 'Delayed')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
