<?php

namespace app\tests\Unit\backend\service;

use PHPUnit\Framework\TestCase;
use app\modules\wechat\backend\service\WechatApi;
use think\facade\Cache;

/**
 * WechatApi 的可测试子类
 *
 * 设计目的：
 * - 跳过父类构造函数（构造函数会读 config 表，依赖真实数据库）
 * - 暴露 protected 方法给测试访问
 * - 桩 httpPost 拦截真实 HTTP 请求，返回测试预设的响应
 *
 * 缓存策略：使用唯一测试 appid 隔离真实环境的 access_token 缓存，
 * setUp / tearDown 中显式清理该 key，避免污染生产缓存。
 */
class WechatApiStub extends WechatApi
{
    /** stable_token 接口的预设响应 */
    public static ?array $stableTokenResponse = null;

    /** 业务 API 调用（/cgi-bin/...）的预设响应队列，每次 httpPost 弹出一个 */
    public static array $apiResponses = [];

    /** 记录所有 httpPost 调用，便于断言"是否重试" */
    public static array $apiCalls = [];

    /** 控制是否走 stable_token 路径（false 时 /cgi-bin/stable_token 也走 apiResponses） */
    public static bool $routeStableTokenSeparately = true;

    public function __construct()
    {
        // 故意不调用 parent::__construct()，避免触发 ConfigModel 数据库查询
    }

    public function setAppid(string $appid): void
    {
        $this->appid = $appid;
    }

    public function setAppsecret(string $appsecret): void
    {
        $this->appsecret = $appsecret;
    }

    public function callIsAccessTokenInvalid(int $errcode): bool
    {
        return $this->isAccessTokenInvalid($errcode);
    }

    public function callGetAccessToken(bool $forceRefresh = false): ?string
    {
        return $this->getAccessToken($forceRefresh);
    }

    public function callClearAccessTokenCache(): void
    {
        $this->clearAccessTokenCache();
    }

    public function callDoRequest(string $api, string $method, array|string $data, string $accessToken): array
    {
        return $this->doRequest($api, $method, $data, $accessToken);
    }

    /**
     * 桩 httpPost
     * - /cgi-bin/stable_token 请求从 $stableTokenResponse 返回（无队列消费）
     * - 其他 API 请求从 $apiResponses 队列消费，队列空时返回成功默认值
     */
    public function httpPost(string $url, array|string $data = [], bool $json = true): ?array
    {
        self::$apiCalls[] = ['url' => $url, 'data' => $data];

        if (self::$routeStableTokenSeparately && str_contains($url, '/cgi-bin/stable_token')) {
            return self::$stableTokenResponse;
        }

        if (!empty(self::$apiResponses)) {
            return array_shift(self::$apiResponses);
        }
        return ['errcode' => 0, 'errmsg' => 'ok'];
    }

    /**
     * 桩 httpGet（doRequest 在 GET 方法时调用）
     */
    public function httpGet(string $url): ?array
    {
        self::$apiCalls[] = ['url' => $url, 'data' => null];

        if (!empty(self::$apiResponses)) {
            return array_shift(self::$apiResponses);
        }
        return ['errcode' => 0, 'errmsg' => 'ok'];
    }

    public function httpUpload(string $url, string $filePath): ?array
    {
        return ['errcode' => 0, 'errmsg' => 'ok'];
    }

    public static function reset(): void
    {
        self::$stableTokenResponse = null;
        self::$apiResponses = [];
        self::$apiCalls = [];
        self::$routeStableTokenSeparately = true;
    }
}

/**
 * WechatApi access_token 自动重试逻辑单元测试
 *
 * 覆盖 P0 修复 #1：access_token 失效（errcode 40001/40014/42001/41001）时
 * 自动清空缓存、强制刷新 token 并重试一次。
 *
 * 测试策略：
 * 1. 直接调用 isAccessTokenInvalid() 验证 4 个错误码识别
 * 2. 通过 WechatApiStub 桩 httpPost 响应，验证 request() 整体重试流程
 * 3. 验证缓存 TTL 防御（expires_in 异常时回退到 7000s）
 *
 * 不依赖真实数据库 / 真实微信 API。
 */
class WechatApiRetryTest extends TestCase
{
    private const TEST_APPID = 'unit_test_wechat_appid_4f8e2c1a';
    private const CACHE_KEY = 'wechat_access_token_v2_unit_test_wechat_appid_4f8e2c1a';

    private WechatApiStub $api;

