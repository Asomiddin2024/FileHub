<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $task = Task::with('user')
            ->withCount('submissions')
            ->withCount(['submissions as unreviewed_submissions_count' => function ($query) {
                $query->whereNull('reviewed_at');
            }])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('admin.tasks.index', compact('task'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|max:10240',
            'deadline' => 'required|date',
            'max_attempts'=>'required|integer',
        ]);

        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')
                ->store('tasks', 'public');
        }

        $validated['user_id'] = auth()->id();

        Task::create($validated);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Topshiriq yaratildi!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::where('user_id', auth()->id())->findOrFail($id);
        $submissions = $task->submissions()
            ->with(['user', 'reviewer'])
            ->latest()
            ->get();

        return view('admin.tasks.show', compact('task', 'submissions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('admin.tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'file' => 'nullable|file|max:10240',
            'deadline' => 'required|date',
            'max_attempts'=>'required|integer',
        ]);

        if ($request->hasFile('file')) {
            if ($task->file) {
                Storage::disk('public')->delete($task->file);
            }

            $validated['file'] = $request->file('file')
                ->store('tasks', 'public');
        }

        $task->update($validated);

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Topshiriq yangilandi!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);
        if ($task->file) {
            Storage::disk('public')->delete($task->file);
        }

        $task->delete();

        return redirect()
            ->route('admin.tasks.index')
            ->with('success', 'Topshiriq o‘chirildi!');
    }
}
