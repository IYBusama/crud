<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::controller(StudentController::class)->group(function () {
    Route::get('/students', 'index');
    Route::get('/students/create', 'create');
    Route::post('/students', 'store');
    Route::get('/students/{student}/edit', 'edit');
    Route::put('/students/{student}', 'update');
    Route::delete('/students/{student}', 'destroy');
});
