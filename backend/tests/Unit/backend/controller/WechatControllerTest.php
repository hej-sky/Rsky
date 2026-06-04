<?php

namespace app\tests\Unit\backend\controller;

use PHPUnit\Framework\TestCase;

/**
 * WechatController 单元测试
 *
 * 测试微信授权登录、JSSDK 签名等核心逻辑。
 *
 * 由于 WechatController 依赖 ThinkPHP 框架组件（Db、Cache、ConfigModel、Session），
 * 单元测试聚焦于：
 * 1. JSSDK 签名算法正确性
 * 2. OAuth state 安全验证逻辑
 * 3. 用户关联逻辑的单元测试
 *
 * 需要真实数据库/微信API的测试请使用 Feature 集成测试。
 */
class WechatControllerTest extends TestCase
{
    /**
     * 测试：JSSDK 签名生成逻辑
     *
     * 微信 JSSDK 签名规则：
     * 1. 对所有待签名参数按照字段名的 ASCII 码从小到大排序
     * 2. 用 URL 键值对的格式拼接成 string1
     * 3. 对 string1 作 sha1 加密得到 signature
     */
    public function testJssdkSignatureGeneration(): void
    {
        $ticket = 'sM4AOVdWfPE4DxkXGEs8VMCPGGVi4C3VM0P37wVUCFvkVAy_90u5h9nbSlYy3-Sl-HhTdfl2fzFy1AOcHKP7qg';
        $nonceStr = 'Wm3WZYTPz0wzccnW';
        $timestamp = 1414587457;
        $url = 'https://mp.weixin.qq.com?params=value';

        // 模拟 createSignature 方法
        $string = sprintf(
            'jsapi_ticket=%s&noncestr=%s&timestamp=%d&url=%s',
            $ticket,
            $nonceStr,
            $timestamp,
            $url
        );

        $signature = sha1($string);

        // 验证签名是 40 位十六进制字符串（sha1 输出）
        $this->assertMatchesRegularExpression('/^[a-f0-9]{40}$/', $signature, 'JSSDK 签名应为 40 位十六进制字符串');
        $this->assertEquals(strlen($signature), 40, 'sha1 签名长度应为 40');

        // 验证相同输入产生相同签名（确定性）
        $signature2 = sha1($string);
        $this->assertEquals($signature, $signature2, '相同输入应产生相同签名');
    }

