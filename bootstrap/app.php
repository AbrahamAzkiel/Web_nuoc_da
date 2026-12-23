<?php

use App\Http\Responses\Errors\Render404Response;
use App\Http\Responses\Errors\Render500Response;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Giới hạn tần suất truy cập chung và đăng ký middleware chuyển ngôn ngữ.
        $middleware->web(append: [
            'throttle:global',
        ]);
        $middleware->trustProxies(at: '*');
        $middleware->alias([
            'localize'                => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRoutes::class,
            'localizationRedirect'    => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter::class,
            'localeSessionRedirect'   => \Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect::class,
            'localeCookieRedirect'    => \Mcamara\LaravelLocalization\Middleware\LocaleCookieRedirect::class,
            'localeViewPath'          => \Mcamara\LaravelLocalization\Middleware\LaravelLocalizationViewPath::class,

        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Báo lỗi lên Telegram và dùng các trang Blade riêng cho lỗi 404/500.
        $exceptions->dontReportDuplicates()
            ->report(function (Throwable $e) {
                $className = get_class($e);
                logger()
                    ->channel('telegram')
                    ->error("🚨🆘😟 ❗❗❗{$className} \n. {$e->getMessage()}\n. File: {$e->getFile()}\n. Line: {$e->getLine()}");
            });
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return (new Render404Response())->toResponse($request);
        });

        if (app()->environment() != 'local' && request()->isMethod('GET')) {
            $exceptions->render(function (\ErrorException|\RuntimeException $exception, $request) {
                return (new Render500Response())->toResponse($request);
            });
        }

    })->create();
