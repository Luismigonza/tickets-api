<?php

use App\Services\DiscordService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(\App\Http\Middleware\SentryContext::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        // Error 500 → Discord
        $exceptions->report(function (Throwable $e) {
            try {
                $discord = new DiscordService();
                $discord->sendErrorAlert(
                    endpoint:     request()->path(),
                    method:       request()->method(),
                    errorMessage: $e->getMessage(),
                    ip:           request()->ip()
                );
            } catch (\Exception $discordException) {
                //
            }
        });

        // Rate limit → Discord
        $exceptions->render(function (ThrottleRequestsException $e) {
            try {
                $discord = new DiscordService();
                $discord->sendRateLimitAlert(
                    endpoint:  request()->path(),
                    ip:        request()->ip(),
                    timestamp: now()->format('Y-m-d H:i:s')
                );
            } catch (\Exception $discordException) {
                //
            }

            return response()->json([
                'message'     => 'Demasiadas peticiones. Por favor espera antes de intentar de nuevo.',
                'retry_after' => $e->getHeaders()['Retry-After'] ?? null,
                'status'      => 429
            ], 429);
        });

    })->create();