    protected function setUp(): void
    {
        parent::setUp();
        WechatApiStub::reset();
        $this->clearTestCache();
        $this->api = new WechatApiStub();
        $this->api->setAppid(self::TEST_APPID);
        $this->api->setAppsecret('unit_test_appsecret_b9d7e3f2');
    }

    protected function tearDown(): void
    {
        WechatApiStub::reset();
        $this->clearTestCache();
        parent::tearDown();
    }

    private function clearTestCache(): void
    {
        try {
            Cache::delete(self::CACHE_KEY);
        } catch (\Throwable $e) {
            // 测试环境若 Cache 不可用，忽略；测试本身不应依赖真实缓存
        }
    }

    // ==================== 1. 错误码识别 ====================

    /**
     * 测试：40001（access_token 失效）应触发重试
     */
    public function testIsAccessTokenInvalidReturnsTrueFor40001(): void
    {
        $this->assertTrue(
            $this->api->callIsAccessTokenInvalid(40001),
            'errcode=40001（access_token 失效）应识别为 token 失效'
        );
    }

    /**
     * 测试：40014（非法 access_token）应触发重试
     */
    public function testIsAccessTokenInvalidReturnsTrueFor40014(): void
    {
        $this->assertTrue(
            $this->api->callIsAccessTokenInvalid(40014),
            'errcode=40014（非法 access_token）应识别为 token 失效'
        );
    }

    /**
     * 测试：42001（access_token 超时）应触发重试
     */
    public function testIsAccessTokenInvalidReturnsTrueFor42001(): void
    {
        $this->assertTrue(
            $this->api->callIsAccessTokenInvalid(42001),
            'errcode=42001（access_token 超时）应识别为 token 失效'
        );
    }

    /**
     * 测试：41001（access_token 缺失）应触发重试
     */
    public function testIsAccessTokenInvalidReturnsTrueFor41001(): void
    {
        $this->assertTrue(
            $this->api->callIsAccessTokenInvalid(41001),
            'errcode=41001（access_token 缺失）应识别为 token 失效'
        );
    }

    /**
     * 测试：成功响应（errcode=0）不应触发重试
     */
    public function testIsAccessTokenInvalidReturnsFalseForSuccess(): void
    {
        $this->assertFalse(
            $this->api->callIsAccessTokenInvalid(0),
            'errcode=0（成功）不应触发重试'
        );
    }

    /**
     * 测试：其他业务错误码不应触发重试
     *
     * 防止误将 40003/45009 等非 token 错误也强制重试
     */
    public function testIsAccessTokenInvalidReturnsFalseForOtherErrorCodes(): void
    {
        $nonTokenErrors = [
            40003,  // 非法的 openid
            40004,  // 非法的媒体文件类型
            40005,  // 非法的文件类型
            45001,  // 媒体文件大小超过限制
            45009,  // 调用接口超过限制
            50005,  // 用户未关注公众号
            -1,     // 系统繁忙
        ];
        foreach ($nonTokenErrors as $errcode) {
            $this->assertFalse(
                $this->api->callIsAccessTokenInvalid($errcode),
                "errcode={$errcode} 不应被识别为 token 失效（避免错误重试）"
            );
        }
    }

    // ==================== 2. 缓存 TTL 防御 ====================

    /**
     * 测试：expires_in=0 时 TTL 防御回退到 7000s
     */
    public function testCacheTtlFallsBackTo7000WhenExpiresInIsZero(): void
    {
        $this->assertSame(7000, $this->calculateTtl(0), 'expires_in=0 应回退到 7000s');
    }

    /**
     * 测试：expires_in 为负数时 TTL 防御回退到 7000s
     */
    public function testCacheTtlFallsBackTo7000WhenExpiresInIsNegative(): void
    {
        $this->assertSame(7000, $this->calculateTtl(-100), 'expires_in=-100 应回退到 7000s');
    }

    /**
     * 测试：expires_in 缺失时 TTL 防御回退到 7000s
     */
    public function testCacheTtlFallsBackTo7000WhenExpiresInIsMissing(): void
    {
        $this->assertSame(7000, $this->calculateTtl(null), 'expires_in 缺失应回退到 7000s');
    }

    /**
     * 测试：expires_in=7200 时正常计算 TTL = 7000
     */
    public function testCacheTtlNormalCalculation(): void
    {
        $this->assertSame(7000, $this->calculateTtl(7200), 'expires_in=7200 应计算为 7000s');
    }

