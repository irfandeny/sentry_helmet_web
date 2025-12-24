<?php

// app/Http/Controllers/LogController.php
namespace App\Http\Controllers;

use App\Models\HelmetLog;

class LogController extends Controller
{
    public function index()
    {
        $logs = HelmetLog::orderBy('created_at', 'desc')->paginate(30);

        return view('logs.index', compact('logs'));
    }
}

