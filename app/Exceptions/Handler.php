<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */

    protected $dontReport = [
        //
    ];
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];
    /**
     * Report or log an exception
     *
     * @param \Throwable $exception
     * @return void
     *
     * @throws \Exception
     */

    public function report(Throwable $exception)
    {
        parent::report($exception);
    }

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Report an exception into on HTTP response.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Throwable $exception
     * @return \Symfony\Component\HttpFoundation\Response
     * @return void
     *
     * @throws \Throwable
     */

    public function render($request, Throwable $e)
    {
        return response([
            'error' => $e->getMessage(),
        ], $e->getCode() ? $e->getCode() : 400);
    }
}