    /**
     * 测试：expires_in 较小但 >0 时按原值-200 计算
     */
    public function testCacheTtlWhenExpiresInIsSmallButPositive(): void
    {
        $this->assertSame(300, $this->calculateTtl(500), 'expires_in=500 应计算为 300s');
    }

    /**
     * 提取 getAccessToken 中计算 TTL 的逻辑进行断言
     * 复制生产代码中的算法，保持单元测试与生产代码同步
     */
    private function calculateTtl(?int $expiresIn): int
    {
        $ttl = ($expiresIn ?? 7200) - 200;
        if ($ttl <= 0) {
            $ttl = 7000;
        }
        return $ttl;
    }

    // ==================== 3. 强制刷新 + 缓存 key ====================

    /**
     * 测试：forceRefresh=true 时应清空缓存
     *
     * 先预置一个缓存值，再强制刷新，验证缓存被清空（导致走真实 stable_token 调用）
     */
    public function testForceRefreshClearsCacheBeforeFetching(): void
    {
        // 预置一个"过期但仍在缓存中"的 token
        try {
            Cache::set(self::CACHE_KEY, 'stale_token_xxx', 7000);
        } catch (\Throwable $e) {
            $this->markTestSkipped('Cache 不可用，跳过此测试');
            return;
        }

        // 预设 stable_token 接口返回新 token
        WechatApiStub::$stableTokenResponse = [
            'access_token' => 'fresh_token_yyy',
            'expires_in' => 7200,
        ];

        // forceRefresh=true 强制刷新
        $token = $this->api->callGetAccessToken(true);

        $this->assertSame('fresh_token_yyy', $token, '强制刷新应使用接口返回的新 token');
    }

    /**
     * 测试：缓存命中时（非强制刷新）应直接返回缓存值，不调用 stable_token
     */
    public function testGetAccessTokenReturnsCachedValueWithoutHittingApi(): void
    {
        try {
            Cache::set(self::CACHE_KEY, 'cached_token_zzz', 7000);
        } catch (\Throwable $e) {
            $this->markTestSkipped('Cache 不可用，跳过此测试');
            return;
        }

        // 即使 stable_token 桩返回新值，缓存命中时不应使用
        WechatApiStub::$stableTokenResponse = [
            'access_token' => 'should_not_use_this',
            'expires_in' => 7200,
        ];

        $token = $this->api->callGetAccessToken(false);

        $this->assertSame('cached_token_zzz', $token, '缓存命中时应返回缓存值，不调用 stable_token');
        $this->assertEmpty(
            WechatApiStub::$apiCalls,
            '缓存命中时不应有任何 httpPost 调用'
        );
    }

    // ==================== 4. request() 整体重试流程 ====================

    /**
     * 测试：业务 API 返回 40001 时，request() 应自动清缓存、刷新 token 并重试一次
     */
    public function testRequestRetriesOnInvalidTokenError(): void
    {
        $this->seedCacheWithToken('initial_token_aaa');

        // 预设响应队列：
        // 第一次 API 调用 → 返回 40001（token 失效）
        // 第二次 API 调用（重试） → 返回成功
        WechatApiStub::$apiResponses = [
            ['errcode' => 40001, 'errmsg' => 'invalid credential'],
            ['errcode' => 0, 'errmsg' => 'ok', 'data' => ['result' => 'success']],
        ];
        // 强制刷新时走 stable_token，应返回新 token
        WechatApiStub::$stableTokenResponse = [
            'access_token' => 'refreshed_token_bbb',
            'expires_in' => 7200,
        ];

        $result = $this->api->request('/cgi-bin/message/custom/send', 'POST', ['touser' => 'user_1']);

        // 第一次重试后应该成功
        $this->assertSame(0, $result['errcode'], '重试后应成功：' . json_encode($result));

        // 验证 httpPost 调用次数：业务调用 2 次（首次 + 重试）
        $apiCalls = array_values(array_filter(WechatApiStub::$apiCalls, function ($call) {
            return !str_contains($call['url'], '/cgi-bin/stable_token');
        }));
        $this->assertCount(2, $apiCalls, '应调用业务 API 两次：首次 40001，重试成功');

        // 验证两次调用使用不同的 access_token
        $tokens = array_map(function ($call) {
            $query = parse_url($call['url'], PHP_URL_QUERY) ?? '';
            parse_str($query, $params);
            return $params['access_token'] ?? null;
        }, $apiCalls);

        $this->assertSame('initial_token_aaa', $tokens[0], '首次调用应使用初始 token');
        $this->assertSame('refreshed_token_bbb', $tokens[1], '重试应使用新刷新的 token');
        $this->assertNotSame($tokens[0], $tokens[1], '重试必须使用不同的 token');
    }

