<?php
/**
 * INSTRUCCIÓN: Abre tu archivo bootstrap/app.php
 * y agrega el alias 'role' dentro de withMiddleware().
 *
 * Reemplaza el contenido de withMiddleware() con esto:
 */

// bootstrap/app.php
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ── Registrar alias de middleware de roles ──
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
