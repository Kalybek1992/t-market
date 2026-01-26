<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\RegistrationUser;
use App\Http\Controllers\Authorization;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\ProductsOrderController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ProductsShopController;

// TODO Products
Route::get('/', [ProductsController::class, 'products']);

Route::post('/products/scroll', [ProductsController::class, 'products']);

Route::get('/product/productOrderPage', [ProductsController::class, 'productOrderPage']);

Route::post('/products/scrollProductsType', [ProductsController::class, 'scrollProductsType']);

Route::post('/products/productsSearch', [ProductsController::class, 'productsSearch']);

Route::post('/products/productsSearchScroll', [ProductsController::class, 'productsSearchScroll']);

Route::get('/products/searchPage', [ProductsController::class, 'searchResult']);

Route::post('/products/scrollSearch', [ProductsController::class, 'scrollSearch']);

Route::get('/products/categories', [ProductsController::class, 'categories']);

Route::get('/products/catalog', [ProductsController::class, 'catalog']);

Route::post('/products/scrollCatalog', [ProductsController::class, 'scrollCatalog']);

// TODO About
Route::get('/about', [AboutController::class, 'about']);

Route::post('/webhook', [AboutController::class, 'webhook']);

// TODO RegistrationUser
Route::get('/registration/getDistricts', [RegistrationUser::class, 'getDistricts']);

Route::get('/registration', [RegistrationUser::class, 'registration']);

Route::post('/registration/registerUser', [RegistrationUser::class, 'registerUser']);

// TODO Authorization
Route::get('/user/authorization', [Authorization::class, 'authorization']);

Route::post('/user/checkAuth', [Authorization::class, 'checkAuth']);

Route::post('/user/login', [Authorization::class, 'login']);

// TODO Basket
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

// TODO productsOrder
Route::get('/product/productsOrderBuy', [ProductsOrderController::class, 'productsOrder'])
    ->middleware('productOrderMiddleware');

Route::post('/product/confirmOrder', [ProductsOrderController::class, 'confirmOrder'])
    ->middleware('productOrderMiddleware');

Route::post('/products/confirmOrderBasket', [ProductsOrderController::class, 'confirmOrderBasket'])
    ->middleware('basketOrderMiddleware');

// TODO userProfile
Route::get('/user/userProfile', [UserProfileController::class, 'userProfile'])
    ->middleware('userProfile');

Route::post('/user/updateUserData', [UserProfileController::class, 'updateUserData'])
    ->middleware('updateUserData');

Route::post('/user/updateUserRegions', [UserProfileController::class, 'updateUserRegions'])
    ->middleware('updateUserRegions');

// TODO userProfile
Route::get('/support', [SupportController::class, 'support']);

Route::post('/support/supportMessage', [SupportController::class, 'supportMessage'])
    ->middleware('supportMessage');

Route::post('/support/supportMessage', [SupportController::class, 'supportMessage'])
    ->middleware('supportMessage');
// TODO shop
Route::get('shop/addProductPage', [ProductsShopController::class, 'addProductPage'])
    ->middleware('addProductPage');

Route::post('shop/addProduct', [ProductsShopController::class, 'addProduct'])
    ->middleware('addProduct');
