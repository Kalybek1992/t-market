<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Authorization;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProductsOrderController;
use App\Http\Controllers\ProductsShopController;
use App\Http\Controllers\RegistrationUser;
use App\Http\Controllers\ReviewCommentsController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SellerPanelController;
use App\Http\Controllers\SellerBannerController;
use App\Http\Controllers\SellerWorkspaceController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\SupportChatController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

// TODO Localization
Route::get('/language/{locale}', [LanguageController::class, 'switch'])->name('language.switch');

// TODO Home & products
Route::get('/', [ProductsController::class, 'products'])->name('home');
Route::post('/products/scroll', [ProductsController::class, 'products'])->name('products.scroll');
Route::post('/products/scrollShop', [ProductsController::class, 'scrollShop']);
Route::post('/products/scrollCatalogIndex', [ProductsController::class, 'scrollCatalogIndex']);
Route::post('/products/scrollCollection', [ProductsController::class, 'scrollCollection']);
Route::get('/catalog', [ProductsController::class, 'catalogIndex'])->name('catalog.index');
Route::get('/catalog/{categorySlug}/{subcategorySlug?}/{typeSlug?}', [ProductsController::class, 'catalogShow'])->name('catalog.show');
Route::get('/collections/{slug}', [ProductsController::class, 'showCollection'])->name('collection.show');
Route::get('/shops', [ProductsController::class, 'shopsIndex'])->name('shops.index');
Route::get('/shops/{id}', [ProductsController::class, 'shopShow'])->whereNumber('id')->name('shop.show');
Route::get('/products/catalog', [ProductsController::class, 'catalog'])->name('products.catalog.legacy');

Route::get('/products/searchSuggestions', [ProductsController::class, 'searchSuggestions']);
Route::post('/products/searchHistory/forget', [ProductsController::class, 'forgetSearchHistory']);
Route::get('/search', [ProductsController::class, 'searchResult'])->name('search');
Route::post('/products/productsSearch', [ProductsController::class, 'productsSearch']);
Route::post('/products/productsSearchScroll', [ProductsController::class, 'productsSearchScroll']);
Route::get('/products/searchPage', [ProductsController::class, 'legacySearchRedirect']);
Route::post('/products/scrollSearch', [ProductsController::class, 'scrollSearch']);
Route::get('/products/categories', [ProductsController::class, 'categories']);
Route::post('/products/scrollCatalog', [ProductsController::class, 'scrollCatalog']);

// TODO Product page (static routes before dynamic product route)
Route::get('/product/productsOrderBuy', [ProductsOrderController::class, 'legacyCheckoutRedirect'])
    ->name('checkout.product');
Route::get('/checkout/product', [ProductsOrderController::class, 'productsOrder'])
    ->middleware('productOrderMiddleware')
    ->name('checkout.product.pretty');
Route::post('/product/confirmOrder', [ProductsOrderController::class, 'confirmOrder'])
    ->middleware('productOrderMiddleware');
Route::post('/products/confirmOrderBasket', [ProductsOrderController::class, 'confirmOrderBasket'])
    ->middleware('basketOrderMiddleware');

Route::get('/product/productOrderPage', [ProductsController::class, 'productOrderPage']);
Route::post('/products/scrollProductsType', [ProductsController::class, 'scrollProductsType']);

// Отзывы покупателей (после поступления заказа в пункт выдачи)
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// Комментарии к отзывам товара
Route::get('/reviews/{productId}/{reviewId}/comments', [ReviewCommentsController::class, 'index'])
    ->whereNumber(['productId', 'reviewId'])
    ->name('reviews.comments.index');
Route::post('/reviews/{productId}/{reviewId}/comments', [ReviewCommentsController::class, 'store'])
    ->whereNumber(['productId', 'reviewId'])
    ->name('reviews.comments.store');
Route::post('/reviews/{productId}/{reviewId}/vote', [ReviewCommentsController::class, 'vote'])
    ->whereNumber(['productId', 'reviewId'])
    ->name('reviews.votes.store');
Route::get('/product/{id}/reviews-page', [ProductsController::class, 'productReviewsPage'])
    ->whereNumber('id')
    ->name('product.reviews.page.fallback');
Route::get('/product/{id}/{slug}/reviews', [ProductsController::class, 'productReviewsPage'])
    ->whereNumber('id')
    ->name('product.reviews.page');
Route::get('/product/{id}/reviews', [ProductsController::class, 'productReviews'])
    ->whereNumber('id')
    ->name('product.reviews');
