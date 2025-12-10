<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Livewire\App\Web\Project;
use App\Livewire\App\Web\ProjectFile;

// Sidebar - Home
// Dashboard
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Project
Route::get('/app/project', Project::class)
    ->middleware(['auth', 'role:admin|admin-hrd|hrd|fpk'])
    ->name('app.project');
// Project File
Route::get('/app/project/file/{slug}', ProjectFile::class)
    ->middleware(['auth', 'role:admin|admin-hrd|hrd|fpk'])
    ->name('app.project.file');

Route::view('/', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Sidebar - Setting
// User
Route::view('users', 'cms.settings.users')
    ->middleware(['auth', 'role:admin|admin-hrd'])
    ->name('users');
// Permission
    Route::view('permissions', 'cms.settings.permissions')
        ->middleware(['auth', 'role:admin'])
        ->name('permissions');
// Role
Route::view('roles', 'cms.settings.roles')
    ->middleware(['auth', 'role:admin'])
    ->name('roles');

// Sidebar - Profile
Route::view('my-account', 'cms.profile.my_account')
    ->middleware(['auth'])
    ->name('my-account');

Route::view('change-password', 'cms.profile.change_password')
    ->middleware(['auth'])
    ->name('change-password');

require __DIR__ . '/auth.php';
