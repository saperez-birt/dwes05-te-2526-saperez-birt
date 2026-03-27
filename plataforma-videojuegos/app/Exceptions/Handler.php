<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });


    }

    /* Mejorado por la IA para permitir gestionar a laravel todos los codigos menos los especificados llamando al padre de render para ello */
    public function render($request, Throwable $e): JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        if ($request->is('api/*')) {

            if ($e instanceof ModelNotFoundException) {
                return response()->json([
                    'error' => 'Recurso no encontrado'
                ], 404);
            }

            if ($e instanceof ValidationException) {
                return response()->json([
                    'error'   => 'Error de validación',
                    'details' => $e->errors()
                ], 422);
            }

            $response = parent::render($request, $e);

            if ($response->getStatusCode() === 500) {
                return response()->json([
                    'error'   => 'Error interno del servidor',
                    'message' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }

            return $response;
        }

        return parent::render($request, $e);
    }
}
