<?php

use App\Http\Controllers\adminController;
use App\Http\Controllers\pagesController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AdministratorMiddleware;
use Illuminate\Support\Facades\Route;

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
});
//register stroutes from the menu.js


foreach (loadJson('menu')as $name => $menu)
    routesFromMenu($menu);


Route::controller(adminController::class)->group(function () {

Route::middleware([AdministratorMiddleware::class, 'auth'])->group(function(){
Route::get('/admin','admin')->name('dashboard');
    Route::get('/admin/{post?}/{action?}', 'admin')->name('portal.admin');
      Route::post('/admin/{group?}/{post?}/{action?}', 'handleAjaxRequest');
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
