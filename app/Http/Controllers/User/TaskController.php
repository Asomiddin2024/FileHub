<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = Task::with(['submissions' => function (HasMany $query) use ($request): void {
            $query->where('user_id', $request->user()->id);
        }])
            ->latest()
            ->paginate(10);

        return view('tasks.index', compact('tasks'));
    }

    public function show(Request $request, Task $task): View
    {
        $submission = $task->submissions()
            ->where('user_id', $request->user()->id)
            ->first();

        return view('tasks.show', compact('task', 'submission'));
    }

    public function submit(Request $request, Task $task): RedirectResponse
    {

        if (now()->greaterThanOrEqualTo($task->deadline)) {
            return redirect()
                ->route('tasks.show', $task);
        }

        $validated = $request->validate([
            'file' => ['required', 'file', 'max:10240'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ], [
            'file.required' => 'Javob faylini tanlang.',
            'file.file' => 'Yuklangan fayl noto‘g‘ri.',
            'file.max' => 'Fayl hajmi 10 MB dan oshmasligi kerak.',
            'comment.max' => 'Izoh 2000 belgidan oshmasligi kerak.',
        ]);

        $user = $request->user();
        $submission = $user->submissions()->firstOrNew(['task_id' => $task->id]);

        $submission->attempts_count = $submission->attempts_count ?? 0;

        if ($submission->attempts_count >= $task->max_attempts) {
            return redirect()->route('tasks.show', $task);
        }

        $previousFile = $submission->file;
        $filePath = $request->file('file')->store('submissions', 'local');

        $submission->attempts_count = (int) $submission->attempts_count + 1;

        $submission->fill([
            'file' => $filePath,
            'comment' => $validated['comment'] ?? null,
            'admin_comment' => null,
            'reviewed_at' => null,
            'reviewed_by' => null,
        ])->save();

        if ($previousFile) {
            Storage::disk('local')->delete($previousFile);
        }

        return redirect()
            ->route('tasks.show', $task)
            ->with('success', 'Javobingiz yuborildi.');
    }
}
