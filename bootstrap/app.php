<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\EnforceInactivityTimeout::class,
            \App\Http\Middleware\PreventJsonResponseCaching::class,
        ]);
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'password.changed' => \App\Http\Middleware\EnsurePasswordIsChanged::class,
            'admin.module' => \App\Http\Middleware\EnsureAdminModulePermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request): Response {
            $status = $response->getStatusCode();

            if ($status < 400 || $exception instanceof ValidationException) {
                return $response;
            }

            $message = match ($status) {
                401 => 'Please sign in to continue.',
                403 => 'You do not have permission to access this page.',
                404 => 'The page you requested could not be found.',
                419 => 'Your session expired. Please try again.',
                429 => 'Too many requests. Please wait and try again.',
                503 => 'This service is temporarily unavailable. Please try again later.',
                default => $status >= 500
                    ? 'Something went wrong. Please try again later.'
                    : 'The request could not be completed.',
            };

            if ($response instanceof JsonResponse || $request->expectsJson() || $request->is('api/*')) {
                $response->setContent(json_encode(['message' => $message], JSON_THROW_ON_ERROR));
                $response->headers->set('Content-Type', 'application/json');
            } else {
                $response->setContent(view('errors.safe', compact('status', 'message'))->render());
                $response->headers->set('Content-Type', 'text/html; charset=UTF-8');
            }

            $response->headers->remove('Content-Length');
            $response->headers->set('Cache-Control', 'private, no-store');

            return $response;
        });
    })->create();
