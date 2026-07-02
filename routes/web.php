<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\DigitalBusinessCardController;
use App\Http\Controllers\DigitalBusinessCardEditorController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\user\AuthController;
use App\Http\Controllers\user\AccountController;
use App\Http\Controllers\user\AddressController;
use App\Http\Controllers\user\WalletController;
use App\Http\Controllers\WebOrderController;
use App\Http\Middleware\checkAccess;
use App\Http\Controllers\user\OrderController as OrderControllerUser;
use App\Models\DigitalBusinessCard;
use Illuminate\Support\Facades\Route;

// Route::get('/', [MainController::class, 'index'])->name('index');
// Route::get('/about', [MainController::class, 'about'])->name('about');
// Route::get('/contact', [MainController::class, 'contact'])->name('contact');
Route::get('/term', [MainController::class, 'term'])->name('term');
Route::get('/privacy', [MainController::class, 'privacy'])->name('privacy');
Route::get('/certificate', [MainController::class, 'certificate'])->name('certificate');
Route::get('/', [MainController::class, 'index'])->name('index');
Route::get('/about-us', [MainController::class, 'about'])->name('about');
Route::get('/blogs', [MainController::class, 'blogs'])->name('blogs');
Route::get('/services', [MainController::class, 'services'])->name('services');
Route::get('/faqs', [MainController::class, 'faqs'])->name('faqs');
Route::get('/contact', [MainController::class, 'contact'])->name('contact');
Route::get('/portfolios', [MainController::class, 'portfolios'])->name('portfolios');
Route::post('/submit-contact-us', [MainController::class, 'submit_contact_us'])->name('submit-contact-us');

Route::get('/single-post', function (Illuminate\Http\Request $request) {
    $id = $request->query('id');

    if (!$id) {
        abort(404);
    }

    $blog = \App\Models\Blog::find($id);

    if (!$blog) {
        abort(404);
    }

    // اگر اسلاگ دارد → ریدایرکت به لینک جدید با اسلاگ
    if ($blog->slug) {
        return redirect()->to("/blog-detail/{$blog->id}/{$blog->slug}", 301);
    }

    // اگر اسلاگ ندارد → ریدایرکت به لینک جدید بدون اسلاگ
    return redirect()->to("/blog-detail/{$blog->id}", 301);
});


// روت جدید با اسلاگ
Route::get('/blog-detail/{id}/{slug}', [MainController::class, 'blog_detail_with_slug'])
    ->where('slug', '.*')
    ->name('blog-detail.slug');
// روت قدیمی بدون اسلاگ
Route::get('/blog-detail/{id}', [MainController::class, 'blog_detail'])
    ->name('blog-detail');
Route::get('/portfolio-detail/{id}', [MainController::class, 'portfolio_detail'])->name('portfolio-detail');
Route::post('/submit-review', [MainController::class, 'submit_review'])->name('user.submit-review');
Route::get('/web-development', [MainController::class, 'web_development'])->name('web-development');
Route::get('/app-developmentt', [MainController::class, 'app_development'])->name('app-development');
Route::get('/seo', [MainController::class, 'seo'])->name('seo');
Route::get('/graphic', [MainController::class, 'graphic'])->name('graphic');
Route::get('/digital-marketing', [MainController::class, 'marketing'])->name('digital-marketing');
Route::get('/template/{type}', [MainController::class, 'template'])->name('template');

Route::get('/feed/rss', [\App\Http\Controllers\FeedController::class, 'rss']);
Route::get('/feed/json', [\App\Http\Controllers\FeedController::class, 'json']);

Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index']);
Route::get('/sitemap-pages.xml', [\App\Http\Controllers\SitemapController::class, 'pages']);
Route::get('/sitemap-blogs.xml', [\App\Http\Controllers\SitemapController::class, 'blogs']);

Route::get('/shop', [ShopController::class, 'shop'])->name('shop');
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/shop/{id}', [ShopController::class, 'shop'])->name('shop.category');
Route::get('/product/{id}', [ShopController::class, 'product_detail'])->name('product.detail');
Route::post('/get-variant', [ShopController::class, 'get_variant'])->name('get_variant');

Route::group(['middleware' => 'guest'], function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/auth', [AuthController::class, 'auth'])->name('user.auth');
    Route::get('/verification', [AuthController::class, 'verification'])->name('user.verification');
    Route::post('/verify', [AuthController::class, 'verify'])->name('user.verify');
});



Route::group(['prefix' => 'dashboard/excel'], function (): void {
    Route::get('/product', [ExcelController::class, 'excel_product'])->name('excel.product');
    Route::get('/export', [ExcelController::class, 'excel_export'])->name('excel.export');
    Route::post('/import', [ExcelController::class, 'excel_import'])->name('excel.import');

    Route::get('/convert', [ExcelController::class, 'excelConvertor'])->name('excel.convert');
    Route::post('/get', [ExcelController::class, 'excelConvertor_get'])->name('excel.get');
    // Route::post('/out', [ExcelController::class, 'excelConvertor_export'])->name('excel.out');
});


