/**
 * RskyCMS 后端请求客户端
 * 对接 /api/admin/v1：统一成功码 200、Bearer JWT、CSRF 双重提交
 */
import type { RequestClientOptions } from '@vben/request';

import { useAppConfig } from '@vben/hooks';
import { i18n } from '@vben/locales';
import { preferences } from '@vben/preferences';
import {
  authenticateResponseInterceptor,
  defaultResponseInterceptor,
  errorMessageResponseInterceptor,
  RequestClient,
} from '@vben/request';
import { useAccessStore } from '@vben/stores';

import { message } from 'ant-design-vue';

import { useAuthStore } from '#/store';
import {
  extractCsrfFromHeaders,
  getCsrfToken,
  refreshCsrfToken,
  setCsrfToken,
} from '#/utils/csrf';

import { refreshTokenApi } from './core';

const { apiURL } = useAppConfig(import.meta.env, import.meta.env.PROD);

function createRequestClient(baseURL: string, options?: RequestClientOptions) {
  const client = new RequestClient({ ...options, baseURL });

  async function doReAuthenticate() {
    const accessStore = useAccessStore();
    const authStore = useAuthStore();
    accessStore.setAccessToken(null);
    setCsrfToken(null);
    if (
      preferences.app.loginExpiredMode === 'modal' &&
      accessStore.isAccessChecked
    ) {
      accessStore.setLoginExpired(true);
    } else {
      await authStore.logout();
    }
  }

  async function doRefreshToken() {
    const resp = await refreshTokenApi();
    return resp;
  }

  function formatToken(token: null | string) {
    return token ? `Bearer ${token}` : null;
  }

  client.addRequestInterceptor({
    fulfilled: async (config) => {
      const accessStore = useAccessStore();
      config.headers.Authorization = formatToken(accessStore.accessToken);
      config.headers['Accept-Language'] =
        i18n.global.locale.value || preferences.app.locale;
      const method = (config.method || 'get').toLowerCase();
      if (['post', 'put', 'delete', 'patch'].includes(method)) {
        const csrfToken = getCsrfToken();
        if (csrfToken) {
          config.headers['X-CSRF-Token'] = csrfToken;
        }
      }
      return config;
    },
  });

  // 提取后端 GET 响应中的 CSRF Token（Cookie / 响应头双重提交）
  client.addResponseInterceptor({
    fulfilled: (response) => {
      extractCsrfFromHeaders(response?.headers);
      return response;
    },
  });

  client.addResponseInterceptor(
    defaultResponseInterceptor({
      codeField: 'code',
      dataField: 'data',
      successCode: 200,
    }),
  );

  client.addResponseInterceptor(
    authenticateResponseInterceptor({
      client,
      doReAuthenticate,
      doRefreshToken,
      enableRefreshToken: false,
      formatToken,
    }),
  );

  client.addResponseInterceptor(
    errorMessageResponseInterceptor((msg: string, error) => {
      const responseData = error?.response?.data ?? {};
      const status = error?.response?.status;
      if (status === 419) {
        void refreshCsrfToken(baseURL, () => useAccessStore().accessToken);
        message.warning('页面验证已过期，请重试操作');
        return;
      }
      if (status === 403) {
        message.error(responseData?.message || '您没有访问该资源的权限');
        return;
      }
      // 后端业务错误（HTTP 200 + code != 200）优先展示 message
      const errorMessage =
        responseData?.message || responseData?.error || responseData?.msg || '';
      message.error(errorMessage || msg || '请求失败');
    }),
  );

  return client;
}

export const requestClient = createRequestClient(apiURL, {
  responseReturn: 'data',
});

export const baseRequestClient = new RequestClient({ baseURL: apiURL });
