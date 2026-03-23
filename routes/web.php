<?php

use App\Filament\Pages\Auth\ResetPassword;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home.index')->name('home.index');
Route::livewire('/blog', 'pages::blog.index')->name('blog.index');
Route::livewire('/login', 'pages::login.index')->name('login.index')->middleware('guest');
Route::livewire('/blog/post/{post:slug}', 'pages::blog.show')->name('blog.post.show');
// Route::livewire('/admin/password-reset/reset', ResetPassword::class)->name('filament.admin.auth.password-reset.reset');
