<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UrlController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use App\Models\Url;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//route
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'index'])->name('loginview');
    Route::post('/login',[AuthController::class,'login'])->name('login');
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard',[UrlController::class,'showurl'])->name('dashboard');
    Route::get('/users',[UserController::class,'users'])->name('usersview')->middleware(RoleMiddleware::class . ':superadmin,admin');
    Route::get('/logout',[AuthController::class,'logout'])->name('logout');
    Route::get('/create',[UserController::class,'create'])->name('createview')->middleware(RoleMiddleware::class . ':superadmin,admin');
    Route::post('/store',[UserController::class,'store'])->name('create')->middleware(RoleMiddleware::class . ':superadmin,admin');
    Route::post('/url',[UrlController::class,'short'])->name('short')->middleware(RoleMiddleware::class .':admin,member');
    Route::get('/url',[UrlController::class,'urlgen'])->name('urlgen');
    Route::get('/urls',[UrlController::class,'showurl'])->name('showurl');
    Route::get('/companies', [CompanyController::class, 'index'])
    ->name('companies.index')->middleware(RoleMiddleware::class .':superadmin');

});

Route::get('/{code}',function ($code){
    $url=Url::where('short_url',$code)->firstOrFail();
    $url->increment('clicks');
    return redirect($url->original_url);
});
