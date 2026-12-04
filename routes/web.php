<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{RecipeController,RegisteredUserController,AuthenticatedSessionController,FavoriteController,AdminController};
use App\Http\Middleware\Admin;
Route::get('/',[RecipeController::class,'home'])->name('home');
Route::view('/about','about')->name('about');
Route::get('/recipes',[RecipeController::class,'index'])->name('recipes.index');
Route::get('/authors/{user}',[RecipeController::class,'author'])->name('authors.show');
Route::middleware('auth')->group(function(){
 Route::get('/my-recipes',[RecipeController::class,'mine'])->name('recipes.mine');
 Route::resource('recipes',RecipeController::class)->except(['index','show']);
 Route::get('/favorites',[FavoriteController::class,'index'])->name('favorites.index');
 Route::post('/recipes/{recipe}/favorite',[FavoriteController::class,'store'])->name('favorites.store');
 Route::delete('/recipes/{recipe}/favorite',[FavoriteController::class,'destroy'])->name('favorites.destroy');
 Route::get('/admin',[AdminController::class,'index'])->middleware(Admin::class)->name('admin.index');
 Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
});
Route::get('/recipes/{recipe}',[RecipeController::class,'show'])->whereNumber('recipe')->name('recipes.show');
Route::middleware('guest')->group(function(){
 Route::get('/register',[RegisteredUserController::class,'create'])->name('register');
 Route::post('/register',[RegisteredUserController::class,'store'])->middleware('throttle:6,1')->name('register.store');
 Route::view('/login','auth.login')->name('login');
 Route::post('/login',[AuthenticatedSessionController::class,'store'])->middleware('throttle:6,1')->name('login.store');
});
