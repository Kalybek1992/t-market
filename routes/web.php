<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Authorization;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\ProductsOrderController;
use App\Http\Controllers\ProductsShopController;
use App\Http\Controllers\RegistrationUser;
use App\Http\Controllers\ReviewCommentsController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\SupportController;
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
Route::get('/products/searchPage', [ProductsController::class, 'searchResult']);
Route::post('/products/scrollSearch', [ProductsController::class, 'scrollSearch']);
Route::get('/products/categories', [ProductsController::class, 'categories']);
Route::post('/products/scrollCatalog', [ProductsController::class, 'scrollCatalog']);

// TODO Product page (static routes before dynamic product route)
Route::get('/product/productsOrderBuy', [ProductsOrderController::class, 'productsOrder'])
    ->middleware('productOrderMiddleware')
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
Route::get('/product/{id}/reviews', [ProductsController::class, 'productReviews'])
    ->whereNumber('id')
    ->name('product.reviews');
Route::get('/product/{id}/{slug?}', [ProductsController::class, 'productShow'])
    ->whereNumber('id')
    ->name('product.show');

// TODO About / static pages
Route::get('/about', [AboutController::class, 'about'])->name('about');
Route::post('/webhook', [AboutController::class, 'webhook']);
Route::view('/delivery', 'Pages.delivery')->name('delivery');
Route::view('/privacy', 'Pages.privacy')->name('privacy');
Route::view('/terms', 'Pages.terms')->name('terms');

// TODO RegistrationUser
Route::get('/registration/getDistricts', [RegistrationUser::class, 'getDistricts']);
Route::get('/register', [RegistrationUser::class, 'registration'])->name('register');
Route::get('/registration', [RegistrationUser::class, 'registration']);
Route::post('/registration/registerUser', [RegistrationUser::class, 'registerUser']);

// TODO Authorization
Route::get('/login', [Authorization::class, 'authorization'])->name('login');
Route::get('/user/authorization', [Authorization::class, 'authorization']);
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
Route::get('/user/UserBasket', [BasketController::class, 'userBasket'])
    ->middleware('userBasketMiddleware');

Route::get('/users/UsersBasketOrders', [BasketController::class, 'usersBasketOrders'])
    ->middleware('userBasketOrderAdminMiddleware');

Route::post('/users/usersBasketOrdersScroll', [BasketController::class, 'usersBasketOrdersScroll']);
Route::post('/user/getCartCount', [BasketController::class, 'getCartCount']);
Route::post('/user/userBasketScroll', [BasketController::class, 'userBasketScroll']);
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
Route::get('/user/userProfile', [UserProfileController::class, 'userProfile'])
    ->middleware('userProfile');
Route::get('/orders', [UserProfileController::class, 'orders'])
    ->middleware('userProfile')
    ->name('orders');
Route::post('/orders/cancel', [UserProfileController::class, 'cancelOrder'])->name('orders.cancel');
Route::post('/orders/repeat', [UserProfileController::class, 'repeatOrder'])->name('orders.repeat');

// TODO Notifications
Route::get('/notifications', [NotificationsController::class, 'index'])
    ->middleware('userProfile')
    ->name('notifications.index');
Route::post('/notifications/read', [NotificationsController::class, 'markRead'])
    ->middleware('userProfile')
    ->name('notifications.read');
Route::post('/notifications/read-all', [NotificationsController::class, 'markAllRead'])
    ->middleware('userProfile')
    ->name('notifications.readAll');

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

// TODO Shop
Route::post('shop/addProduct', [ProductsShopController::class, 'addProduct'])
    ->middleware('addProduct');

// TODO SEO
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
