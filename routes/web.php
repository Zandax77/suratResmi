<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\SettingController;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin panel — protected by auth
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/invitations', [InvitationController::class, 'index'])->name('admin.invitations.index');
    Route::get('/invitations/create', [InvitationController::class, 'create'])->name('admin.invitations.create');
    Route::post('/invitations', [InvitationController::class, 'store'])->name('admin.invitations.store');

    // Edit Invitation
    Route::get('/invitations/{invitation}/edit', [InvitationController::class, 'edit'])->name('admin.invitations.edit');
    Route::put('/invitations/{invitation}', [InvitationController::class, 'update'])->name('admin.invitations.update');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
});

// Public invitation routes (for viewing/printing — no auth needed)
Route::get('/invitations/template/download', [InvitationController::class, 'downloadTemplate'])->name('invitations.template');
Route::get('/invitations/{invitation}', [InvitationController::class, 'show'])->name('invitations.show');
Route::get('/invitations/{invitation}/print', [InvitationController::class, 'printAll'])->name('invitations.print_all');
Route::get('/invitations/{invitation}/print-attendance', [InvitationController::class, 'printAttendance'])->name('invitations.print_attendance');
Route::get('/invitations/{invitation}/print/{recipient}', [InvitationController::class, 'printSingle'])->name('invitations.print_single');
Route::get('/invitations/{invitation}/scanner', [InvitationController::class, 'scanner'])->name('invitations.scanner');
Route::post('/invitations/{invitation}/attend', [InvitationController::class, 'markAttendance'])->name('invitations.attend');
