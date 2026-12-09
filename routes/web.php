<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCouponController;
use App\Http\Controllers\AdminCustomerController;
use App\Http\Controllers\AdminReviewController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\EbookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchandiseController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\NovelController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// 1. Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Novels
Route::get('/novels', [NovelController::class, 'index'])->name('novels.index');
Route::get('/novels/{slug}', [NovelController::class, 'show'])->name('novels.show');

// 3. E-Books & Web Reader
Route::get('/ebooks', [EbookController::class, 'index'])->name('ebooks.index');
Route::get('/ebooks/{slug}', [EbookController::class, 'show'])->name('ebooks.show');
Route::get('/ebooks/download/{id}', [EbookController::class, 'downloadDemo'])->name('ebooks.download');
Route::get('/reader/{slug}', [EbookController::class, 'reader'])->name('reader.show');

// 4. Merchandise
Route::get('/merchandise', [MerchandiseController::class, 'index'])->name('merchandise.index');
Route::get('/merchandise/{slug}', [MerchandiseController::class, 'show'])->name('merchandise.show');

// 4b. Bundles (Paket Hemat Multi-Produk)
Route::get('/bundles', [BundleController::class, 'index'])->name('bundles.index');
Route::get('/bundles/{slug}', [BundleController::class, 'show'])->name('bundles.show');

// 5. About the Author, Reading Guide, Policies, FAQ & Global Search
Route::get('/about-author', [AuthorController::class, 'index'])->name('author.index');

Route::get('/mulai-membaca', function () {
    $seriesBooks = \App\Models\Product::published()
        ->whereNull('parent_id')
        ->where('category', 'novel')
        ->where('subcategory', 'notonegoro')
        ->orderBy('order_index')
        ->get();

    $standaloneBooks = \App\Models\Product::published()
        ->whereNull('parent_id')
        ->where('category', 'novel')
        ->where('subcategory', 'standalone')
        ->orderBy('order_index')
        ->get();

    return view('guide.reading_order', compact('seriesBooks', 'standaloneBooks'));
})->name('guide.reading_order');

Route::get('/cari', function (\Illuminate\Http\Request $request) {
    $q = trim((string) $request->input('q', ''));
    $products = collect();

    if ($q !== '') {
        $products = \App\Models\Product::published()
            ->whereNull('parent_id')
            ->where('price', '>', 0)
            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('series_name', 'like', "%{$q}%")
                      ->orWhere('synopsis', 'like', "%{$q}%")
                      ->orWhere('genre', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%");
            })
            ->orderBy('category')
            ->orderBy('order_index')
            ->get();
    }

    return view('search.index', compact('q', 'products'));
})->name('search.global');

Route::view('/syarat-ketentuan', 'policies.terms')->name('policy.terms');
Route::view('/kebijakan-privasi', 'policies.privacy')->name('policy.privacy');
Route::view('/pengiriman-pengembalian', 'policies.shipping')->name('policy.shipping');
Route::view('/hak-cipta', 'policies.copyright')->name('policy.copyright');
Route::view('/faq', 'policies.faq')->name('faq');

