<?php

use App\Http\Middleware\addProductMiddleware;
use App\Http\Middleware\Api\AuthenticateApi;
use App\Http\Middleware\Api\EnsureApiShop;
use App\Http\Middleware\Api\ForceJsonResponse;
use App\Http\Middleware\Api\ResolveOwnedProduct;
use App\Http\Middleware\LocalizationMiddleware;
use App\Http\Middleware\CetAllCategories;
use App\Http\Middleware\CetCountUserBaskets;
use App\Http\Middleware\checkAuthMiddleware;
use App\Http\Middleware\EnsureSellerAccount;
use App\Http\Middleware\EnsureSupportOperator;
use App\Http\Middleware\basketOrderProductsMiddleware;
use App\Http\Middleware\productsOrderProductMiddleware;
use App\Http\Middleware\basketOrderProductsAdminMiddleware;
use App\Http\Middleware\supportMessageMiddleware;
use App\Http\Middleware\updateUserDataMiddleware;
use App\Http\Middleware\updateUserRegionsMiddleware;
use App\Http\Middleware\userIdMiddleware;
use App\Http\Middleware\basketIdMiddleware;
use App\Http\Middleware\userMiddleware;
use App\Http\Middleware\UserShopMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->api(prepend: [
            ForceJsonResponse::class,
        ]);

        $middleware->alias([
            'api.auth' => AuthenticateApi::class,
            'api.shop' => EnsureApiShop::class,
            'api.product' => ResolveOwnedProduct::class,
            'seller.account' => EnsureSellerAccount::class,
            'support.operator' => EnsureSupportOperator::class,
        ]);
        // Согласие на cookie ставится на клиенте (JS) и читается без шифрования
        $middleware->encryptCookies(except: [
            'tm_cookie_consent',
        ]);
        $middleware->validateCsrfTokens(except: [
            'telegram/webhook',
        ]);

        $middleware->appendToGroup('productOrderMiddleware', [
            userMiddleware::class,
            productsOrderProductMiddleware::class,
        ]);


        $middleware->appendToGroup('userBasketMiddleware', [
            basketOrderProductsMiddleware::class,
        ]);

        $middleware->appendToGroup('userBasketOrderAdminMiddleware', [
            basketOrderProductsAdminMiddleware::class,
            userIdMiddleware::class,
        ]);

        $middleware->appendToGroup('basketOrderMiddleware', [
            basketIdMiddleware::class,
            userMiddleware::class,
        ]);

        $middleware->appendToGroup('userProfile', [
            userMiddleware::class,
        ]);

        $middleware->appendToGroup('updateUserData', [
            userMiddleware::class,
            updateUserDataMiddleware::class,
        ]);

        $middleware->appendToGroup('updateUserRegions', [
            userMiddleware::class,
            updateUserRegionsMiddleware::class,
        ]);

        $middleware->appendToGroup('supportMessage', [
            supportMessageMiddleware::class,
        ]);

        $middleware->appendToGroup('addProduct', [
            userMiddleware::class,
            UserShopMiddleware::class,
            addProductMiddleware::class,
        ]);

        $middleware->group('web', [
            LocalizationMiddleware::class,
            CetAllCategories::class,
            checkAuthMiddleware::class,
            CetCountUserBaskets::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, $request) {
            $locale = $request->cookie('tm_locale');
            if (in_array($locale, \App\Project\Services\Translator::SUPPORTED, true)) {
                \App\Project\Services\Translator::setLocale($locale);
                view()->share('current_locale', $locale);
                view()->share('is_ky', $locale === 'ky');
            }

            $response = response()->view('errors.404', [], 404);
            $response->setContent(\App\Project\Services\Translator::translateHtml((string) $response->getContent()));
            return $response;
        });
    })->create();
