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

/**
 * 全局异常处理
 *
 * 修复 P1-8: 生产环境不再回显 trace，避免泄露文件绝对路径
 * 修复 P1-8: 日志记录时脱敏敏感参数（密码、token、captcha）
 */
class ExceptionHandle extends Handle
{
    protected $ignoreReport = [
        HttpException::class,
        HttpResponseException::class,
        ModelNotFoundException::class,
        DataNotFoundException::class,
        ValidateException::class,
    ];

    /**
     * 修复 P1-8: 脱敏敏感字段，日志不再记录明文密码/token/captcha
     */
    protected array $sensitiveFields = [
        'password', 'passwd', 'pwd',
        'token', 'access_token', 'refresh_token', 'jwt', 'authorization',
        'captcha', 'code', 'verify',
        'secret', 'appsecret', 'api_key',
    ];

    public function report(Throwable $exception): void
    {
        if (!$this->isIgnoreReport($exception)) {
            // 修复 P1-8: 脱敏 request param
            $params = $this->sanitizeParams(request()->param());

            $logData = [
                'message' => $exception->getMessage(),
                'code' => $exception->getCode(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
                'url' => request()->url(true),
                'method' => request()->method(),
                'params' => $params,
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

    /**
     * 修复 P1-8: 脱敏请求参数，敏感字段值替换为 ******
     */
    protected function sanitizeParams(array $params): array
    {
        $sanitized = [];
        foreach ($params as $key => $value) {
            $lowerKey = strtolower((string)$key);
            $isSensitive = false;
            foreach ($this->sensitiveFields as $field) {
                if (str_contains($lowerKey, $field)) {
                    $isSensitive = true;
                    break;
                }
            }
            if ($isSensitive) {
                $sanitized[$key] = '******';
            } elseif (is_array($value)) {
                $sanitized[$key] = $this->sanitizeParams($value);
            } else {
                $sanitized[$key] = $value;
            }
        }
        return $sanitized;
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

        // 修复 P1-8: 生产环境不再回显 trace/file/line，避免泄露绝对路径
        if (env('APP_DEBUG', false) && env('APP_ENV', 'production') !== 'production') {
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

        // 修复 P1-8: 生产环境只返回 code + message，不含 file/line/trace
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
