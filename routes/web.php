<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


// Route::get('/', function () {
//     return redirect()->route('students.index');
// });

// Route::resource('students', StudentController::class);

route::controller(StudentController::class)->group(function () {
    Route::get('/students', 'index')->name('students.index');
    Route::get('/students/create', 'create')->name('students.create');
    Route::post('/students', 'store')->name('students.store');
    Route::get('/students/{id}/edit', 'edit')->name('students.edit');
    Route::put('/students/{id}', 'update')->name('students.update');
    Route::delete('/students/{id}', 'destroy')->name('students.destroy');
});


