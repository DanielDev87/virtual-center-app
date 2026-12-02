<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Limitar las rutas API con el limitador "api" (definido en AppServiceProvider).
        $middleware->throttleApi();

        // Redirecciones de los middlewares "auth" y "guest".
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo('/dashboard');

        $middleware->alias([
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Manejar subidas demasiado grandes (413) de forma amigable.
        $exceptions->render(function (Throwable $e, Request $request) {
            if (! ($e instanceof PostTooLargeException || ($e instanceof HttpExceptionInterface && $e->getStatusCode() === 413))) {
                return null;
            }

            // Obtener un valor legible del límite configurado en php.ini
            $maxSize = ini_get('upload_max_filesize') ?: 'desconocido';
            $message = "El archivo es demasiado grande. Tamaño máximo permitido: {$maxSize}.";

            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'file_too_large',
                    'message' => $message,
                ], 413);
            }

            return redirect()->back()->withInput()->with('error', $message);
        });
    })->create();
