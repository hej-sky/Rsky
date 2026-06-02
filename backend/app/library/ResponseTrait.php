<?php
declare (strict_types = 1);

namespace app\library;

/**
 * 统一响应 Trait
 * 
 * 提供标准化的 API 响应格式，所有控制器通过此 Trait 返回统一的 JSON 响应
 * 
 * 响应格式:
 * {
 *   "code": 200,
 *   "message": "success",
 *   "data": null
 * }
 */
trait ResponseTrait
{
    /**
     * 返回成功响应
     * 
     * @param mixed $data 响应数据
     * @param string $message 提示信息
     * @return \think\response\Json
     */
    protected function success($data = null, string $message = 'success')
    {
        return json(['code' => 200, 'message' => $message, 'data' => $data]);
    }

    /**
     * 返回错误响应
     * 
     * @param string $message 错误信息
     * @param int $code 业务错误码
     * @return \think\response\Json
     */
    protected function error(string $message = 'error', int $code = 400)
    {
        return json(['code' => $code, 'message' => $message, 'data' => null]);
    }
}
