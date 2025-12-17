<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\categoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;



// Route::middleware('guest')->group(function () {
//     Route::get('/login', [AuthController::class, 'login'])->name('login');
// });


Route::controller(HomeController::class)->group(function(){ 
    
    Route::get('/', 'index')->name('home');
    
    Route::get('/frontend/projects/show', 'project_details')->name('frontend.projects.show');
    
     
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



// Admin dashboard route
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::controller(AdminDashboardController::class)->group(function(){
    
    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    Route::get('/admin/settings', 'settings')->name('admin.settings');

  });

});

//ProfileController
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::post('/profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




//PageController

Route::controller(PageController::class)->group(function(){ 
    Route::get('/pages/message-confirmation', 'messageConfirmation')->name('pages.message-confirmation');
    Route::get('/pages/categoryPage/{id}/{slug}', 'categoryPage')->name('pages.categoryPage');
    
     
});



// CategoryController for category
Route::middleware('auth')->group(function () {
    Route::controller(CategoryController::class)->group(function(){
        Route::get('/admin/category/index', 'index')->name('admin.category.index');
        Route::get('/admin/category/create', 'create')->name('admin.category.create');
        Route::post('/admin/category/store', 'store')->name('admin.category.store');
        Route::get('/admin/category/edit/{id}', 'edit')->name('admin.category.edit');
        Route::post('/admin/category/update', 'update')->name('admin.category.update');
        Route::get('/admin/category/delete/{id}', 'delete')->name('admin.category.delete');

    });
});



// ContactController for Patient
Route::middleware('auth')->group(function () {
    Route::controller(ContactController::class)->group(function(){
        Route::get('/contact/create', 'create')->name('contact.create');
        Route::post('/contact/store', 'store')->name('contact.store');
        Route::get('/admin/contact/index', 'index')->name('admin.contact.index');
        Route::get('/admin/contact/view/{id}', 'view')->name('admin.contact.view');
        Route::get('/admin/contact/delete/{id}', 'delete')->name('admin.contact.delete');

    });
});


// ContactController without middieware for Patient
    Route::controller(ContactController::class)->group(function(){
        Route::get('/contact/create', 'create')->name('contact.create');
        Route::post('/contact/store', 'store')->name('contact.store');


 });


// PostController
Route::middleware('auth')->group(function () {
    Route::controller(PostController::class)->group(function(){
        Route::get('/admin/post/index', 'index')->name('admin.post.index');
        Route::get('/admin/post/create', 'create')->name('admin.post.create');
        Route::post('/admin/post/store', 'store')->name('admin.post.store');
        Route::get('/admin/post/edit/{id}', 'edit')->name('admin.post.edit');
        Route::post('/admin/post/update', 'update')->name('admin.post.update');
        Route::get('/admin/post/delete/{id}', 'delete')->name('admin.post.delete');

    });
});

Route::get('/category/{id}/products', [PostController::class, 'productsByCategory']);


//ProjectController
Route::middleware('auth')->group(function () {
    Route::controller(ProjectController::class)->group(function(){
        Route::get('/admin/projects/index', 'index')->name('admin.projects.index');
        Route::get('/admin/projects/create', 'create')->name('admin.projects.create');
        Route::post('/admin/projects/store', 'store')->name('admin.projects.store');
        Route::get('/admin/projects/edit/{id}', 'edit')->name('admin.projects.edit');
        Route::post('/admin/projects/update', 'update')->name('admin.projects.update');
        Route::get('/admin/projects/delete/{id}', 'delete')->name('admin.projects.delete');

    });
});



Route::get('/projects/{slug}', [ProjectController::class, 'show'])
    ->name('projects.show');



require __DIR__.'/auth.php';
