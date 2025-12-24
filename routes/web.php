<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Models\HelmetLog;
use App\Http\Controllers\LogController;


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/logs', function () {
    $logs = HelmetLog::orderByDesc('id')->paginate(20);
    return view('logs.index', compact('logs'));
})->name('logs.index');

Route::get('/chart-data', function(){
        $logs = HelmetLog::orderBy('created_at', 'desc') ->limit(30)->get() ->sortBy('created_at')  ->values();
        return response()->json([
        'labels' => $logs->pluck('created_at')->map->format('H:i:s'),
        'temperature' => $logs->pluck('temperature'),
        'humidity' => $logs->pluck('humidity'),
    ]);
})->name('chart.data');

Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
