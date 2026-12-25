<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;

class SuperAdminTaskController extends Controller
{
    public function index()
    {
        $task = Task::with('user')->latest()->get();

        return view('admin.super-admin.index', compact('task'));
    }

    public function show(string $id)
    {
        $task = Task::with('user')->findOrFail($id);

        return view('admin.super-admin.show', compact('task'));
    }
}