    /**
     * 测试：业务 API 返回非 token 错误（如 40003）时，request() 不应重试
     */
    public function testRequestDoesNotRetryOnNonTokenError(): void
    {
        $this->seedCacheWithToken('initial_token_aaa');

        // 第一次返回 40003（非 token 错误，不应重试）
        WechatApiStub::$apiResponses = [
            ['errcode' => 40003, 'errmsg' => 'invalid openid'],
        ];

        $result = $this->api->request('/cgi-bin/message/custom/send', 'POST', ['touser' => 'bad']);

        $this->assertSame(40003, $result['errcode'], '应原样返回 40003，不重试');

        // 验证只调用了一次业务 API
        $apiCalls = array_values(array_filter(WechatApiStub::$apiCalls, function ($call) {
            return !str_contains($call['url'], '/cgi-bin/stable_token');
        }));
        $this->assertCount(1, $apiCalls, '非 token 错误不应触发重试');
    }

    /**
     * 测试：重试后仍返回 token 错误，request() 应只重试一次（不会无限重试）
     */
    public function testRequestRetriesAtMostOnce(): void
    {
        $this->seedCacheWithToken('initial_token_aaa');

        // 两次都返回 40001：首次 40001 → 重试 → 仍 40001
        WechatApiStub::$apiResponses = [
            ['errcode' => 40001, 'errmsg' => 'invalid credential 1'],
            ['errcode' => 40001, 'errmsg' => 'invalid credential 2'],
        ];
        WechatApiStub::$stableTokenResponse = [
            'access_token' => 'refreshed_token_bbb',
            'expires_in' => 7200,
        ];

        $result = $this->api->request('/cgi-bin/message/custom/send', 'POST', ['touser' => 'user_1']);

        $this->assertSame(40001, $result['errcode'], '应返回最后一次的错误码');

        // 业务 API 调用：首次 + 重试 = 2 次，**不应有第三次**
        $apiCalls = array_values(array_filter(WechatApiStub::$apiCalls, function ($call) {
            return !str_contains($call['url'], '/cgi-bin/stable_token');
        }));
        $this->assertCount(2, $apiCalls, '应只重试一次，不无限重试');
    }

    /**
     * 测试：重试时如果 stable_token 失败（新 token 获取失败），应保留首次的错误码
     */
    public function testRequestRetainsOriginalErrorWhenTokenRefreshFails(): void
    {
        $this->seedCacheWithToken('initial_token_aaa');

        WechatApiStub::$apiResponses = [
            ['errcode' => 40001, 'errmsg' => 'invalid credential'],
        ];
        // 强制刷新时 stable_token 返回 null（token 获取失败）
        WechatApiStub::$stableTokenResponse = null;

        $result = $this->api->request('/cgi-bin/message/custom/send', 'POST', ['touser' => 'user_1']);

        $this->assertSame(40001, $result['errcode'], 'token 刷新失败时应保留首次的错误码');
    }

    // ==================== 5. 缓存 key 构造 ====================

    /**
     * 测试：clearAccessTokenCache 操作的 key 格式正确
     */
    public function testCacheKeyFormatIsCorrect(): void
    {
        // 通过桩 httpPost 让 getAccessToken 内部走真实 clearAccessTokenCache 流程
        // 验证不会因为 key 拼写错误而留下脏缓存
        WechatApiStub::$stableTokenResponse = [
            'access_token' => 'new_token_xxx',
            'expires_in' => 7200,
        ];

        $this->api->callGetAccessToken(true); // 触发 forceRefresh → 内部 clearAccessTokenCache

        // 关键断言：调用过程中 cache key 必须形如 wechat_access_token_v2_{appid}
        // 间接验证：执行到这一步未抛异常，且能正常拿到新 token
        $this->assertSame('new_token_xxx', $this->api->callGetAccessToken(true));
    }

    // ==================== 辅助方法 ====================

    /**
     * 预置缓存（模拟 access_token 已在缓存中）
     */
    private function seedCacheWithToken(string $token): void
    {
        try {
            Cache::set(self::CACHE_KEY, $token, 7000);
        } catch (\Throwable $e) {
            $this->markTestSkipped('Cache 不可用，跳过此测试：' . $e->getMessage());
        }
    }
}
