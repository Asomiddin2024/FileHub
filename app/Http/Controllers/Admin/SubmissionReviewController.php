<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionReviewController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()
            ->where('user_id', auth()->id())
            ->withCount('submissions')
            ->withCount(['submissions as unreviewed_submissions_count' => function (Builder $query): void {
                $query->whereNull('reviewed_at');
            }])
            ->latest()
            ->paginate(10);

        return view('admin.submissions.index', compact('tasks'));
    }

    public function review(Request $request, Submission $submission): RedirectResponse
    {
        $submission = $this->findOwnedSubmission($submission);

        $validated = $request->validate([
            'admin_comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $submission->update([
            'admin_comment' => $validated['admin_comment'] ?? null,
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()->id,

        ]);

        return redirect()
            ->route('admin.tasks.show', $submission->task_id)
            ->with('success', 'Javob tekshirildi va izoh saqlandi.');
    }

    public function download(Submission $submission): StreamedResponse
    {
        $submission = $this->findOwnedSubmission($submission);

        abort_unless(Storage::disk('local')->exists($submission->file), 404);

        $extension = pathinfo($submission->file, PATHINFO_EXTENSION);
        $filename = 'javob-'.$submission->id.($extension ? '.'.$extension : '');

        return Storage::disk('local')->download($submission->file, $filename);
    }

    private function findOwnedSubmission(Submission $submission): Submission
    {
        return Submission::query()
            ->whereKey($submission->id)
            ->whereHas('task', function (Builder $query): void {
                $query->where('user_id', auth()->id());
            })
            ->firstOrFail();
    }
}