Route::get('/product/{id}/{slug?}', [ProductsController::class, 'productShow'])
    ->whereNumber('id')
    ->name('product.show');

// TODO About / static pages
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::post('/webhook', [AboutController::class, 'webhook']);
Route::post('/telegram/webhook', [\App\Http\Controllers\TelegramWebhookController::class, 'handle'])
    ->name('telegram.webhook');
Route::view('/delivery', 'Pages.delivery')->name('delivery');
Route::view('/privacy', 'Pages.privacy')->name('privacy');
Route::view('/terms', 'Pages.terms')->name('terms');

// TODO RegistrationUser
Route::get('/registration/getDistricts', [RegistrationUser::class, 'getDistricts']);
Route::get('/register', [RegistrationUser::class, 'registration'])->name('register');
Route::redirect('/registration', '/register', 301);
Route::post('/registration/registerUser', [RegistrationUser::class, 'registerUser']);

// TODO Authorization
Route::get('/login', [Authorization::class, 'authorization'])->name('login');
Route::redirect('/user/authorization', '/login', 301);
Route::post('/user/checkAuth', [Authorization::class, 'checkAuth']);
Route::post('/user/login', [Authorization::class, 'login']);
Route::get('/logout', [Authorization::class, 'logout'])->name('logout');

Route::get('/forgot-password', [PasswordResetController::class, 'show'])->name('password.request');
Route::post('/password-reset/request', [PasswordResetController::class, 'requestCode'])->name('password.request.send');
Route::post('/password-reset/confirm', [PasswordResetController::class, 'resetPassword'])->name('password.reset');

// TODO Favorites
Route::get('/favorites', [FavoritesController::class, 'index'])->name('favorites.index');
Route::post('/favorites/scroll', [FavoritesController::class, 'scroll'])->name('favorites.scroll');
Route::post('/favorites/toggle', [FavoritesController::class, 'toggle'])->name('favorites.toggle');

// TODO Basket
Route::get('/cart', [BasketController::class, 'userBasket'])
    ->middleware('userBasketMiddleware')
    ->name('cart');
Route::redirect('/user/UserBasket', '/cart', 301);

Route::redirect('/users/UsersBasketOrders', '/orders', 301);

Route::post('/user/getCartCount', [BasketController::class, 'getCartCount']);
Route::post('/user/addCart', [BasketController::class, 'addCart']);
Route::post('/user/removeCart', [BasketController::class, 'remove']);
Route::post('/user/updateCountCart', [BasketController::class, 'updateCountCart']);
Route::post('/user/clearCart', [BasketController::class, 'clearCart']);

// TODO userProfile
// /profile — личный кабинет, по умолчанию открывается первая вкладка «Заказы».
Route::get('/profile', [UserProfileController::class, 'orders'])
    ->middleware('userProfile')
    ->name('profile');
Route::get('/profile/settings', [UserProfileController::class, 'userProfile'])
    ->middleware('userProfile')
    ->name('profile.settings');
Route::redirect('/user/userProfile', '/profile/settings', 301);
Route::get('/orders', [UserProfileController::class, 'orders'])
    ->middleware('userProfile')
    ->name('orders');
Route::post('/orders/cancel', [UserProfileController::class, 'cancelOrder'])->name('orders.cancel');
Route::post('/orders/repeat', [UserProfileController::class, 'repeatOrder'])->name('orders.repeat');

// TODO Notifications
Route::get('/notifications', [NotificationsController::class, 'index'])
    ->middleware('userProfile')
    ->name('notifications.index');
Route::get('/notifications/unread-count', [NotificationsController::class, 'unreadCount'])
    ->middleware('userProfile')
    ->name('notifications.unreadCount');
Route::post('/notifications/read', [NotificationsController::class, 'markRead'])
    ->middleware('userProfile')
    ->name('notifications.read');
Route::post('/notifications/read-all', [NotificationsController::class, 'markAllRead'])
    ->middleware('userProfile')
    ->name('notifications.readAll');
Route::post('/notifications/order-statuses/read', [NotificationsController::class, 'markOrderStatusesRead'])
    ->middleware('userProfile')
    ->name('notifications.orderStatuses.read');

Route::middleware('userProfile')->group(function () {
    Route::get('/push/status', [PushSubscriptionController::class, 'status'])->name('push.status');
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'subscribe'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [PushSubscriptionController::class, 'unsubscribe'])->name('push.unsubscribe');
});

Route::post('/user/updateUserData', [UserProfileController::class, 'updateUserData'])
    ->middleware('updateUserData');