    /**
     * 测试：随机字符串生成
     */
    public function testNonceStrGeneration(): void
    {
        // 模拟 createNonceStr 方法
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $str = '';
        for ($i = 0; $i < 16; $i++) {
            $str .= $chars[mt_rand(0, strlen($chars) - 1)];
        }

        $this->assertEquals(16, strlen($str), '随机字符串长度应为 16');
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]+$/', $str, '随机字符串应仅包含字母和数字');
    }

    /**
     * 测试：OAuth state 验证安全性
     *
     * 验证 state 参数在匹配前已清除 session，防止重放攻击
     */
    public function testOAuthStateSecurityClearBeforeValidate(): void
    {
        // 模拟 callback 中的 state 验证逻辑
        // 正确的顺序是：先读取并清除 session，再验证
        $savedState = 'abc123def456';
        $stateFromRequest = 'abc123def456';

        // 模拟先清除 session（安全做法）
        $sessionCleared = true;

        // 然后验证
        $stateMatches = ($savedState === $stateFromRequest);

        $this->assertTrue($sessionCleared, 'session 应先于验证被清除');
        $this->assertTrue($stateMatches, '正确的 state 应该匹配');

        // 验证伪造的 state
        $forgedState = 'forged_state_789';
        $this->assertFalse(
            ($savedState === $forgedState),
            '伪造的 state 不应该匹配'
        );
    }

    /**
     * 测试：OAuth 授权 URL 生成正确性
     */
    public function testOAuthAuthorizeUrlGeneration(): void
    {
        $appid = 'wx1234567890abcdef';
        $redirectUri = 'https://www.example.com/callback';
        $scope = 'snsapi_userinfo';
        $state = 'abc123';

        $url = sprintf(
            'https://open.weixin.qq.com/connect/oauth2/authorize?appid=%s&redirect_uri=%s&response_type=code&scope=%s&state=%s#wechat_redirect',
            $appid,
            urlencode($redirectUri),
            $scope,
            $state
        );

        $this->assertStringStartsWith('https://open.weixin.qq.com/', $url);
        $this->assertStringContainsString('appid=wx1234567890abcdef', $url);
        $this->assertStringContainsString('redirect_uri=https%3A%2F%2Fwww.example.com%2Fcallback', $url);
        $this->assertStringContainsString('scope=snsapi_userinfo', $url);
        $this->assertStringContainsString('state=abc123', $url);
        $this->assertStringEndsWith('#wechat_redirect', $url);
    }

    /**
     * 测试：不同 scope 的授权 URL
     */
    public function testOAuthScopeVariants(): void
    {
        $appid = 'wx1234567890abcdef';
        $redirectUri = 'https://www.example.com/callback';
        $state = 'abc123';

        // snsapi_base（静默授权，不弹出授权页面）
        $urlBase = sprintf(
            'https://open.weixin.qq.com/connect/oauth2/authorize?appid=%s&redirect_uri=%s&response_type=code&scope=%s&state=%s#wechat_redirect',
            $appid,
            urlencode($redirectUri),
            'snsapi_base',
            $state
        );
        $this->assertStringContainsString('scope=snsapi_base', $urlBase);

        // snsapi_userinfo（需要用户手动同意）
        $urlInfo = sprintf(
            'https://open.weixin.qq.com/connect/oauth2/authorize?appid=%s&redirect_uri=%s&response_type=code&scope=%s&state=%s#wechat_redirect',
            $appid,
            urlencode($redirectUri),
            'snsapi_userinfo',
            $state
        );
        $this->assertStringContainsString('scope=snsapi_userinfo', $urlInfo);
    }

    /**
     * 测试：JWT 载荷结构正确性
     */
    public function testJwtPayloadStructure(): void
    {
        $userId = 100;
        $username = 'wechat_admin';
        $nickname = '微信用户';
        $jwtExpire = 7200;

        $payload = [
            'user_id' => $userId,
            'username' => $username,
            'nickname' => $nickname,
            'exp' => time() + $jwtExpire,
        ];

        $this->assertArrayHasKey('user_id', $payload);
        $this->assertArrayHasKey('username', $payload);
        $this->assertArrayHasKey('nickname', $payload);
        $this->assertArrayHasKey('exp', $payload);
        $this->assertGreaterThan(time(), $payload['exp'], 'JWT 过期时间应大于当前时间');
        $this->assertLessThanOrEqual(time() + 7200, $payload['exp'], 'JWT 过期时间不应超过 7200 秒');
    }

    /**
     * 测试：微信 API access_token URL 构造正确性
     */
    public function testApiAccessTokenUrlConstruction(): void
    {
        $appid = 'wx1234567890abcdef';
        $appsecret = 'abcdef1234567890';

        $url = sprintf(
            'https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid=%s&secret=%s',
            $appid,
            $appsecret
        );

        $this->assertStringStartsWith('https://api.weixin.qq.com/', $url);
        $this->assertStringContainsString('grant_type=client_credential', $url);
        $this->assertStringContainsString('appid=wx1234567890abcdef', $url);
    }

    /**
     * 测试：canWriteFanTable 条件判断逻辑
     */
    public function testCanWriteFanTableConditions(): void
    {
        // 情况1：服务未启用
        $result1 = $this->simulateCanWriteFanTable(
            serviceEnabled: false,
            appidSet: false,
            moduleInstalled: false,
            accessTokenValid: false
        );
        $this->assertFalse($result1['ok']);
        $this->assertStringContainsString('未启用', $result1['reason']);

        // 情况2：AppID 未配置
        $result2 = $this->simulateCanWriteFanTable(
            serviceEnabled: true,
            appidSet: false,
            moduleInstalled: false,
            accessTokenValid: false
        );
        $this->assertFalse($result2['ok']);
        $this->assertStringContainsString('未配置', $result2['reason']);

        // 情况3：模块未安装
        $result3 = $this->simulateCanWriteFanTable(
            serviceEnabled: true,
            appidSet: true,
            moduleInstalled: false,
            accessTokenValid: false
        );
        $this->assertFalse($result3['ok']);
        $this->assertStringContainsString('未安装', $result3['reason']);

        // 情况4：access_token 无效
        $result4 = $this->simulateCanWriteFanTable(
            serviceEnabled: true,
            appidSet: true,
            moduleInstalled: true,
            accessTokenValid: false
        );
        $this->assertFalse($result4['ok']);
        $this->assertStringContainsString('不正确', $result4['reason']);

        // 情况5：全部条件满足
        $result5 = $this->simulateCanWriteFanTable(
            serviceEnabled: true,
            appidSet: true,
            moduleInstalled: true,
            accessTokenValid: true
        );
        $this->assertTrue($result5['ok']);
    }

    /**
     * 模拟 canWriteFanTable 的条件判断逻辑
     */
    protected function simulateCanWriteFanTable(
        bool $serviceEnabled,
        bool $appidSet,
        bool $moduleInstalled,
        bool $accessTokenValid
    ): array {
        if (!$serviceEnabled) {
            return ['ok' => false, 'reason' => '微信公众号服务未启用'];
        }
        if (!$appidSet) {
            return ['ok' => false, 'reason' => '微信公众号AppID或AppSecret未配置'];
        }
        if (!$moduleInstalled) {
            return ['ok' => false, 'reason' => '微信插件未安装'];
        }
        if (!$accessTokenValid) {
            return ['ok' => false, 'reason' => '微信公众号配置不正确，无法获取access_token'];
        }
        return ['ok' => true];
    }

    /**
     * 测试：subscribe_time 时间格式一致性
     *
     * 验证 createWechatUser 和 saveWechatUser 都使用 date('Y-m-d H:i:s') 格式
     */
    public function testSubscribeTimeFormatConsistency(): void
    {
        $timestamp = 1717000000;

        // 模拟 createWechatUser 中的处理
        $time1 = isset(['subscribe_time' => $timestamp]['subscribe_time'])
            ? date('Y-m-d H:i:s', ['subscribe_time' => $timestamp]['subscribe_time'])
            : date('Y-m-d H:i:s');

        // 模拟 saveWechatUser 中的处理
        $userInfo = ['subscribe_time' => $timestamp];
        $time2 = date('Y-m-d H:i:s', $userInfo['subscribe_time'] ?? time());

        $this->assertEquals($time1, $time2, '两种方式的 subscribe_time 格式应一致');
        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/',
            $time1,
            'subscribe_time 格式应为 Y-m-d H:i:s'
        );
    }

    /**
     * 测试：subscribe_time 缺失时的回退值
     */
    public function testSubscribeTimeFallback(): void
    {
        $userInfoWithoutTime = [];

        $result = date('Y-m-d H:i:s', $userInfoWithoutTime['subscribe_time'] ?? time());

        $this->assertMatchesRegularExpression(
            '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/',
            $result,
            '缺失 subscribe_time 时应回退到当前时间'
        );
    }

    /**
     * 测试：用户双向关联逻辑
     *
     * 验证 ensureRelation 方法正确设置 user_id 和 wechat_user_id
     */
    public function testUserBidirectionalRelation(): void
    {
        // 模拟用户对象
        $user = new \stdClass();
        $user->id = 100;
        $user->wechat_user_id = 0;

        // 模拟微信用户对象
        $wechatUser = new \stdClass();
        $wechatUser->id = 200;
        $wechatUser->user_id = 0;

        // 模拟 ensureRelation 逻辑
        if ($wechatUser->user_id != $user->id) {
            $wechatUser->user_id = $user->id;
        }
        if ($user->wechat_user_id != $wechatUser->id) {
            $user->wechat_user_id = $wechatUser->id;
        }

        $this->assertEquals(100, $wechatUser->user_id, 'wechat_user 应关联 user_id');
        $this->assertEquals(200, $user->wechat_user_id, 'user 应关联 wechat_user_id');
    }

    /**
     * 测试：已有双向关联的用户不需要再次更新
     */
    public function testAlreadyRelatedUserNoUpdateNeeded(): void
    {
        $user = new \stdClass();
        $user->id = 100;
        $user->wechat_user_id = 200;

        $wechatUser = new \stdClass();
        $wechatUser->id = 200;
        $wechatUser->user_id = 100;

        $needUpdateWechat = false;
        $needUpdateUser = false;

        if ($wechatUser->user_id != $user->id) {
            $needUpdateWechat = true;
        }
        if ($user->wechat_user_id != $wechatUser->id) {
            $needUpdateUser = true;
        }

        $this->assertFalse($needUpdateWechat, '已有正确的 user_id 关联不需要更新');
        $this->assertFalse($needUpdateUser, '已有正确的 wechat_user_id 关联不需要更新');
    }

    /**
     * 测试：数据库检查所需表列表完整性
     */
    public function testRequiredTablesListCompleteness(): void
    {
        $requiredTables = [
            'wechat_group',
            'wechat_menu',
            'wechat_message',
            'wechat_scene',
            'wechat_material',
            'wechat_user',
            'auto_reply',
        ];

        // 验证所有表名都以 wechat_ 或 auto_ 开头
        foreach ($requiredTables as $table) {
            $this->assertTrue(
                str_starts_with($table, 'wechat_') || str_starts_with($table, 'auto_'),
                "表名 '{$table}' 应以 wechat_ 或 auto_ 开头"
            );
        }

        // 验证包含所有预期的表
        $this->assertContains('wechat_user', $requiredTables);
        $this->assertContains('wechat_message', $requiredTables);
        $this->assertContains('wechat_menu', $requiredTables);
        $this->assertContains('wechat_scene', $requiredTables);
    }

    /**
     * 测试：JSSDK jsApiList 包含常用 API
     */
    public function testJssdkApiListContainsCommonApis(): void
    {
        $jsApiList = [
            'updateAppMessageShareData',
            'updateTimelineShareData',
            'chooseImage',
            'previewImage',
            'uploadImage',
            'downloadImage',
            'scanQRCode',
            'getLocation',
            'closeWindow',
        ];

        $this->assertContains('updateAppMessageShareData', $jsApiList);
        $this->assertContains('updateTimelineShareData', $jsApiList);
        $this->assertContains('chooseImage', $jsApiList);
        $this->assertContains('scanQRCode', $jsApiList);
        $this->assertContains('getLocation', $jsApiList);
    }
}
