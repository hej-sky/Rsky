<script lang="ts" setup>
import type { Recordable, VbenFormSchema } from '@vben/common-ui';

import { computed, markRaw, useTemplateRef } from 'vue';

import { AuthenticationLogin, SliderCaptcha, z } from '@vben/common-ui';

import { message } from 'ant-design-vue';

import { getSliderTokenApi } from '#/api';
import { useAuthStore } from '#/store';

defineOptions({ name: 'Login' });

const authStore = useAuthStore();
const loginRef =
  useTemplateRef<InstanceType<typeof AuthenticationLogin>>('loginRef');

const formSchema = computed((): VbenFormSchema[] => [
  {
    component: 'VbenInput',
    componentProps: {
      placeholder: '请输入管理员账号 / 邮箱 / 手机号',
    },
    fieldName: 'username',
    label: '账号',
    rules: z.string().min(1, { message: '请输入账号' }),
  },
  {
    component: 'VbenInputPassword',
    componentProps: {
      placeholder: '请输入密码',
    },
    fieldName: 'password',
    label: '密码',
    rules: z.string().min(1, { message: '请输入密码' }),
  },
  {
    component: markRaw(SliderCaptcha),
    fieldName: 'captcha',
    rules: z.boolean().refine((value) => value, {
      message: '请拖动滑块完成验证',
    }),
  },
]);

async function resetSlider() {
  const formApi = loginRef.value?.getFormApi();
  formApi?.setFieldValue('captcha', false, false);
  formApi
    ?.getFieldComponentRef<InstanceType<typeof SliderCaptcha>>('captcha')
    ?.resume();
}

async function onSubmit(params: Recordable<any>) {
  try {
    // 拖动验证通过后向后端申请一次性凭证，与原有图形验证码共用登录校验
    const token = await getSliderTokenApi();
    if (!token) {
      message.error('验证凭证获取失败，请重试');
      await resetSlider();
      return;
    }
    await authStore.authLogin({ ...params, captcha: token });
  } catch {
    await resetSlider();
  }
}
</script>

<template>
  <AuthenticationLogin
    ref="loginRef"
    :form-schema="formSchema"
    :loading="authStore.loginLoading"
    :show-code-login="false"
    :show-forget-password="false"
    :show-qrcode-login="false"
    :show-register="false"
    :show-third-party-login="false"
    sub-title="RskyCMS 内容管理平台"
    title="欢迎登录 RskyCMS"
    @submit="onSubmit"
  />
</template>
