<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/',[UserController::class,'home'])->name('index');

Route::get('/product_details/{id}',[UserController::class,'product_details'])->name('product_details');

Route::get('/viewallproducts',[UserController::class,'viewallproducts'])->name('viewallproducts');

Route::get('/add_to_cart/{id}',[UserController::class,'add_to_cart'])->middleware(['auth','verified'])->name('add_to_cart');


Route::get('/dashboard', [UserController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/myorders', [UserController::class,'myorders'])->middleware(['auth', 'verified'])->name('myorders');


Route::get('/cartproducts', [UserController::class,'cartproducts'])->middleware(['auth', 'verified'])->name('cartproducts');

Route::get('/removecartproduct/{id}', [UserController::class,'removecartproduct'])->middleware(['auth', 'verified'])->name('removecartproduct');

Route::post('/confirm_order', [UserController::class,'confirm_order'])->middleware(['auth', 'verified'])->name('confirm_order');








Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('admin')->group(function () {
    // Route::get('/test_admin', [AdminController::class, 'test_admin'])->name('admin.test');

    Route::get('/addcategory', [AdminController::class, 'addcategory'])->name('admin.addcategory');

    Route::post('/addcategory', [AdminController::class, 'postaddcategory'])->name('admin.postaddcategory');

    Route::get('/viewcategory', [AdminController::class, 'viewcategory'])->name('admin.viewcategory');

    Route::get('/categorydelete/{id}', [AdminController::class, 'categorydelete'])->name('admin.categorydelete');

    Route::get('/categoryupdate/{id}', [AdminController::class, 'categoryupdate'])->name('admin.categoryupdate');

    Route::post('/postupdatecategory/{id}', [AdminController::class, 'postupdatecategory'])->name('admin.postupdatecategory');

    Route::get('/addproduct', [AdminController::class, 'addproduct'])->name('admin.addproduct');

    Route::post('/postaddproduct', [AdminController::class, 'postaddproduct'])->name('admin.postaddproduct');

    Route::get('/viewproduct', [AdminController::class, 'viewproduct'])->name('admin.viewproduct');

    Route::get('/deleteproduct/{id}', [AdminController::class, 'deleteproduct'])->name('admin.deleteproduct');

    Route::get('/updateproduct/{id}', [AdminController::class, 'updateproduct'])->name('admin.updateproduct');

    Route::post('/postupdateproduct/{id}', [AdminController::class, 'postupdateproduct'])->name('admin.postupdateproduct');

    Route::any('/searchproduct', [AdminController::class, 'searchproduct'])->name('admin.searchproduct');

    Route::get('/vieworders', [AdminController::class, 'vieworders'])->name('admin.vieworders');

    Route::post('/change_status/{id}', [AdminController::class, 'change_status'])->name('admin.change_status');


});

require __DIR__.'/auth.php';




// Route::get('/test_admin', function () {
//     return view('admin.test_admin');
//     });