Route::post('/user/updateUserRegions', [UserProfileController::class, 'updateUserRegions'])
    ->middleware('updateUserRegions');
Route::post('/user/updatePassword', [UserProfileController::class, 'updatePassword'])
    ->middleware('userProfile');

// TODO Support
Route::get('/support', [SupportController::class, 'support'])->name('support');
Route::post('/support/supportMessage', [SupportController::class, 'supportMessage'])
    ->middleware('supportMessage');
Route::middleware('userProfile')->group(function () {
    Route::get('/support/conversations', [SupportChatController::class, 'conversations'])->name('support.conversations.index');
    Route::post('/support/messages', [SupportChatController::class, 'storeMessage'])->name('support.messages.store');
    Route::get('/support/conversations/{conversation}/messages', [SupportChatController::class, 'messages'])
        ->whereNumber('conversation')->name('support.messages.index');
    Route::get('/support/attachments/{message}', [SupportChatController::class, 'attachment'])
        ->whereNumber('message')->name('support.attachments.show');
});

// TODO Shop
Route::post('shop/addProduct', [ProductsShopController::class, 'addProduct'])
    ->middleware('addProduct');

Route::prefix('seller/products')
    ->name('seller.products.')
    ->middleware(['userProfile', 'seller.account'])
    ->group(function () {
        Route::get('/', [SellerPanelController::class, 'index'])->name('index');
        Route::get('/create', [SellerPanelController::class, 'create'])->name('create');
        Route::post('/', [SellerPanelController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [SellerPanelController::class, 'edit'])->whereNumber('product')->name('edit');
        Route::put('/{product}', [SellerPanelController::class, 'update'])->whereNumber('product')->name('update');
        Route::patch('/{product}/status', [SellerPanelController::class, 'toggleStatus'])->whereNumber('product')->name('status');
        Route::delete('/{product}', [SellerPanelController::class, 'archive'])->whereNumber('product')->name('archive');
        Route::post('/{product}/restore', [SellerPanelController::class, 'restore'])->whereNumber('product')->name('restore');
    });

Route::prefix('seller/support')->name('seller.support')->middleware(['userProfile', 'support.operator'])->group(function () {
    Route::get('/', [SupportChatController::class, 'operatorIndex'])->name('');
    Route::get('/{conversation}', [SupportChatController::class, 'operatorIndex'])->whereNumber('conversation')->name('.show');
    Route::post('/{conversation}/messages', [SupportChatController::class, 'operatorReply'])->whereNumber('conversation')->name('.messages.store');
    Route::patch('/{conversation}/close', [SupportChatController::class, 'closeConversation'])->whereNumber('conversation')->name('.close');
});

Route::prefix('seller')
    ->name('seller.')
    ->middleware(['userProfile', 'seller.account'])
    ->group(function () {
        Route::get('/', [SellerWorkspaceController::class, 'dashboard'])->name('dashboard');
        Route::get('/orders', [SellerWorkspaceController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}/status', [SellerWorkspaceController::class, 'updateOrderStatus'])->whereNumber('order')->name('orders.status');
        Route::get('/analytics', [SellerWorkspaceController::class, 'analytics'])->name('analytics');
        Route::get('/promotions', [SellerWorkspaceController::class, 'promotions'])->name('promotions');
        Route::get('/banners', [SellerBannerController::class, 'index'])->name('banners.index');
        Route::get('/banners/create', [SellerBannerController::class, 'create'])->name('banners.create');
        Route::post('/banners', [SellerBannerController::class, 'store'])->name('banners.store');
        Route::get('/banners/{banner}/edit', [SellerBannerController::class, 'edit'])->whereNumber('banner')->name('banners.edit');
        Route::put('/banners/{banner}', [SellerBannerController::class, 'update'])->whereNumber('banner')->name('banners.update');
        Route::delete('/banners/{banner}', [SellerBannerController::class, 'destroy'])->whereNumber('banner')->name('banners.destroy');
        Route::get('/store', [SellerWorkspaceController::class, 'storeSettings'])->name('store.edit');
        Route::put('/store', [SellerWorkspaceController::class, 'updateStoreSettings'])->name('store.update');
        Route::get('/notifications', [SellerWorkspaceController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/read-all', [SellerWorkspaceController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
        Route::post('/notifications/{notification}/read', [SellerWorkspaceController::class, 'markNotificationRead'])->whereNumber('notification')->name('notifications.read');
    });

// TODO SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
