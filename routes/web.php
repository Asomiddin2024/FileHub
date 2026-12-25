<?php

use App\Http\Controllers\Admin\DashbortController;
use App\Http\Controllers\Admin\SubmissionReviewController;
use App\Http\Controllers\Admin\SuperAdminTaskController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\TaskController as UserTaskController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\SuperAdminMiddleware;
use App\Http\Middleware\UserMiddleware;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return auth()->user()->isUser()
        ? redirect()->route('tasks.index')
        : redirect()->route('admin.dashboard');
})->middleware('auth')->name('home');

Route::get('/dashboard', function () {
    return auth()->user()->isUser()
        ? redirect()->route('tasks.index')
        : redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', UserMiddleware::class])
    ->prefix('tasks')
    ->name('tasks.')
    ->group(function () {
        Route::get('/', [UserTaskController::class, 'index'])->name('index');
        Route::get('/{task}', [UserTaskController::class, 'show'])->name('show');
        Route::post('/{task}/submission', [UserTaskController::class, 'submit'])->name('submission.store');
    });

Route::middleware(['auth', EnsureSuperAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashbortController::class, 'index'])
            ->name('dashboard');

        Route::middleware([SuperAdminMiddleware::class])->group(function () {
            Route::resource('users', UserController::class);
            Route::get('/task', [SuperAdminTaskController::class, 'index'])
                ->name('task.index');

            Route::get('/task/{id}', [SuperAdminTaskController::class, 'show'])
                ->name('task.show');
        });

        Route::middleware([AdminMiddleware::class])->group(function () {
            Route::resource('tasks', TaskController::class);
            Route::get('submissions', [SubmissionReviewController::class, 'index'])
                ->name('submissions.index');
            Route::post('submissions/{submission}/review', [SubmissionReviewController::class, 'review'])
                ->name('submissions.review');
            Route::get('submissions/{submission}/file', [SubmissionReviewController::class, 'download'])
                ->name('submissions.download');
        });

    });

require __DIR__.'/auth.php';
