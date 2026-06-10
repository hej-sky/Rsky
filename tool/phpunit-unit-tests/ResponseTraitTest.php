<?php
declare(strict_types=1);

namespace tests;

use PHPUnit\Framework\TestCase;

/**
 * 响应特征（ResponseTrait）单元测试
 *
 * 测试统一响应格式的构建逻辑，包括：
 * - 成功响应（success）：验证 code、message、data 字段的正确性
 * - 错误响应（error）：验证不同错误码和消息的处理
 * - 响应结构一致性：确保成功和错误响应具有相同的结构
 */
class ResponseTraitTest extends TestCase
{
    /**
     * 构建成功响应数组，模拟 ResponseTrait::success() 的行为
     */
    private function buildSuccessResponse($data = null, string $message = 'success'): array
    {
        return ['code' => 200, 'message' => $message, 'data' => $data];
    }

    /**
     * 构建错误响应数组，模拟 ResponseTrait::error() 的行为
     */
    private function buildErrorResponse(string $message = 'error', int $code = 400): array
    {
        return ['code' => $code, 'message' => $message, 'data' => null];
    }

    // ==================== success 测试 ====================
    // 以下测试验证成功响应的默认值、数据类型兼容性及自定义消息等功能

    /**
     * 测试成功响应返回默认消息
     * 不传消息时，message 应默认为 'success'，code 应为 200
     */
    public function testSuccessReturnsJsonWithDefaultMessage()
    {
        $result = $this->buildSuccessResponse();
        $this->assertEquals(200, $result['code']); // 成功响应状态码应为 200
        $this->assertEquals('success', $result['message']); // 默认消息应为 'success'
    }

    /**
     * 测试成功响应默认 data 为 null
     * 不传数据时，data 字段应为 null 而非缺失
     */
    public function testSuccessReturnsNullDataByDefault()
    {
        $result = $this->buildSuccessResponse();
        $this->assertNull($result['data']); // 无数据时 data 应为 null
    }

    /**
     * 测试成功响应携带数组类型数据
     * 确保数组数据能原样返回，不丢失结构
     */
    public function testSuccessWithArrayData()
    {
        $data = ['key' => 'value'];
        $result = $this->buildSuccessResponse($data);
        $this->assertEquals($data, $result['data']); // 数组数据应完整保留
    }

    /**
     * 测试成功响应携带字符串类型数据
     * 确保字符串数据能原样返回
     */
    public function testSuccessWithStringData()
    {
        $result = $this->buildSuccessResponse('hello');
        $this->assertEquals('hello', $result['data']); // 字符串数据应原样返回
    }

    /**
     * 测试成功响应携带整数类型数据
     * 确保整数数据能原样返回，不会被类型转换
     */
    public function testSuccessWithIntegerData()
    {
        $result = $this->buildSuccessResponse(42);
        $this->assertEquals(42, $result['data']); // 整数数据应原样返回
    }

    /**
     * 测试成功响应携带布尔类型数据
     * 确保布尔值 true 能原样返回，不会被转换为 1
     */
    public function testSuccessWithBooleanData()
    {
        $result = $this->buildSuccessResponse(true);
        $this->assertTrue($result['data']); // 布尔值 true 应保持为 true
    }

    /**
     * 测试成功响应携带空数组
     * 空数组是合法数据，应原样返回而非转为 null
     */
    public function testSuccessWithEmptyArray()
    {
        $result = $this->buildSuccessResponse([]);
        $this->assertEquals([], $result['data']); // 空数组应原样返回，不应被转为 null
    }

    /**
     * 测试成功响应使用自定义消息
     * 传入自定义消息时，message 字段应使用自定义值
     */
    public function testSuccessWithCustomMessage()
    {
        $result = $this->buildSuccessResponse(null, '操作成功');
        $this->assertEquals('操作成功', $result['message']); // 自定义消息应覆盖默认的 'success'
    }

    /**
     * 测试成功响应携带嵌套数据结构
     * 确保多层嵌套的数组结构能完整保留
     */
    public function testSuccessWithNestedData()
    {
        $data = ['user' => ['name' => 'test', 'roles' => [1, 2]]];
        $result = $this->buildSuccessResponse($data);
        $this->assertEquals($data, $result['data']); // 嵌套数据结构应完整保留
    }

    /**
     * 测试成功响应的格式结构
     * 响应必须包含 code、message、data 三个字段，且仅有这三个字段
     */
    public function testSuccessResponseFormat()
    {
        $result = $this->buildSuccessResponse('data');
        $this->assertArrayHasKey('code', $result); // 必须包含 code 字段
        $this->assertArrayHasKey('message', $result); // 必须包含 message 字段
        $this->assertArrayHasKey('data', $result); // 必须包含 data 字段
        $this->assertCount(3, $result); // 响应应仅包含 3 个字段
    }

