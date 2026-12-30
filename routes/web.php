<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Counselor;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Student;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

Route::get('/', [PageController::class, 'landing'])->name('home');
Route::post('/sobat/tanya', ChatbotController::class)->middleware('throttle:15,1')->name('chatbot');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Mahasiswa
Route::middleware(['auth', 'role:student'])->prefix('mahasiswa')->name('student.')->group(function () {
    Route::get('/', [Student\ReportController::class, 'index'])->name('dashboard');
    Route::get('/laporan/buat', [Student\ReportController::class, 'create'])->name('reports.create');
    Route::post('/laporan', [Student\ReportController::class, 'store'])->name('reports.store');
    Route::get('/laporan/{report}', [Student\ReportController::class, 'show'])->name('reports.show');
    Route::post('/laporan/{report}/jadwal', [Student\ScheduleController::class, 'store'])->name('schedules.store');
    Route::post('/jadwal/{schedule}/batal', [Student\ScheduleController::class, 'cancel'])->name('schedules.cancel');
});

// Konselor
Route::middleware(['auth', 'role:counselor'])->prefix('konselor')->name('counselor.')->group(function () {
    Route::get('/', [Counselor\ReportController::class, 'index'])->name('dashboard');
    Route::get('/laporan/{report}', [Counselor\ReportController::class, 'show'])->name('reports.show');
    Route::post('/laporan/{report}/ambil', [Counselor\ReportController::class, 'claim'])->name('reports.claim');
    Route::post('/laporan/{report}/status', [Counselor\ReportController::class, 'updateStatus'])->name('reports.status');
    Route::post('/laporan/{report}/ai/ulang', [Counselor\ReportController::class, 'retryAi'])->name('ai.retry');
    Route::post('/ai/{record}/simpan', [Counselor\ReportController::class, 'saveAi'])->name('ai.save');
    Route::post('/ai/{record}/setujui', [Counselor\ReportController::class, 'approveAi'])->name('ai.approve');
    Route::post('/ai/{record}/tolak', [Counselor\ReportController::class, 'rejectAi'])->name('ai.reject');
    Route::post('/jadwal/{schedule}/konfirmasi', [Counselor\ScheduleController::class, 'confirm'])->name('schedules.confirm');
    Route::post('/jadwal/{schedule}/tolak', [Counselor\ScheduleController::class, 'decline'])->name('schedules.decline');
    Route::post('/laporan/{report}/catatan', [Counselor\ReportController::class, 'addNote'])->name('notes.store');
});

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/pengguna', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/pengguna', [Admin\UserController::class, 'store'])->name('users.store');
    Route::put('/pengguna/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::post('/pengguna/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset');
    Route::delete('/pengguna/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/kategori', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
});

// Profil: semua pengguna yang sudah login (mahasiswa, konselor, admin)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});