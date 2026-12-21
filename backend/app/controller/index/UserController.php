<?php

namespace app\controller\index;

use app\constants\SystemConstants;
use app\model\User;
use app\service\JwtService;
use think\App;
use think\facade\Cache;

/**
 * 前台用户控制器
 *
 * 负责前台用户的注册、登录、信息查询、信息更新、修改密码等操作。
 * 内置暴力破解防护机制，基于缓存对登录失败次数进行限制，
 * 超过最大尝试次数后锁定账号一段时间，防止密码被暴力枚举。
 *
 * JWT 令牌的生成与验证统一委托给 JwtService，
 * 控制器不直接调用 Firebase\JWT\JWT 类。
 */
class UserController extends BaseController
{
    /**
     * JwtService 实例（统一 JWT 编解码）
     */
    private JwtService $jwtService;

    /**
     * 构造方法：初始化 JWT 服务
     */
    public function __construct(App $app)
    {
        parent::__construct($app);
        $this->jwtService = new JwtService();
    }

    /**
     * 生成登录失败次数的缓存键
     *
     * 将账号与客户端IP组合后取MD5，确保同一账号在不同IP下独立计数，
     * 同时避免缓存键中出现特殊字符导致的问题。
     *
     * @param  string $account 用户输入的账号（用户名/邮箱/手机号）
     * @return string 缓存键名，格式：user_login_attempts:{md5哈希}
     */
    protected function getLoginCacheKey(string $account): string
    {
        // 拼接账号与IP再取MD5，使同一账号在不同IP下分别计数，防止攻击者通过切换IP绕过限制
        return 'user_login_attempts:' . md5($account . '_' . request()->ip());
    }

    /**
     * 检查登录尝试次数是否已超限
     *
     * 读取缓存中的失败次数和锁定截止时间，判断当前是否允许登录。
     * 若仍处于锁定期内，返回剩余锁定秒数；若锁定期已过且计数已达上限，
     * 则重置计数器给用户重新尝试的机会。
     *
     * @param  string $account 用户输入的账号
     * @return array 返回结果数组：
     *   - allowed:  bool   是否允许登录
     *   - message:  string 锁定时的提示信息（仅不允许时存在）
     *   - remaining: int   剩余锁定秒数（仅不允许时存在）
     */
    protected function checkLoginAttempts(string $account): array
    {
        // 从环境变量读取最大尝试次数和锁定时长，未配置时使用默认值
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', 5);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', 900);
        $cacheKey = $this->getLoginCacheKey($account);

        // 读取缓存中的失败记录，默认为0次失败且未锁定
        $attempts = Cache::get($cacheKey, ['count' => 0, 'locked_until' => 0]);

        // 若当前时间仍早于锁定截止时间，说明账号仍处于锁定状态
        if ($attempts['locked_until'] > time()) {
            $remainingTime = $attempts['locked_until'] - time();
            return [
                'allowed' => false,
                'message' => "登录失败次数过多，请 {$remainingTime} 秒后重试",
                'remaining' => $remainingTime
            ];
        }

        // 锁定期已过但计数已达上限，重置计数器让用户可以重新尝试
        // 避免锁定期结束后计数器仍保留旧值导致永久无法登录
        if ($attempts['count'] >= $maxAttempts) {
            $attempts = ['count' => 0, 'locked_until' => 0];
            Cache::set($cacheKey, $attempts, $lockoutTime);
        }

