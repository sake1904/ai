<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FaceRecognitionController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InitiationController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

Route::middleware('auth')->group(function () {
	Route::get('/', [DashboardController::class, 'index']);
	Route::get('/dashboard', [DashboardController::class, 'index']);
	Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
	Route::get('/initiation', [InitiationController::class, 'index'])->name('initiation.index');

	Route::get('/students', [StudentController::class, 'index'])->name('students.index');
	Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
	Route::post('/students', [StudentController::class, 'store'])->name('students.store');
	Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');

	Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
	Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
	Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
	Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
	Route::post('/groups/{group}/members', [GroupController::class, 'addMember'])->name('groups.members.store');

	Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
	Route::post('/attendance/import', [AttendanceController::class, 'import'])->name('attendance.import');
	Route::get('/attendance/manual', [AttendanceController::class, 'manual'])->name('attendance.manual');
	Route::post('/attendance/manual', [AttendanceController::class, 'storeManual'])->name('attendance.manual.store');
	Route::get('/attendance/export', [AttendanceController::class, 'export'])->name('attendance.export');

	Route::get('/face', [FaceRecognitionController::class, 'show']);
	Route::post('/face/recognize', [FaceRecognitionController::class, 'recognize']);
	Route::get('/face/attendance', [FaceRecognitionController::class, 'attendance']);
	Route::post('/face/start', [FaceRecognitionController::class, 'start'])->name('face.start');

	Route::middleware('admin')->group(function () {
		Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
		Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
		Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
	});
});
