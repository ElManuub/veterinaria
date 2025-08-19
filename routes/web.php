<?php

use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerController;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;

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

//Home
Route::get('/', [ProductController::class, 'mainShop']);

//description product
Route::get('/descripcion', [ProductController::class, 'description'])->name('description');

//page about vet ponce
Route::view('/nosotros', 'nosotros')->name('nosotros');

Route::get('/bought-categories/{id}', [OrderController::class, 'getBoughtCategories']);

//Cart store
Route::get('/', [ProductController::class, 'index'])->name('products.list');
Route::post('store/cart', [CartController::class, 'addToCart'])->name('cart.store');
Route::middleware('auth')->group(function () {
    Route::get('store/cart', [CartController::class, 'cartList'])->name('cart.list');
    Route::post('update-cart', [CartController::class, 'updateCart'])->name('cart.update');
    Route::post('remove', [CartController::class, 'removeCart'])->name('cart.remove');
    Route::post('clear', [CartController::class, 'clearAllCart'])->name('cart.clear');
});

//paypal
Route::middleware('auth')->group(function () {
    Route::post('paypal/pay', [PaymentController::class, 'payWithPaypal'])->name('paypal.pay');
    Route::get('paypal/status', [PaymentController::class, 'paypalStatus']);
    Route::view('/store/payments-result', 'store/payments-result');
    Route::view('/store/failed', '/store/failed');
});
//auth google
Route::get('/google-auth/redirect', function () {
    return Socialite::driver('google')->stateless()->redirect();
});

Route::get('/google-auth/callback', function () {
    $user_google = Socialite::driver('google')->stateless()->user();
    $user = Customer::updateOrCreate([
        'google_id' => $user_google->id,
    ], [
        'name' => $user_google->user['given_name'],
        'last_name' => $user_google->user['family_name'],
        'email' => $user_google->email,
        'status' => "Activo",
    ]);

    Auth::login($user); // Especificar el guard correcto

    return redirect('/nosotros');
});


Route::middleware(['auth', 'verified'])->group(function () {
    // Auth profile
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Lista de productos comprados
    Route::get('/lista_productos', [CustomerController::class, 'index'])->name('productos_comprados');
});



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
