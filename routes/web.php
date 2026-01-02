<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestproductController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/testproducts', [TestproductController::class, 'show']);
Route::redirect('/', '/products');
Route::resource('products', TestproductController::class);
// Route::put('/products/{id}', [TestproductController::class, 'update']);
