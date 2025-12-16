<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::controller(HomeController::class)->group(function(){ 
    
    Route::get('/', 'index')->name('home');
    
    //Route::get('/frontend/projects/show', 'project_details')->name('frontend.projects.show');
    
     
});


// Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(AdminDashboardController::class)->group(function(){
    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    });

});

//User Dashboard route
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::controller(UserDashboardController::class)->group(function(){
    
    Route::get('/user/dashboard', 'index')->name('user.dashboard');
    Route::get('/user/profile', 'profile')->name('user.profile');
    Route::get('/user/settings', 'settings')->name('user.settings');
    Route::get('/user/orders', 'orders')->name('user.orders');
    
    });

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



require __DIR__.'/auth.php';