        return ['allowed' => true];
    }

    /**
     * 记录一次登录失败尝试
     *
     * 将失败计数加1，若达到最大尝试次数则设置锁定截止时间，
     * 后续登录请求将在锁定期内被拒绝。
     *
     * @param string $account 用户输入的账号
     * @return void
     */
    protected function recordFailedAttempt(string $account): void
    {
        $maxAttempts = (int) env('LOGIN_MAX_ATTEMPTS', 5);
        $lockoutTime = (int) env('LOGIN_LOCKOUT_TIME', 900);
        $cacheKey = $this->getLoginCacheKey($account);

        $attempts = Cache::get($cacheKey, ['count' => 0, 'locked_until' => 0]);
        // 失败计数加1
        $attempts['count']++;

        // 达到最大尝试次数时设置锁定截止时间，此后该账号在锁定期内无法登录
        if ($attempts['count'] >= $maxAttempts) {
            $attempts['locked_until'] = time() + $lockoutTime;
        }

        // 缓存以锁定时长为过期时间，锁定期结束后自动清除
        Cache::set($cacheKey, $attempts, $lockoutTime);
    }

    /**
     * 清除登录失败记录
     *
     * 在用户登录成功后调用，清除该账号的失败计数和锁定状态，
     * 确保正常登录不会因历史失败记录而受影响。
     *
     * @param string $account 用户输入的账号
     * @return void
     */
    protected function clearLoginAttempts(string $account): void
    {
        $cacheKey = $this->getLoginCacheKey($account);
        Cache::delete($cacheKey);
    }

    /**
     * 用户注册
     *
     * 接收用户名、密码、邮箱、昵称等参数，进行参数校验和唯一性检查后创建用户，
     * 并自动生成JWT令牌返回给前端。
     *
     * @return \think\json 注册结果，成功时返回token和用户信息，失败时返回错误提示
     */
    public function register()
    {
        $username = request()->post('username');
        $password = request()->post('password');
        $email = request()->post('email');
        $nickname = request()->post('nickname');

        // 用户名和密码为必填项
        if (!$username || !$password) {
            return $this->error('用户名和密码不能为空');
        }

        // 限制用户名长度，防止过短或过长影响展示和存储
        if (strlen($username) < 3 || strlen($username) > 20) {
            return $this->error('用户名长度必须在3-20个字符之间');
        }

        // 密码最低长度要求，保障基本安全性
        if (strlen($password) < 6) {
            return $this->error('密码长度不能少于6位');
        }

        // 邮箱为选填项，但填写时必须格式合法
        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->error('邮箱格式不正确');
        }

        // 检查用户名是否已被注册，保证用户名唯一
        $exists = User::where('username', $username)->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }

        // 检查邮箱是否已被注册，保证邮箱唯一
        if ($email) {
            $emailExists = User::where('email', $email)->find();
            if ($emailExists) {
                return $this->error('邮箱已被注册');
            }
        }

        $userData = [
            'username' => $username,
            // 使用password_hash加密存储，避免明文存储带来的安全风险
            'password' => password_hash($password, PASSWORD_DEFAULT),
            // 昵称未填写时默认使用用户名
            'nickname' => $nickname ?: $username,
            // 新注册用户默认启用
            'status' => 1
        ];

        if ($email) {
            $userData['email'] = $email;
        }

        $user = User::create($userData);

        // 注册成功后直接生成令牌，免去用户再次登录
        $token = $this->generateToken($user);

        return $this->success([
            'token' => $token,
            'user' => $user
        ], '注册成功');
    }

    /**
     * 用户登录
     *
     * 支持用户名、邮箱、手机号三种方式登录。
     * 内置暴力破解防护：登录前检查尝试次数，失败时记录并提示剩余次数，
     * 成功后清除失败记录。
     *
     * @return \think\json 登录结果，成功时返回token和用户信息，失败时返回错误提示
     */
    public function login()
    {
        $account = request()->post('username');
        $password = request()->post('password');

        if (!$account || !$password) {
            return $this->error('账号和密码不能为空');
        }

        // 登录前先检查是否已被锁定，防止暴力破解
        $checkResult = $this->checkLoginAttempts($account);
        if (!$checkResult['allowed']) {
            return $this->error($checkResult['message']);
        }

        // 依次按用户名、邮箱、手机号查找用户，支持多种登录方式
        $user = User::where('username', $account)->find();
        if (!$user) {
            $user = User::where('email', $account)->find();
        }
        if (!$user) {
            $user = User::where('mobile', $account)->find();
        }

        // 账号不存在时记录失败尝试，但不提示"账号不存在"以防止账号枚举攻击
        if (!$user) {
            $this->recordFailedAttempt($account);
            return $this->error('账号或密码错误');
        }

        // 账号被禁用则直接拒绝登录，不记录失败次数（禁用非密码错误）
        if ($user->status != 1) {
            return $this->error('账号已被禁用');
        }

        // 密码校验失败时记录失败尝试，并提示剩余次数让用户感知风险
        if (!password_verify($password, $user->password)) {
            $this->recordFailedAttempt($account);
            // 读取当前失败次数，计算剩余可尝试次数
            $attempts = Cache::get($this->getLoginCacheKey($account), ['count' => 0]);
            $remaining = (int) env('LOGIN_MAX_ATTEMPTS', 5) - $attempts['count'];
            return $this->error("账号或密码错误，剩余尝试次数: " . max(0, $remaining));
        }

        // 登录成功，清除该账号的失败记录，避免历史失败影响后续登录
        $this->clearLoginAttempts($account);

        // 更新最后登录时间和IP，用于安全审计和用户行为分析
        $user->last_login_time = date('Y-m-d H:i:s');
        $user->last_login_ip = request()->ip();
        $user->save();

        $token = $this->generateToken($user);

        return $this->success([
            'token' => $token,
            'user' => $user
        ], '登录成功');
    }

    /**
     * 获取当前登录用户信息
     *
     * 从请求头 Authorization 中提取 JWT 令牌，解码后查询对应用户信息返回。
     * 使用 JwtService 统一处理 JWT 解码（含密钥长度校验）。
     *
     * @return \think\json 用户信息或错误提示，未登录/令牌过期返回401
     */
    public function info()
    {
        try {
            $decoded = $this->jwtService->decodeFromRequest();
            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }
            return $this->success($user);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage() === '未登录' ? '未登录' : '登录已过期', 401);
        } catch (\Exception $e) {
            // 令牌无效或已过期，统一返回401让前端跳转登录页
            return $this->error('登录已过期', 401);
        }
    }

    /**
     * 更新当前登录用户信息
     *
     * 仅允许修改白名单中的字段，防止用户通过篡改请求修改敏感字段（如status、password等）。
     * 邮箱修改时会检查是否已被其他用户占用。
     *
     * @return \think\json 更新后的用户信息或错误提示
     */
    public function update()
    {
        try {
            $decoded = $this->jwtService->decodeFromRequest();
            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            $data = request()->post();
            // 白名单字段，只允许修改这些字段，防止越权修改status、password等敏感字段
            $allowedFields = ['nickname', 'realname', 'email', 'mobile', 'phone', 'tel', 'gender', 'birthyear', 'birthmonth', 'birthday', 'idcard', 'studentid', 'grade', 'address', 'zipcode', 'nationality', 'resideprovince', 'residecity', 'residedist', 'avatar', 'sex'];

            // 仅赋值白?名单中的非空字段，空值不覆盖已有数据
            foreach ($data as $key => $value) {
                if (in_array($key, $allowedFields) && $value !== '') {
                    $user->$key = $value;
                }
            }

            // 修改邮箱时需检查是否已被其他用户使用，排除自身
            if (isset($data['email']) && $data['email']) {
                $emailExists = User::where('email', $data['email'])->where('id', '<>', $user->id)->find();
                if ($emailExists) {
                    return $this->error('邮箱已被使用');
                }
            }

            $user->save();

            return $this->success($user, '更新成功');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage() === '未登录' ? '未登录' : '登录已过期', 401);
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    /**
     * 修改密码
     *
     * 要求用户输入旧密码进行验证，验证通过后才允许设置新密码。
     * 旧密码验证使用 password_verify 进行比对，确保与存储的哈希一致。
     * 新密码需满足最低长度要求。
     *
     * @return \think\json 操作结果，成功返回提示，失败返回错误原因
     */
    public function changePassword()
    {
        try {
            $decoded = $this->jwtService->decodeFromRequest();
            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            $oldPassword = request()->post('old_password');
            $newPassword = request()->post('new_password');

            // 旧密码为必填，防止未验证身份就修改密码
            if (!$oldPassword) {
                return $this->error('请输入旧密码');
            }
            // 新密码为必填
            if (!$newPassword) {
                return $this->error('请输入新密码');
            }
            // 新密码最低长度要求，保障安全性
            $minLength = (int) env('PASSWORD_MIN_LENGTH', SystemConstants::PASSWORD_MIN_LENGTH);
            if (strlen($newPassword) < $minLength) {
                return $this->error("密码长度不能少于{$minLength}位");
            }

            // 使用 password_verify 验证旧密码哈希，而非明文比对
            // 这样即使数据库泄露，攻击者也无法直接获取原始密码
            if (!password_verify($oldPassword, $user->password)) {
                return $this->error('旧密码不正确');
            }

            // 使用 PASSWORD_DEFAULT 算法哈希新密码，自动跟随 PHP 版本升级算法
            $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
            $user->save();

            return $this->success(null, '密码修改成功');
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage() === '未登录' ? '未登录' : '登录已过期', 401);
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    /**
     * 获取当前登录用户的有效会员组（VIP 状态）
     *
     * 供前台个人中心展示会员组/会员标识使用。仅返回当前登录用户自己的有效会员组，
     * 不涉及其他用户数据。过期关系由 User::getValidGroups() 自动过滤。
     *
     * @return \think\response\Json 会员组列表
     */
    public function groups()
    {
        try {
            $decoded = $this->jwtService->decodeFromRequest();
            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            $list = [];
            foreach ($user->getValidGroups() as $group) {
                $level = (int)($group['level'] ?? 0);
                $list[] = [
                    'id'          => (int)$group['id'],
                    'name'        => $group['name'] ?? '',
                    'description' => $group['description'] ?? '',
                    'level'       => $level,
                    // level>0 视为付费/VIP 会员组，供前台标签着色
                    'is_vip'      => $level > 0,
                ];
            }

            return $this->success($list);
        } catch (\RuntimeException $e) {
            return $this->error($e->getMessage() === '未登录' ? '未登录' : '登录已过期', 401);
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    /**
     * 生成前台用户 JWT 令牌
     *
     * 委托给 JwtService 统一生成，确保密钥校验和编码逻辑一致。
     *
     * @param  User $user 用户模型实例
     * @return string 生成的 JWT 令牌字符串
     * @throws \RuntimeException JWT_SECRET 未配置或长度不足时抛出
     */
    private function generateToken($user): string
    {
        return $this->jwtService->generateUserToken(
            $user->id,
            $user->username,
            $user->nickname,
            (int) env('JWT_EXPIRE', 7200)
        );
    }
}

