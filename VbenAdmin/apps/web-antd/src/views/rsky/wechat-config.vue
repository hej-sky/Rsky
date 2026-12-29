<script setup lang="ts">
import { computed, onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import {
  Alert,
  Button,
  Card,
  Input,
  Select,
  Space,
  Switch,
  Tag,
  message,
} from 'ant-design-vue';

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

const serverUrl = computed(() => `${window.location.origin}/wechat/handle`);

async function copyServerUrl() {
  try {
    await navigator.clipboard.writeText(serverUrl.value);
    message.success('服务器地址已复制到剪贴板');
  } catch {
    message.error('复制失败，请手动复制');
  }
}

async function loadSettings() {
  loading.value = true;
  try {
    const data = await requestClient.get<Record<string, any>>('/wechat/settings');
    for (const key of Object.keys(form)) {
      if (data && key in data && data[key] !== undefined && data[key] !== null) {
        (form as any)[key] = String(data[key]);
      }
    }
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
    message.success('保存成功');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    saving.value = false;
  }
}

onMounted(loadSettings);
</script>

<template>
  <Page title="微信设置" description="配置微信公众号参数">
    <template #extra>
      <Space>
        <Button @click="loadSettings">重置</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <Card :loading="loading" :bordered="false" class="max-w-3xl">
      <div class="space-y-4">
        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="text-sm font-medium">启用微信公众号服务</div>
            <div class="text-xs text-muted-foreground">开启后，前端所有微信功能可用</div>
          </div>
          <Switch
            v-model:checked="form.wechat_service_enabled"
            checked-value="1"
            un-checked-value="0"
          />
        </div>
        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="text-sm font-medium">启用微信快捷登录</div>
            <div class="text-xs text-muted-foreground">开启后，前端登录页显示微信快捷登录按钮</div>
          </div>
          <Switch
            v-model:checked="form.wechat_login_enabled"
            checked-value="1"
            un-checked-value="0"
          />
        </div>
        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="text-sm font-medium">启用网页授权</div>
            <div class="text-xs text-muted-foreground">
              开启后，微信浏览器中自动进行网页授权获取用户信息
            </div>
          </div>
          <Switch
            v-model:checked="form.wechat_web_auth_enabled"
            checked-value="1"
            un-checked-value="0"
          />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">AppID</div>
          <Input v-model:value="form.wechat_appid" placeholder="请输入微信公众号AppID" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">AppSecret</div>
          <Input.Password
            v-model:value="form.wechat_appsecret"
            placeholder="请输入微信公众号AppSecret"
          />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">Token</div>
          <Input v-model:value="form.wechat_token" placeholder="请输入微信公众号Token" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">EncodingAESKey</div>
          <Input
            v-model:value="form.wechat_encoding_aes_key"
            placeholder="请输入EncodingAESKey"
          />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">网页授权Scope</div>
          <Select
            v-model:value="form.wechat_auth_scope"
            :options="[
              {
                label: 'snsapi_userinfo（弹出授权页面，可获取用户基本信息）',
                value: 'snsapi_userinfo',
              },
              {
                label: 'snsapi_base（静默授权，只能获取用户openid）',
                value: 'snsapi_base',
              },
            ]"
            class="w-80"
          />
          <div class="mt-1 text-xs text-muted-foreground">
            默认使用此scope进行微信授权登录
          </div>
        </div>

        <div class="border-t border-border pt-4">
          <div class="mb-2 text-sm font-semibold">微信公众号服务器配置</div>
          <div class="mb-2 text-xs text-muted-foreground">
            请在微信公众号后台 <strong>设置与开发 &gt; 基本配置 &gt; 服务器配置</strong> 中填写以下信息：
          </div>
          <ul class="list-disc space-y-1 pl-5 text-xs text-muted-foreground">
            <li class="flex flex-wrap items-center gap-2">
              <span><strong>服务器地址(URL)：</strong></span>
              <Tag>{{ serverUrl }}</Tag>
              <Button size="small" type="link" @click="copyServerUrl">复制</Button>
            </li>
            <li><strong>令牌(Token)：</strong>与上方Token保持一致</li>
            <li><strong>消息加解密密钥(EncodingAESKey)：</strong>与上方保持一致</li>
            <li><strong>消息加密方式：</strong>兼容模式或安全模式</li>
          </ul>
        </div>
      </div>
    </Card>

    <Alert
      class="mt-4 max-w-3xl"
      show-icon
      type="warning"
      message="授权方式说明"
      description="静默授权(snsapi_base)：用户无感知，只能获取openid；确认授权(snsapi_userinfo)：需用户点击同意，可获取用户昵称、头像等详细信息。可在上方「网页授权Scope」中切换，或在 .env 文件中配置 WECHAT_AUTH_SCOPE 变量。"
    />
  </Page>
</template>
