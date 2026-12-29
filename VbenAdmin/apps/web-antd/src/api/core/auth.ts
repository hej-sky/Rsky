import { requestClient } from '#/api/request';

export namespace AuthApi {
  /** 登录接口参数 */
  export interface LoginParams {
    captcha: string;
    password: string;
    username: string;
  }

  /** 登录接口返回值 */
  export interface LoginResult {
    token: string;
    user: {
      id: number;
      nickname?: string;
      username: string;
    };
  }
}

/**
 * 登录（对接 /api/admin/v1/auth/login）
 */
export async function loginApi(data: AuthApi.LoginParams) {
  return requestClient.post<AuthApi.LoginResult>('/auth/login', data);
}

/**
 * 退出登录
 */
export async function logoutApi() {
  return requestClient.post('/auth/logout');
}

/**
 * 获取图形验证码图片地址（带时间戳防缓存）
 */
export function getCaptchaUrl(): string {
  const base = import.meta.env.VITE_GLOB_API_URL || '/api/admin/v1';
  return `${base}/captcha?t=${Date.now()}`;
}

/**
 * 滑块验证通过后申请一次性登录凭证（对接 /captcha/slider）
 */
export async function getSliderTokenApi(): Promise<string> {
  const res = await requestClient.post<{ token: string }>('/captcha/slider');
  return res?.token || '';
}

/**
 * 无刷新令牌机制，保留接口以兼容旧调用
 */
export async function refreshTokenApi(): Promise<string> {
  return '';
}
