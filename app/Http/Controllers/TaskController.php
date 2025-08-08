<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks
    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }

    // Store a new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Task::create([
            'title' => $request->title,
            'completed' => false,
        ]);

        return redirect()->route('tasks.index');
    }

    // ✅ Handle update or delete in same form
    public function update(Request $request, Task $task)
    {
        if ($request->action === 'update') {
            $request->validate(['title' => 'required']);
            $task->update(['title' => $request->title]);
        } elseif ($request->action === 'delete') {
            $task->delete();
        }

        return redirect()->route('tasks.index');
    }
}