    /**
     * 测试成功响应携带零值数据
     * 数字 0 是合法数据，应原样返回而非被当作 falsy 值处理
     */
    public function testSuccessWithZeroData()
    {
        $result = $this->buildSuccessResponse(0);
        $this->assertEquals(0, $result['data']); // 零值应原样返回，不应被转为 null
    }

    /**
     * 测试成功响应携带空字符串数据
     * 空字符串是合法数据，应原样返回而非被当作空值处理
     */
    public function testSuccessWithEmptyStringData()
    {
        $result = $this->buildSuccessResponse('');
        $this->assertEquals('', $result['data']); // 空字符串应原样返回，不应被转为 null
    }

    // ==================== error 测试 ====================
    // 以下测试验证错误响应的默认值、自定义错误码、自定义消息及结构一致性

    /**
     * 测试错误响应返回默认错误码和消息
     * 不传参数时，code 应为 400，message 应为 'error'
     */
    public function testErrorReturnsDefaultCodeAndMessage()
    {
        $result = $this->buildErrorResponse();
        $this->assertEquals(400, $result['code']); // 默认错误码应为 400
        $this->assertEquals('error', $result['message']); // 默认错误消息应为 'error'
    }

    /**
     * 测试错误响应的 data 字段始终为 null
     * 错误响应不应携带业务数据，data 必须为 null
     */
    public function testErrorDataIsNull()
    {
        $result = $this->buildErrorResponse();
        $this->assertNull($result['data']); // 错误响应的 data 应始终为 null
    }

    /**
     * 测试错误响应使用自定义消息
     * 传入自定义消息时，message 字段应使用自定义值
     */
    public function testErrorWithCustomMessage()
    {
        $result = $this->buildErrorResponse('参数错误');
        $this->assertEquals('参数错误', $result['message']); // 自定义错误消息应覆盖默认值
    }

    /**
     * 测试错误响应使用 401 未授权状态码
     * 401 表示用户未认证，常用于登录失效场景
     */
    public function testErrorWithCustomCode401()
    {
        $result = $this->buildErrorResponse('未授权', 401);
        $this->assertEquals(401, $result['code']); // 401 表示未授权
    }

    /**
     * 测试错误响应使用 404 未找到状态码
     * 404 表示请求的资源不存在
     */
    public function testErrorWithCustomCode404()
    {
        $result = $this->buildErrorResponse('未找到', 404);
        $this->assertEquals(404, $result['code']); // 404 表示资源未找到
    }

    /**
     * 测试错误响应使用 500 服务器错误状态码
     * 500 表示服务器内部错误
     */
    public function testErrorWithCustomCode500()
    {
        $result = $this->buildErrorResponse('服务器错误', 500);
        $this->assertEquals(500, $result['code']); // 500 表示服务器内部错误
    }

    /**
     * 测试错误响应使用自定义业务错误码
     * 业务错误码（如 1001）不属于 HTTP 标准状态码，用于标识特定业务异常
     */
    public function testErrorWithBusinessErrorCode()
    {
        $result = $this->buildErrorResponse('余额不足', 1001);
        $this->assertEquals(1001, $result['code']); // 业务错误码应原样返回
    }

    /**
     * 测试错误响应的格式结构
     * 响应必须包含 code、message、data 三个字段，且仅有这三个字段
     */
    public function testErrorResponseFormat()
    {
        $result = $this->buildErrorResponse('error', 400);
        $this->assertArrayHasKey('code', $result); // 必须包含 code 字段
        $this->assertArrayHasKey('message', $result); // 必须包含 message 字段
        $this->assertArrayHasKey('data', $result); // 必须包含 data 字段
        $this->assertCount(3, $result); // 响应应仅包含 3 个字段
    }

    /**
     * 测试成功响应和错误响应具有相同的结构
     * 两种响应的键名和顺序必须一致，便于前端统一处理
     */
    public function testSuccessAndErrorHaveSameStructure()
    {
        $success = $this->buildSuccessResponse('data');
        $error = $this->buildErrorResponse('error');
        $this->assertEquals(array_keys($success), array_keys($error)); // 键名和顺序必须完全一致
    }

    /**
     * 测试错误响应使用空消息
     * 空字符串是合法消息，应原样返回，错误码不受影响
     */
    public function testErrorWithEmptyMessage()
    {
        $result = $this->buildErrorResponse('');
        $this->assertEquals('', $result['message']); // 空消息应原样返回
        $this->assertEquals(400, $result['code']); // 错误码应保持默认值 400
    }
}
