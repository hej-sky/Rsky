<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import { Button, Card, Input, Select, Space, Switch, message } from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyWechatConfigPage' });

const loading = ref(false);
const saving = ref(false);

const form = reactive({
  wechat_service_enabled: '0',
  wechat_login_enabled: '0',
  wechat_web_auth_enabled: '0',
  wechat_appid: '',
  wechat_appsecret: '',
  wechat_token: '',
  wechat_encoding_aes_key: '',
  wechat_auth_scope: 'snsapi_userinfo',
});

async function loadSettings() {
  loading.value = true;
  try {
    const data = await requestClient.get<Record<string, any>>('/wechat/settings');
    Object.assign(form, data);
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    loading.value = false;
  }
}

async function handleSave() {
  saving.value = true;
  try {
    await requestClient.post('/wechat/saveSettings', { ...form });
    message.success('微信配置保存成功');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    saving.value = false;
  }
}

onMounted(loadSettings);
</script>

<template>
  <Page title="微信配置" description="配置微信公众号服务、快捷登录与网页授权参数">
    <template #extra>
      <Space>
        <Button @click="loadSettings">重新加载</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <Card :loading="loading" :bordered="false" class="max-w-2xl">
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium">启用微信公众号服务</span>
          <Switch v-model:checked="form.wechat_service_enabled" checked-value="1" un-checked-value="0" />
        </div>
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium">启用微信快捷登录</span>
          <Switch v-model:checked="form.wechat_login_enabled" checked-value="1" un-checked-value="0" />
        </div>
        <div class="flex items-center justify-between">
          <span class="text-sm font-medium">启用网页授权</span>
          <Switch v-model:checked="form.wechat_web_auth_enabled" checked-value="1" un-checked-value="0" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">AppID</div>
          <Input v-model:value="form.wechat_appid" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">AppSecret</div>
          <Input.Password v-model:value="form.wechat_appsecret" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">Token</div>
          <Input v-model:value="form.wechat_token" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">EncodingAESKey</div>
          <Input v-model:value="form.wechat_encoding_aes_key" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">网页授权Scope</div>
          <Select
            v-model:value="form.wechat_auth_scope"
            :options="[
              { label: 'snsapi_base（静默授权）', value: 'snsapi_base' },
              { label: 'snsapi_userinfo（需用户同意）', value: 'snsapi_userinfo' },
            ]"
            class="w-64"
          />
        </div>
      </div>
    </Card>
  </Page>
</template>
