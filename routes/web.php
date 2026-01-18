<?php

use App\Http\Controllers\Api\DeliveriesController;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dashboard\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\ProductsController;
use App\Http\Controllers\Dashboard\RolesController;
use App\Http\Controllers\Front\Auth\TwoFactorAuthenticationController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CurrencyConverterController;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\OrderController;
use App\Http\Controllers\Front\PaymentsController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\Front\ProductsController as FrontProductsController;
use App\Http\Controllers\SocialController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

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

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
], function () {

    Route::get('/', function () {
        return view('welcome');
    });


    Route::group([
        'prefix' => 'admin/dashboard',
        // 'as' => 'dashboard.',
        'middleware' => ['auth:admin'],
    ], function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('dashboard.profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('dashboard.profile.update');
        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('/products', ProductsController::class)->names([
            'index' => 'dashboard.products.index',
            'create' => 'dashboard.products.create',
            'store' => 'dashboard.products.store',
            'show' => 'dashboard.products.show',
            'edit' => 'dashboard.products.edit',
            'update' => 'dashboard.products.update',
            'destroy' => 'dashboard.products.destroy',  
        ]);

       //Route::resource('roles', RolesController::class);
        
    

        Route::get('/categories/trash', [CategoriesController::class, 'trash'])->name('dashboard.categories.trash');
        Route::put('categories/{category}/restore', [CategoriesController::class, 'restore'])->name('dashboard.categories.restore');
        Route::delete('categories/{category}/force-delete', [CategoriesController::class, 'forceDelete'])->name('dashboard.categories.force-delete');
        Route::get('/categories', [CategoriesController::class, 'index'])->name('dashboard.categories.index');
        Route::get('/categories/create', [CategoriesController::class, 'create'])->name('dashboard.categories.create');
        Route::post('/categories/create', [CategoriesController::class, 'store'])->name('dashboard.categories.store');
        Route::get('/categories/{id}/edit', [CategoriesController::class, 'edit'])->name('dashboard.category.edit');
        Route::put('/dashboard/categories/{id}', [CategoriesController::class, 'update'])->name('dashboard.categories.update');
        Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('dashboard.category.destroy');
        Route::get('/categories/{category}', [CategoriesController::class, 'show'])->name('dashboard.categories.show');
    });

    




    Route::get('/dash', function () {
        return view('dashboard');
    }); //->middleware(['auth', 'verified'])->name('dashboard');



    Route::get('auth/user/2fa', [TwoFactorAuthenticationController::class, 'index'])
        ->name('front.2fa');





    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/products', [FrontProductsController::class, 'index'])
        ->name('front.products.index');
    Route::get('/products/{product:slug}', [FrontProductsController::class, 'show'])
        ->name('front.products.show');

    Route::get('checkout', [CheckoutController::class, 'create'])->name('checkout');
    Route::post('checkout', [CheckoutController::class, 'store']);



    Route::post('currency', [CurrencyConverterController::class, 'store'])
        ->name('currency.store');


    Route::resource('cart', CartController::class);
    Route::resource('roles', RolesController::class);

});


Route::group([
    'prefix' => 'admin/dashboard',
    'middleware' => ['auth:admin'],
], function () {
    Route::resource('roles', RolesController::class);
});


Route::get('auth/{provider}/redirect', [SocialLoginController::class, 'redirect'])
->name('auth.socilaite.redirect');
Route::get('auth/{provider}/callback', [SocialLoginController::class, 'callback'])
->name('auth.socilaite.callback');

Route::get('auth/{provider}/user', [SocialController::class, 'index']);

Route::get('orders/{order}/pay', [PaymentsController::class, 'create'])
->name('orders.payments.create');

Route::post('orders/{order}/stripe/payment-intent', [PaymentsController::class, 'createStripePaymentIntent'])
->name('stripe.paymentIntent.create');

Route::get('orders/{order}/pay/stripe/callback', [PaymentsController::class, 'confirm'])
->name('stripe.return');

Route::any('stripe/webhook', [StripeWebhookController::class, 'handle']);

Route::get('/orders/{order}', [OrderController::class, 'show'])
->name('orders.show');


//require __DIR__.'/auth.php';

//require __DIR__ . '/dashboard.php';
