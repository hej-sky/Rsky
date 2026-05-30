<?php
namespace app;

use think\db\exception\DataNotFoundException;
use think\db\exception\ModelNotFoundException;
use think\exception\Handle;
use think\exception\HttpException;
use think\exception\HttpResponseException;
use think\exception\ValidateException;
use think\Response;
use think\facade\Log;
use Throwable;

class ExceptionHandle extends Handle
{
    protected $ignoreReport = [
        HttpException::class,
        HttpResponseException::class,
        ModelNotFoundException::class,
        DataNotFoundException::class,
        ValidateException::class,
    ];

    public function report(Throwable $exception): void
    {
        if (!$this->isIgnoreReport($exception)) {
            $logData = [
                'message' => $exception->getMessage(),
                'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'url' => request()->url(true),
                'method' => request()->method(),
                'params' => request()->param(),
            ];

            if ($exception instanceof \think\exception\DbException) {
                Log::channel('error')->error('Database Error: ', $logData);
            } elseif ($exception instanceof \think\exception\PDOException) {
                Log::channel('error')->error('PDO Error: ', $logData);
            } else {
                Log::error($exception->getMessage(), $logData);
            }
        }

        parent::report($exception);
    }

    public function render($request, Throwable $e): Response
    {
        if ($e instanceof ValidateException) {
            return json([
                'code' => 422,
                'message' => $e->getMessage(),
                'data' => null
            ]);
        }

        if ($e instanceof HttpException) {
            return json([
                'code' => $e->getStatusCode(),
                'message' => $e->getMessage(),
                'data' => null
            ], $e->getStatusCode());
        }

        $isAjax = $request->isAjax() ||
                  $request->isPost() ||
                  strpos($request->header('Accept', ''), 'application/json') !== false ||
                  strpos($request->header('Content-Type', ''), 'application/json') !== false ||
                  strpos($request->header('X-Requested-With', ''), 'XMLHttpRequest') !== false;

        if (env('APP_DEBUG', false)) {
            if ($isAjax) {
                return json([
                    'code' => 500,
                    'message' => $e->getMessage(),
                    'data' => [
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => $e->getTraceAsString()
                    ]
                ], 500);
            }
            return parent::render($request, $e);
        }

        $errorMessage = '服务器内部错误，请稍后再试';

        if ($isAjax) {
            return json([
                'code' => 500,
                'message' => $errorMessage,
                'data' => null
            ], 500);
        }

        return response($errorMessage, 500);
    }
}
