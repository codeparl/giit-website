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

Route::get('/', [ pagesController::class,'home'])->name('home');
function  routesFromMenu($menu){
    //check if the route already exists
    //if it does, skip it
        foreach ($menu as $key => $items) {
            if(Route::has($items['name']) )
             continue;

            Route::get($items['route'], [ pagesController::class,$items['action']])
                ->name($items['name']);

            if(isset($items['sub']))
              routesFromMenu($items['sub']['menu']);
        }
}

//register stroutes from the menu.js
foreach (loadJson('menu')as $name => $menu)
    routesFromMenu($menu);

Route::controller(adminController::class)->group(function () {
    Route::get('/admin','admin')->name('dashboard');
Route::middleware([AdministratorMiddleware::class])->group(function(){
     Route::get('/admin/{post?}/{action?}', 'admin')->name('portal.admin');
    Route::prefix('ajax/admin/')->group(function () {
        Route::post('/{post}/{action}', 'handleAjaxRequest'); //->middleware(['post']);
        Route::delete('/{post}/delete', 'handleDeleteRequest');
        Route::get('/{post}/{action}', 'handleAjaxRequest');
    });

});
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
