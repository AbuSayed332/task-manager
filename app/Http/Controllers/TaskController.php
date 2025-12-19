<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET ALL TASKS
    public function index(Request $request)
    {
        $query = Task::where('user_id', $request->user()->id);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $tasks = $query->orderBy('due_date', 'asc')->paginate(10);

        return response()->json($tasks);
    }

    // GET SINGLE TASK
    public function show(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        return response()->json($task);
    }

    // CREATE TASK
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|in:pending,in_progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $task = Task::create([
            ...$validated,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($task, 201);
    }

    // UPDATE TASK
    public function update(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->update($request->only([
            'title',
            'description',
            'status',
            'due_date',
        ]));

        return response()->json($task);
    }

    // DELETE TASK
    public function destroy(Request $request, $id)
    {
        $task = Task::findOrFail($id);

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted successfully']);
    }
}
