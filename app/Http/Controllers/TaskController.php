<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        return view('tasks.index');
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        $query = $user->is_admin()
            ? Task::query()
            : $user->tasks();

        if ($search !== '') {
            $query->where('title', 'like', '%'.$search.'%');
        }

        return response()->json(
            $query->latest()->get([
                'id',
                'title',
                'description',
                'status',
                'due_date',
            ])
        );
    }

    public function data(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $page = max(1, (int) $request->query('page', 1));
        $pageSize = 10;
        $user = $request->user();

        $query = $user->is_admin()
            ? Task::query()
            : $user->tasks();

        if ($search !== '') {
            $query->where('title', 'like', '%'.$search.'%');
        }

        $total = (clone $query)->count();
        $tasks = $query
            ->latest()
            ->skip(($page - 1) * $pageSize)
            ->take($pageSize)
            ->get(['id', 'title', 'description', 'status', 'due_date']);

        return response()->json([
            'tasks' => $tasks,
            'current_page' => $page,
            'last_page' => max(1, (int) ceil($total / $pageSize)),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $validated = $request->validated();

        $request->user()->tasks()->create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        Gate::authorize('manage-tasks', $task);

        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        Gate::authorize('manage-tasks', $task);
        $validated = $request->validated();

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        Gate::authorize('manage-tasks', $task);
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
