<?php

namespace app\controller\index;

use app\model\User;
use Firebase\JWT\JWT;
use think\facade\Request;

class UserController extends BaseController
{
    public function register()
    {
        $username = Request::post('username');
        $password = Request::post('password');
        $email = Request::post('email');
        $nickname = Request::post('nickname');

        if (!$username || !$password) {
            return $this->error('用户名和密码不能为空');
        }

        if (strlen($username) < 3 || strlen($username) > 20) {
            return $this->error('用户名长度必须在3-20个字符之间');
        }

        if (strlen($password) < 6) {
            return $this->error('密码长度不能少于6位');
        }

        if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->error('邮箱格式不正确');
        }

        $exists = User::where('username', $username)->find();
        if ($exists) {
            return $this->error('用户名已存在');
        }

        if ($email) {
            $emailExists = User::where('email', $email)->find();
            if ($emailExists) {
                return $this->error('邮箱已被注册');
            }
        }

        $userData = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'nickname' => $nickname ?: $username,
            'status' => 1
        ];

        if ($email) {
            $userData['email'] = $email;
        }

        $user = User::create($userData);

        $token = $this->generateToken($user);

        return $this->success([
            'token' => $token,
            'user' => $user
        ], '注册成功');
    }

    public function login()
    {
        $account = Request::post('username');
        $password = Request::post('password');

        if (!$account || !$password) {
            return $this->error('账号和密码不能为空');
        }

        $user = User::where('username', $account)->find();
        if (!$user) {
            $user = User::where('email', $account)->find();
        }
        if (!$user) {
            $user = User::where('mobile', $account)->find();
        }

        if (!$user) {
            return $this->error('账号或密码错误');
        }

        if ($user->status != 1) {
            return $this->error('账号已被禁用');
        }

        if (!password_verify($password, $user->password)) {
            return $this->error('用户名或密码错误');
        }

        $user->last_login_time = date('Y-m-d H:i:s');
        $user->last_login_ip = Request::ip();
        $user->save();

        $token = $this->generateToken($user);

        return $this->success([
            'token' => $token,
            'user' => $user
        ], '登录成功');
    }

    public function info()
    {
        $token = Request::header('Authorization');
        if (!$token) {
            return $this->error('未登录', 401);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            $jwtSecret = env('JWT_SECRET');
            $decoded = JWT::decode($token, new \Firebase\JWT\Key($jwtSecret, 'HS256'));

            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            return $this->success($user);
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    public function update()
    {
        $token = Request::header('Authorization');
        if (!$token) {
            return $this->error('未登录', 401);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            $jwtSecret = env('JWT_SECRET');
            $decoded = JWT::decode($token, new \Firebase\JWT\Key($jwtSecret, 'HS256'));

            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            $data = Request::post();
            $allowedFields = ['nickname', 'realname', 'email', 'mobile', 'phone', 'tel', 'gender', 'birthyear', 'birthmonth', 'birthday', 'idcard', 'studentid', 'grade', 'address', 'zipcode', 'nationality', 'resideprovince', 'residecity', 'residedist', 'avatar', 'sex'];

            foreach ($data as $key => $value) {
                if (in_array($key, $allowedFields) && $value !== '') {
                    $user->$key = $value;
                }
            }

            if (isset($data['email']) && $data['email']) {
                $emailExists = User::where('email', $data['email'])->where('id', '<>', $user->id)->find();
                if ($emailExists) {
                    return $this->error('邮箱已被使用');
                }
            }

            $user->save();

            return $this->success($user, '更新成功');
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    public function changePassword()
    {
        $token = Request::header('Authorization');
        if (!$token) {
            return $this->error('未登录', 401);
        }

        $token = str_replace('Bearer ', '', $token);

        try {
            $jwtSecret = env('JWT_SECRET');
            $decoded = JWT::decode($token, new \Firebase\JWT\Key($jwtSecret, 'HS256'));

            $user = User::find($decoded->user_id);
            if (!$user) {
                return $this->error('用户不存在', 404);
            }

            $newPassword = Request::post('new_password');
            if (!$newPassword) {
                return $this->error('请输入新密码');
            }
            if (strlen($newPassword) < 6) {
                return $this->error('密码长度不能少于6位');
            }

            $user->password = password_hash($newPassword, PASSWORD_DEFAULT);
            $user->save();

            return $this->success(null, '密码修改成功');
        } catch (\Exception $e) {
            return $this->error('登录已过期', 401);
        }
    }

    private function generateToken($user)
    {
        $jwtSecret = env('JWT_SECRET');
        $jwtExpire = (int) env('JWT_EXPIRE', 7200);
        $payload = [
            'user_id' => $user->id,
            'username' => $user->username,
            'nickname' => $user->nickname,
            'exp' => time() + $jwtExpire
        ];
        return JWT::encode($payload, $jwtSecret, 'HS256');
    }
}
