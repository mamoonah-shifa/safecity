<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Response;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedOnDomainException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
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
        $this->renderable(function (AuthenticationException $e, $request) {
            // for JSON request
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], Response::HTTP_UNAUTHORIZED);
            }
        });

        $this->renderable(function (AccessDeniedHttpException $e, $request) {
            // for JSON request
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], Response::HTTP_FORBIDDEN);
            }
        });

        $this->renderable(function (MethodNotAllowedHttpException $e, $request) {
            // for JSON request
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], Response::HTTP_METHOD_NOT_ALLOWED);
            }
        });

        $this->renderable(function (TenantCouldNotBeIdentifiedOnDomainException $e, $request) {
            if ($request->wantsJson()) {
                return response()->json(['errors' => ['general' => [$e->getMessage()]]], Response::HTTP_MISDIRECTED_REQUEST);
            }
        });

        $this->renderable(function (NotFoundHttpException $e, $request) {
            // for JSON request
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], Response::HTTP_NOT_FOUND);
            }
        });

        $this->renderable(function (Exception $e, $request) {
            // for JSON request
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage(), 'eType' => get_class($e)], Response::HTTP_INTERNAL_SERVER_ERROR);
            }
        });

        $this->reportable(function (Throwable $e) {
        });
    }
}
