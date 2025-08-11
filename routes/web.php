<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Contact;
use App\Livewire\AdminLogin;
use App\Livewire\AdminDashboard;
use App\Livewire\AdminLogs;
use App\Livewire\AdminBlogs;
use App\Livewire\BlogShow;
use App\Livewire\VisitorCounter;



Route::get('/', Home::class)->name('livewire.home');


Route::get('/home', Home::class)->name('livewire.home');

Route::get('/contact', Contact::class)->name('livewire.contact');

Route::get('/blog/{slug}', BlogShow::class)->name('blog.show');

Route::get('/visitor-counter', VisitorCounter::class)->name('visitor.counter');


// Admin routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', AdminLogin::class)->name('login');
    });
    
    Route::middleware('admin')->group(function () { 
        Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
        Route::get('/logs', AdminLogs::class)->name('logs');
        Route::get('/blogs', AdminBlogs::class)->name('blogs');
    });
});