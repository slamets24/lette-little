<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AiChatController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartImportController;
use App\Http\Controllers\CartItemController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StorefrontPageController;
use App\Services\Seo\PageMeta;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop/category/{category:slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');
Route::get('/cart', [CartController::class, 'show'])->name('cart');
Route::post('/cart/items', [CartItemController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items/{cartItem}', [CartItemController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items/{cartItem}', [CartItemController::class, 'destroy'])->name('cart.items.destroy');
Route::delete('/cart', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/cart/import', [CartImportController::class, 'store'])->name('cart.import');
Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/payments/midtrans/webhook', MidtransWebhookController::class)->name('payments.midtrans.webhook');
Route::get('/orders', [OrderController::class, 'index'])->middleware(['auth', 'verified'])->name('orders.index');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/collection', [StorefrontPageController::class, 'collection'])->name('collection');
Route::get('/faq', [StorefrontPageController::class, 'faq'])->name('faq');
Route::post('/chat', [AiChatController::class, 'chat'])->middleware('throttle:30,1')->name('chat');

$storefrontPages = [
    ['/about', 'About', 'about', 'Tentang Kami', 'Kenali LETTE LITTLE (Made light. Made gentle.): baju anak usia 2–5 tahun yang dibuat agar nyaman dipakai di setiap momen kecil.'],
    ['/journal', 'Journal', 'journal', 'Jurnal', 'Catatan seputar memilih dan merawat baju anak dari Lette Little. Artikel akan segera hadir.'],
    ['/size-guide', 'SizeGuide', 'size-guide', 'Panduan Ukuran Baju Anak', 'Cara memilih ukuran baju anak Lette Little berdasarkan tinggi dan berat badan anak.'],
    ['/care-guide', 'CareGuide', 'care-guide', 'Panduan Perawatan Baju Anak', 'Cara mencuci, mengeringkan, dan menyimpan baju anak Lette Little agar tetap nyaman dipakai.'],
    ['/shipping-returns', 'ShippingReturns', 'shipping-returns', 'Pengiriman & Pengembalian', 'Informasi pengiriman dan cara pengembalian untuk pesanan Lette Little ke seluruh Indonesia.'],
    ['/privacy', 'Privacy', 'privacy', 'Kebijakan Privasi', 'Cara Lette Little mengumpulkan, menggunakan, dan melindungi data pribadi Anda.'],
    ['/terms', 'Terms', 'terms', 'Syarat & Ketentuan', 'Syarat dan ketentuan yang berlaku saat Anda berbelanja di Lette Little.'],
];

foreach ($storefrontPages as [$uri, $component, $name, $title, $description]) {
    Route::inertia($uri, $component, [
        'meta' => PageMeta::make(title: $title, description: $description),
    ])->name($name);
}

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('admin/orders', AdminOrderController::class)
        ->names('admin.orders')
        ->only(['index', 'show', 'update']);
    Route::resource('admin/products', AdminProductController::class)
        ->names('admin.products')
        ->except(['show', 'destroy']);
    Route::resource('admin/users', AdminUserController::class)
        ->middleware('superadmin')
        ->names('admin.users')
        ->only(['index', 'create', 'store']);
});

require __DIR__.'/settings.php';
