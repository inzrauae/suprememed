<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SetupController;
use App\Support\ProductOptions;
use Illuminate\Support\Facades\Route;

// Public site. The .html addresses match the original site so existing links and search results keep working.
Route::get('/', [PageController::class, 'home']);
Route::permanentRedirect('index.html', '/');
foreach (['products', 'industries', 'wholesale', 'about', 'contact', 'privacy'] as $page) {
    Route::get($page.'.html', [PageController::class, $page]);
    Route::permanentRedirect($page, '/'.$page.'.html');
}
Route::get('blog.html', [BlogController::class, 'index']);
Route::permanentRedirect('blog', '/blog.html');
Route::get('blog/{post:slug}', [BlogController::class, 'show']);
Route::get('sitemap.xml', [PageController::class, 'sitemap']);
Route::post('quote', [QuoteController::class, 'store'])->middleware('throttle:quotes')->name('quote.store');

Route::get('setup', [SetupController::class, 'show']);
Route::post('setup', [SetupController::class, 'store'])->middleware('throttle:10,1');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'show'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:login');
        Route::get('forgot-password', [Admin\AuthController::class, 'forgot'])->name('password.request');
        Route::post('forgot-password', [Admin\AuthController::class, 'sendReset'])->middleware('throttle:login');
        Route::get('reset-password/{token}', [Admin\AuthController::class, 'reset'])->name('password.reset');
        Route::post('reset-password', [Admin\AuthController::class, 'updateReset'])->middleware('throttle:login')->name('password.update');
    });

    Route::middleware(['auth', 'auth.session'])->name('admin.')->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('account', [Admin\AccountController::class, 'edit'])->name('account');
        Route::put('account', [Admin\AccountController::class, 'update']);

        Route::get('quotes/export', [Admin\QuoteController::class, 'export'])->name('quotes.export');
        Route::resource('quotes', Admin\QuoteController::class)->only(['index', 'show', 'update']);
        Route::post('quotes/{quote}/notes', [Admin\QuoteController::class, 'note'])->name('quotes.note');
        Route::get('product-options', fn () => ProductOptions::all())->name('product-options');
        Route::resource('invoices', Admin\InvoiceController::class)->except('destroy');
        Route::resource('quotes.quotations', Admin\QuotationController::class)->shallow()->except(['index', 'destroy']);

        Route::middleware('can:manage')->group(function () {
            Route::delete('quotes/{quote}', [Admin\QuoteController::class, 'destroy'])->name('quotes.destroy');
            Route::delete('invoices/{invoice}', [Admin\InvoiceController::class, 'destroy'])->name('invoices.destroy');
            Route::delete('quotations/{quotation}', [Admin\QuotationController::class, 'destroy'])->name('quotations.destroy');
            Route::resource('products', Admin\ProductController::class)->except('show');
            Route::resource('categories', Admin\CategoryController::class)->except('show');
            Route::resource('faqs', Admin\FaqController::class)->except('show');
            Route::resource('posts', Admin\PostController::class)->except('show');
            Route::resource('users', Admin\UserController::class)->except('show');
            Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings');
            Route::put('settings', [Admin\SettingController::class, 'update']);
            Route::post('settings/test-mail', [Admin\SettingController::class, 'testMail'])->middleware('throttle:5,1')->name('settings.mail');
        });
    });
});
