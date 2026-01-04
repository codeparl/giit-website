<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\pagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdministratorMiddleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;



// Load and register menu routes
try {
    $menuData = json_decode(Storage::disk('local')->get('json/menu.json'), true);
    registerMenuRoutes($menuData['primary'] ?? []);
    registerMenuRoutes($menuData['top'] ?? []);
} catch (\Exception $e) {
    Log::error('Menu route registration failed: '.$e->getMessage());
}

Route::get('/link', function(){
 create_symbolic_links();
 return 'links created!';
});



    Route::controller(pagesController::class)->group(function(){
    Route::get('/', 'home')->name('home');
    Route::get('/giit-news/{title?}', 'news')->name('news');
    Route::get('/application-form', 'application')->name('application');
    Route::post('/application', 'application');
    Route::post('/contact', 'contact')->name('contact.submit');
    Route::post('/subscribe', 'subscribe')->name('subscribe');
    Route::get('/our-admissions', 'admissions');
    Route::get('/search', 'search')->name('search');
});


Route::controller(adminController::class)->group(function () {

Route::middleware([AdministratorMiddleware::class, 'auth'])->group(function(){
Route::get('/admin','admin')->name('dashboard');
    Route::get('/admin/{post?}/{action?}', 'admin')->name('portal.admin');
      Route::get('/admin/{group?}/{post?}/{action?}', 'handleAjaxRequest');Route::post('/admin/{group?}/{post?}/{action?}', 'handleAjaxRequest');
      Route::prefix('admin/ajax/')->group(function () {
        Route::post('{group}/{post}/{action}', 'handleAjaxRequest'); //->middleware(['post']);
        Route::delete('/{post}/delete', 'handleDeleteRequest');
        Route::get('/{group}/{post}/{action}', 'handleAjaxRequest');
    });

});
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
