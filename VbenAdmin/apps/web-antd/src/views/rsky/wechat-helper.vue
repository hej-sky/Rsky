<script setup lang="ts">
import { ref } from 'vue';

import { Page } from '@vben/common-ui';

import { Button, Card, Input, Space, Tag, message } from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyWechatHelperPage' });

const loading = ref(false);
const longUrl = ref('');
const result = ref('');

async function callApi(url: string, method: 'get' | 'post' = 'get', data?: any) {
  loading.value = true;
  try {
    const res = method === 'post'
      ? await requestClient.post(url, data)
      : await requestClient.get(url);
    result.value = JSON.stringify(res ?? {}, null, 2);
    message.success('执行成功');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <Page title="辅助工具" description="微信公众号接口健康检查、回调 IP 与短链接生成">
    <Card title="快捷操作" :bordered="false" class="mb-4">
      <Space wrap>
        <Button :loading="loading" type="primary" @click="callApi('/wechat/helper/checkHealth')">
          接口健康检查
        </Button>
        <Button :loading="loading" @click="callApi('/wechat/helper/callbackIp')">
          获取回调IP
        </Button>
        <Button :loading="loading" danger @click="callApi('/wechat/helper/clearQuota', 'post')">
          清空接口配额
        </Button>
      </Space>
    </Card>

    <Card title="生成短链接" :bordered="false" class="mb-4">
      <Space class="w-full">
        <Input v-model:value="longUrl" placeholder="请输入长链接" class="w-96" />
        <Button
          :loading="loading"
          type="primary"
          @click="callApi('/wechat/helper/createShortUrl', 'post', { long_url: longUrl })"
        >
          生成
        </Button>
      </Space>
    </Card>

    <Card title="执行结果" :bordered="false">
      <div v-if="!result" class="text-sm text-muted-foreground">
        <Tag color="purple">提示</Tag> 点击上方按钮查看返回结果
      </div>
      <pre v-else class="overflow-auto rounded bg-muted p-4 text-xs">{{ result }}</pre>
    </Card>
  </Page>
</template>
