<?php

namespace App\Http\Controllers;

use App\Events\TaskCompleted;
use App\Events\TaskCreated;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks
     */
    public function index(): View
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $tasks = Task::with('creator')->latest()->get();
        } else {
            $tasks = Task::where('created_by', $user->id)->latest()->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created task
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'pending',
            'due_date' => $request->due_date,
            'created_by' => Auth::id(),
        ]);

        // Dispatch TaskCreated event
        event(new TaskCreated($task));

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    /**
     * Display the specified task
     */
    public function show(Task $task): View
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task
     */
    public function edit(Task $task): View
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified task
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $oldStatus = $task->status;

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);

        // Dispatch TaskCompleted event if status changed to completed
        if ($oldStatus !== 'completed' && $task->status === 'completed') {
            event(new TaskCompleted($task));
        }

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    /**
     * Remove the specified task
     */
    public function destroy(Task $task): RedirectResponse
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            abort(403, 'Unauthorized access');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    /**
     * Update task status (for admins)
     */
    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            abort(403, 'Only admins can change task status');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $oldStatus = $task->status;
        $task->update(['status' => $request->status]);

        // Dispatch TaskCompleted event if status changed to completed
        if ($oldStatus !== 'completed' && $task->status === 'completed') {
            event(new TaskCompleted($task));
        }

        return redirect()->route('tasks.index')->with('success', 'Task status updated successfully!');
    }

    // ============ API Methods ============

    /**
     * Get all tasks (API)
     */
    public function apiIndex(): JsonResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $tasks = Task::with('creator')->latest()->get();
        } else {
            $tasks = Task::where('created_by', $user->id)->latest()->get();
        }

        return response()->json([
            'success' => true,
            'data' => $tasks
        ], 200);
    }

    /**
     * Store a new task (API)
     */
    public function apiStore(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'pending',
            'due_date' => $request->due_date,
            'created_by' => Auth::id(),
        ]);

        // Dispatch TaskCreated event
        event(new TaskCreated($task));

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task->load('creator')
        ], 201);
    }

    /**
     * Update a task (API)
     */
    public function apiUpdate(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $oldStatus = $task->status;

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ]);

        // Dispatch TaskCompleted event if status changed to completed
        if ($oldStatus !== 'completed' && $task->status === 'completed') {
            event(new TaskCompleted($task));
        }

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task->load('creator')
        ], 200);
    }

    /**
     * Delete a task (API)
     */
    public function apiDestroy(Task $task): JsonResponse
    {
        $user = Auth::user();

        // Check authorization
        if (!$user->isAdmin() && $task->created_by !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ], 200);
    }
}

