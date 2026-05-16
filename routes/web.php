<?php

use App\Http\Controllers\ProcessControlController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/processes', [ProcessControlController::class, 'index'])->name('processes.index');
Route::get('/processes/{process}/download', [ProcessControlController::class, 'download'])->name('processes.download');
