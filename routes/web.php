<?php

use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('user.index');
});

Route::get('/about', [WebController::class, 'about']);
Route::get('/coming_soon', [WebController::class, 'coming_soon']);
Route::get('/books', [WebController::class, 'books']);
Route::get('/blog', [WebController::class, 'blog']);
Route::get('/contact', [WebController::class, 'contact']);
Route::get('/blog_single', [WebController::class, 'blog_single']);


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',



])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::id()) {
            if (Auth::User()->user_role == "0") {
                return view('user.index');
            } else if (Auth::User()->user_role == "1") {
                return view('admin.index');
            } else {
            }
        } else {
            return redirect()->back();
        }
    })->name('dashboard');

    Route::get('/add_book', [AdminController::class, 'add_book']);

    Route::post('/upload_book', [AdminController::class, 'upload_book']);

    Route::get('/show_book', [AdminController::class, 'show_book']);

    Route::get('/delete_book/{id}', [AdminController::class, 'delete_book']);
    Route::get('/update_book/{id}', [AdminController::class, 'update_book']);
    Route::post('/edit_book_confirm/{id}', [AdminController::class, 'edit_book_confirm']);

    // category

    Route::get('/view_category', [AdminController::class, 'view_category']);
    Route::post('/add_category', [AdminController::class, 'add_category']);
    Route::get('/delete_category/{id}', [AdminController::class, 'delete_category']);



    Route::get('/all_users', [AdminController::class, 'all_users'])->name('all_users');

    Route::get('/delete_user/{id}', [AdminController::class, 'delete_user'])->name('delete_user');

    // book_details

    Route::get('/book_details/{id}', [WebController::class, 'book_details']);

    // order route

    Route::get('/place_order/{id}', [WebController::class, 'place_order'])->middleware('auth');


    Route::get('/view_orders', [AdminController::class, 'view_orders']);
    Route::get('/confirm_payment/{id}', [AdminController::class, 'confirm_payment']);

    // essays
    Route::get('/essay_competition', [WebController::class, 'essay_competition'])->middleware('auth');
    Route::post('/submit_essay', [WebController::class, 'submit_essay']);

    Route::get('/view_essays', [AdminController::class, 'view_essays']);

    Route::get('/search_books', [WebController::class, 'search_books']);

    Route::post('/add_marks/{id}', [AdminController::class, 'add_marks']);
    Route::get('/my_results', [WebController::class, 'view_my_result'])->middleware('auth');

    Route::get('/winners', [WebController::class, 'winners']);

    // Route::get('/dashboard', [WebController::class, 'dashboard'])->middleware('auth');



});
