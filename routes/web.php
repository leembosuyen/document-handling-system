<?php

use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect('/login');
});

Route::livewire('/login', 'auth.login')
    ->middleware('guest')
    ->name('login');

Route::livewire('/register', 'auth.register')
    ->middleware('guest')
    ->name('register');

Route::livewire('/dashboard', 'dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::livewire('/documents', 'documents.index')
    ->middleware('auth')
    ->name('documents.index');

Route::livewire('/documents/upload', 'documents.upload')
    ->middleware('auth')
    ->name('documents.upload');

Route::get('/documents/{document}/download', function (Document $document) {
    abort_unless($document->user_id === Auth::id(), 403);

    return Storage::download($document->file_path, $document->original_name);
})->middleware('auth')->name('documents.download');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth')->name('logout');
