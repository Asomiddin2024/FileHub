<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashbortController extends Controller
{
    public function index()
    {
//        dd(now()->format('Y-m-d H:i:s'));
        return view('admin.dashboard');
    }
}
