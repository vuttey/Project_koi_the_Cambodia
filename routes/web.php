<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BranchController,
    CategoryController,
    CupSizeController,
    StaffController,
    PositionController,
    LoginController,
    MemberController,
    MembershipController,
    ProductController,
    ProductPriceController,
    ToppingController,
    AddonController,
    AddonDetailController,
    OrderController,
    OrderDetailController,
    PaymentController,
    PaymentDetailController,
    CartController,
    MenuController,
    HomeController
};

# Main Webpage
Route::get('/', [HomeController::class, 'index'])->name('home');

# API Routes
Route::apiResource('branches', BranchController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('cup-sizes', CupSizeController::class);
Route::apiResource('staff', StaffController::class);
Route::apiResource('positions', PositionController::class);
Route::apiResource('logins', LoginController::class);
Route::apiResource('members', MemberController::class);
Route::apiResource('memberships', MembershipController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('product-prices', ProductPriceController::class);
Route::apiResource('toppings', ToppingController::class);
Route::apiResource('addons', AddonController::class);
Route::apiResource('addon-details', AddonDetailController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('order-details', OrderDetailController::class);
Route::apiResource('payments', PaymentController::class);
Route::apiResource('payment-details', PaymentDetailController::class);


# Authentication

// Route::post('login/authenticate', [LoginController::class, 'authenticate']);


# Product / Menu Pages
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/product/{id}', [ProductController::class, 'showPage'])->name('product.detail');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// Cart actions
Route::post('/cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::patch('/cart/update/{cartKey}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');

// Checkout
Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
Route::get('/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout'); // optional alias

// Utility
Route::get('/clear-cart', function () { 
    session()->forget('cart'); 
    return 'Cart cleared';
});

# Payments
Route::post('/payment', [CartController::class, 'store'])->name('payment.store');
Route::get('/checkout/success/{id}', [PaymentController::class, 'success'])->name('checkout.success');

# Categories
Route::get('/category/{id?}', [CategoryController::class, 'index'])->name('category.index');

Route::get('/profile', function() {
    return view('user.profile'); // create this Blade if needed
})->name('user.profile');

Route::post('login/authenticate', [LoginController::class, 'authenticate']);
Route::get('/logout', function() {
    session()->flush();
    return redirect()->route('home');
})->name('logout');

// Route::get('/userinfo', function () {
//     return view('userinfo');
// })->name('userinfo');

Route::get('/userinfo', [App\Http\Controllers\UserInfoController::class, 'index'])->name('userinfo');

Route::get('/debug-session', function() {
    return session()->all();
});

use App\Http\Controllers\AdminController;

Route::get('/admin', [AdminController::class, 'index'])
     ->name('admin');



// Route::get('/admin', function() {
//     if (session('staff_name') !== 'Admin User') {
//         return redirect('/')->with('error', 'Unauthorized access');
//     }

//     return view('admin.dashboard');
// })->name('admin');