// 5b. SEO Sitemap XML
Route::get('/sitemap.xml', function () {
    $products = \App\Models\Product::published()->whereNull('parent_id')->orderBy('updated_at', 'desc')->get();
    $urls = [
        ['loc' => route('home'), 'lastmod' => now()->toAtomString(), 'priority' => '1.0'],
        ['loc' => route('novels.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
        ['loc' => route('ebooks.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.9'],
        ['loc' => route('merchandise.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
        ['loc' => route('bundles.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
        ['loc' => route('guide.reading_order'), 'lastmod' => now()->toAtomString(), 'priority' => '0.8'],
        ['loc' => route('author.index'), 'lastmod' => now()->toAtomString(), 'priority' => '0.7'],
        ['loc' => route('faq'), 'lastmod' => now()->toAtomString(), 'priority' => '0.6'],
        ['loc' => route('policy.terms'), 'lastmod' => now()->toAtomString(), 'priority' => '0.5'],
        ['loc' => route('policy.privacy'), 'lastmod' => now()->toAtomString(), 'priority' => '0.5'],
        ['loc' => route('policy.shipping'), 'lastmod' => now()->toAtomString(), 'priority' => '0.5'],
        ['loc' => route('policy.copyright'), 'lastmod' => now()->toAtomString(), 'priority' => '0.5'],
    ];

    foreach ($products as $prod) {
        $loc = match ($prod->category) {
            'novel' => route('novels.show', $prod->slug),
            'merchandise' => route('merchandise.show', $prod->slug),
            'bundle' => route('bundles.show', $prod->slug),
            default => null,
        };
        if ($loc) {
            $urls[] = [
                'loc' => $loc,
                'lastmod' => optional($prod->updated_at)->toAtomString() ?? now()->toAtomString(),
                'priority' => '0.8',
            ];
        }
        if ($prod->category === 'novel' && $prod->subcategory === 'notonegoro') {
            $urls[] = [
                'loc' => route('ebooks.show', $prod->slug),
                'lastmod' => optional($prod->updated_at)->toAtomString() ?? now()->toAtomString(),
                'priority' => '0.8',
            ];
        }
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= "  <url>\n";
        $xml .= '    <loc>' . e($u['loc']) . "</loc>\n";
        $xml .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
        $xml .= '    <priority>' . e($u['priority']) . "</priority>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'application/xml');
})->name('sitemap');

// 6. Shopping Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// 7. Checkout & Orders
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/payment/{order_number}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/checkout/return/{order_number}', [CheckoutController::class, 'handleReturn'])->name('checkout.return');
Route::post('/checkout/payment/{order_number}/cancel', [CheckoutController::class, 'cancelOrder'])->name('checkout.order.cancel');
Route::post('/checkout/finish/{order_number}', [CheckoutController::class, 'finishPayment'])->name('checkout.finish');
Route::get('/order/success/{order_number}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/order/{order_number}/resi', [CheckoutController::class, 'resi'])->name('order.resi');
Route::match(['get', 'post'], '/duitku/callback', [CheckoutController::class, 'handleNotification'])->name('duitku.callback');
Route::match(['get', 'post'], '/api/duitku/callback', [CheckoutController::class, 'handleNotification'])->name('duitku.callback.api');
Route::get('/shipping/destinations', [CheckoutController::class, 'searchDestinations'])->name('shipping.destinations');
Route::post('/shipping/calculate', [CheckoutController::class, 'calculateShipping'])->name('shipping.calculate');

// Coupons & Promos (Customer Side)
Route::post('/coupons/apply', [CouponController::class, 'apply'])->name('coupons.apply');
Route::post('/coupons/remove', [CouponController::class, 'remove'])->name('coupons.remove');
Route::get('/coupons/available', [CouponController::class, 'available'])->name('coupons.available');

// Product Reviews (Verified Buyers Only)
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::delete('/reviews/{id}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
Route::post('/reviews/{id}/helpful', [ReviewController::class, 'voteHelpful'])->name('reviews.helpful');

// 8. Newsletter
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// 9. Customer Authentication
Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->name('login.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->name('password.update');

// Customer Account Protected
Route::middleware('auth')->group(function () {
    Route::get('/account/profile', [CustomerAuthController::class, 'profile'])->name('account.profile');
    Route::post('/account/profile', [CustomerAuthController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/account/orders', [CustomerAuthController::class, 'orders'])->name('account.orders');
    Route::post('/account/orders/{order_number}/cancel', [CustomerAuthController::class, 'cancelOrder'])->name('account.orders.cancel');
});

// 10. Live Chat (Customer Side)
Route::get('/chat/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
Route::get('/chat/unread-count', [ChatController::class, 'getUnreadCount'])->name('chat.unread_count');

// 11. Admin Authentication
Route::get('/admin/login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('admin.logout');

// 12. Admin Protected Backend (Strict Auth Guard)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
    Route::get('/orders/{order_number}/resi', [AdminController::class, 'printResi'])->name('orders.resi');
    Route::post('/orders/{order_number}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/novels', [AdminController::class, 'novels'])->name('novels.index');
    Route::get('/merchandise', [AdminController::class, 'merchandise'])->name('merchandise.index');
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');
    Route::post('/products/{id}/stock', [AdminController::class, 'updateStock'])->name('products.stock');
    Route::post('/products/{id}/toggle-publish', [AdminController::class, 'togglePublish'])->name('products.toggle_publish');

    // Paket Bundle Control & Monitoring
    Route::get('/bundles', [AdminController::class, 'bundles'])->name('bundles.index');
    Route::post('/bundles/{id}/quick-update', [AdminController::class, 'quickUpdateBundle'])->name('bundles.quick_update');
    Route::post('/bundles/{id}/items', [AdminController::class, 'updateBundleItemsQuick'])->name('bundles.update_items');

    // Video Teaser Management
    Route::get('/videos', [AdminController::class, 'videos'])->name('videos');
    Route::get('/videos/create', [AdminController::class, 'createVideo'])->name('videos.create');
    Route::post('/videos', [AdminController::class, 'storeVideo'])->name('videos.store');
    Route::get('/videos/{id}/edit', [AdminController::class, 'editVideo'])->name('videos.edit');
    Route::put('/videos/{id}', [AdminController::class, 'updateVideo'])->name('videos.update');
    Route::delete('/videos/{id}', [AdminController::class, 'destroyVideo'])->name('videos.destroy');
    Route::post('/videos/{id}/activate', [AdminController::class, 'activateVideo'])->name('videos.activate');

    // E-Book Parts Management
    Route::get('/ebook-parts', [AdminController::class, 'ebookPartsHub'])->name('ebook_parts.hub');
    Route::post('/manuscript/upload-image', [AdminController::class, 'uploadManuscriptImage'])->name('manuscript.upload_image');
    Route::get('/products/{id}/parts', [AdminController::class, 'parts'])->name('products.parts');
    Route::post('/products/{id}/ebook-cover', [AdminController::class, 'updateEbookCover'])->name('products.ebook_cover');
    Route::post('/products/{id}/parts', [AdminController::class, 'storePart'])->name('products.parts.store');
    Route::delete('/products/parts/{part_id}', [AdminController::class, 'destroyPart'])->name('products.parts.destroy');

    // 13. Customer Management (Admin)
    Route::get('/customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}/edit', [AdminCustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{id}', [AdminCustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{id}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');

    // 14. Live Chat (Admin Side)
    Route::get('/chat', [ChatController::class, 'adminIndex'])->name('chat.index');
    Route::get('/chat/conversations', [ChatController::class, 'adminGetConversations'])->name('chat.conversations');
    Route::get('/chat/messages/{userId}', [ChatController::class, 'adminGetMessages'])->name('chat.messages');
    Route::post('/chat/send', [ChatController::class, 'adminSendMessage'])->name('chat.send');

    // 15. Coupon Management (Admin)
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{id}', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::post('/coupons/{id}/toggle', [AdminCouponController::class, 'toggle'])->name('coupons.toggle');
    Route::delete('/coupons/{id}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');

    // 16. Reviews Management (Admin)
    Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews/{id}/reply', [AdminReviewController::class, 'reply'])->name('reviews.reply');
    Route::patch('/reviews/{id}/toggle', [AdminReviewController::class, 'toggleApproval'])->name('reviews.toggle');
    Route::delete('/reviews/{id}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');
});
