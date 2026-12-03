
<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Home route
Route::get('/', function () {
    return view('welcome');
});

// Guest routes (Login and Register)
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Students
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::resource('students', StudentController::class);

    // Courses
    Route::resource('courses', CourseController::class);

    // Default Role Test
    Route::get('/role-check', function () {
        return view('auth.role-check', [
            'user' => auth()->user()
        ]);
    })->name('role.check');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