//// Cart
Route::group(['prefix' => 'cart'], function (): void {
    Route::get('/', [CartController::class, 'cart_show'])->name('cart.show');
    Route::post('/update', [CartController::class, 'cart_update'])->name('cart.update');
    Route::get('/cart-delete', [CartController::class, 'cart_delete'])->name('cart.delete');
    Route::post('/cartUpdate', [CartController::class, 'cartUpdate'])->name('cartUpdate');

    Route::group(['middleware' => ['auth', 'checkAccess' => CheckAccess::class]], function () {
        Route::get('/address', [CartController::class, 'address_show'])->name('address.show');
        Route::post('/send', [CartController::class, 'send_show'])->name('send.show');
        Route::post('/checkout', [CartController::class, 'checkout_show'])->name('checkout.show');
        Route::post('/order-payment-gateway', [OrderController::class, 'order_payment_gateway'])->name('order.payment.gateway');
        Route::post('/order-payment-wallet', [OrderController::class, 'order_payment_wallet'])->name('order.payment.wallet');
        Route::get('/callback-order', [OrderController::class, 'callback_order']);


        Route::get('/web-order-checkout/{id}', [WebOrderController::class, 'web_order_checkout'])->name('web.web_order_checkout');
        Route::post('/order/pay', [WebOrderController::class, 'pay'])->name('web.order-payment');
        Route::get('/order/callback', [WebOrderController::class, 'callback'])->name('web.order-payment-callback');
    });

});

Route::get('/digital-business-card/{id}', [DigitalBusinessCardController::class, 'digital_business_card_detail'])->name('digital_business_card_detail');


Route::group(['middleware' => ['auth', 'checkAccess' => CheckAccess::class], 'prefix' => 'profile'], function () {
    Route::get('/', [AccountController::class, 'user_profile'])->name('user.dashboard');
    Route::get('/logout', [AuthController::class, 'logout'])->name('user.logout');

    Route::get('/profile', [AccountController::class, 'user_profile'])->name('user.user-profile');
    Route::post('/profile-update', [AccountController::class, 'user_profile_update'])->name('user.user-profile-update');
    Route::get('/comments', [AccountController::class, 'user_comments'])->name('user.user-comments');
    Route::get('/wishlist', [AccountController::class, 'user_wishlist'])->name('user.user-wishlist');
    Route::get('/delete-wishlist/{id}', [AccountController::class, 'delete_wishlist'])->name('user.delete-wishlist');
    Route::get('/add-to-wishlist/{id}', [AccountController::class, 'add_to_wishlist'])->name('user.add-to-wishlist');

    Route::get('/orders', [OrderControllerUser::class, 'user_orders'])->name('user.user-orders');
    Route::get('/order-detail/{id}', [OrderControllerUser::class, 'order_detail'])->name('user.order-detail');

    Route::get('/wallet', [WalletController::class, 'user_wallet'])->name('user.user-wallet');
    Route::post('/wallet-charge-request', [WalletController::class, 'wallet_charge_request'])->name('user.wallet-charge-request');
    Route::get('/wallet-charge-callback', [WalletController::class, 'wallet_charge_callback'])->name('user.wallet-charge-callback');
    Route::get('/withdraw', [WalletController::class, 'user_withdraw'])->name('user.user-withdraw');
    Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('user.withdraw');

    Route::get('/address-edit/{id}', [AddressController::class, 'user_address_edit'])->name('user.user-address-edit');
    Route::post('/address-update', [AddressController::class, 'user_address_update'])->name('user.user-address-update');
    Route::get('/addresses', [AddressController::class, 'user_addresses'])->name('user.user-addresses');
    Route::get('/address-delete/{id}', [AddressController::class, 'delete_address'])->name('user.delete-address');
    Route::post('/address-create', [AddressController::class, 'user_address_create'])->name('user.user-address-create');

    Route::get('cards/list', [DigitalBusinessCardEditorController::class, 'cards_list'])
        ->name('cards.list');
    Route::get('cards/create', [DigitalBusinessCardEditorController::class, 'create'])
        ->name('cards.create');

    Route::post('cards/', [DigitalBusinessCardEditorController::class, 'store'])
        ->name('cards.store');

    Route::get('cards/{card}/editor', function (DigitalBusinessCard $card) { 
        return view('cards.editor', [
            'card' => $card,
            'editorDataUrl' => route('cards.editor-data', $card),
            'saveEditorUrl' => route('cards.save-editor', $card),
            'uploadMediaUrl' => route('cards.upload-media', $card),
            'createCardUrl' => route('cards.create'),
            'listCardUrl' => route('cards.list'),
        ]);
    }) 
        ->name('cards.editor');

    Route::get('/{card}/editor-data', [DigitalBusinessCardEditorController::class, 'editorData'])
        
        ->name('cards.editor-data');

    Route::post('/{card}/save-editor', [DigitalBusinessCardEditorController::class, 'saveEditor'])
        
        ->name('cards.save-editor');

    Route::post('/{card}/upload-media', [DigitalBusinessCardEditorController::class, 'uploadMedia'])
        
        ->name('cards.upload-media');
});
