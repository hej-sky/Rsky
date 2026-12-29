<script setup lang="ts">
import { onMounted, ref } from 'vue';

import { Page } from '@vben/common-ui';
import { IconifyIcon } from '@vben/icons';

import { Button, Card, Col, Modal, Row, Space, Tag, message } from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyModuleListPage' });

interface ModuleItem {
  author: string;
  code: string;
  description: string;
  icon: string;
  is_installed: number;
  is_system: number;
  name: string;
  status: number;
  version: string;
}

const list = ref<ModuleItem[]>([]);
const loading = ref(false);

async function loadData() {
  loading.value = true;
  try {
    list.value = await requestClient.get<ModuleItem[]>('/module/list');
  } finally {
    loading.value = false;
  }
}

async function handleSync() {
  try {
    await requestClient.post('/module/sync');
    message.success('模块同步成功');
    await loadData();
  } catch {
    // 错误提示由请求拦截器统一处理
  }
}

async function handleInstall(item: ModuleItem) {
  Modal.confirm({
    title: `安装模块「${item.name}」`,
    content: '确认安装该模块吗？安装后会自动刷新菜单。',
    okText: '确认安装',
    onOk: async () => {
      await requestClient.post(`/module/install/${item.code}`);
      await requestClient.post('/module/refreshAfterInstall');
      message.success('安装成功，请刷新页面查看新菜单');
      await loadData();
    },
  });
}

async function handleUninstall(item: ModuleItem) {
  Modal.confirm({
    title: `卸载模块「${item.name}」`,
    content: '卸载后相关菜单将被删除，数据可能被清除，确定继续吗？',
    okText: '确认卸载',
    okButtonProps: { danger: true },
    onOk: async () => {
      await requestClient.post(`/module/uninstall/${item.code}`);
      message.success('卸载成功');
      await loadData();
    },
  });
}

onMounted(loadData);
</script>

<template>
  <Page title="模块列表" description="管理系统插件与业务模块的安装状态">
    <template #extra>
      <Space>
        <Button @click="loadData">刷新</Button>
        <Button type="primary" @click="handleSync">同步模块</Button>
      </Space>
    </template>

    <Row :gutter="[16, 16]">
      <Col v-for="item in list" :key="item.code" :span="8" :xs="24" :sm="12" :lg="8">
        <Card :loading="loading" :bordered="false" class="h-full">
          <div class="mb-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                <IconifyIcon icon="ant-design:appstore-outlined" :size="18" />
              </div>
              <div>
                <div class="font-semibold">{{ item.name }}</div>
                <div class="text-xs text-muted-foreground">{{ item.code }} · v{{ item.version }}</div>
              </div>
            </div>
            <Tag :color="item.is_installed ? 'green' : 'default'">
              {{ item.is_installed ? '已安装' : '未安装' }}
            </Tag>
          </div>
          <div class="mb-4 min-h-[44px] text-sm text-muted-foreground">
            {{ item.description || '暂无模块描述' }}
          </div>
          <div class="flex items-center justify-between">
            <span class="text-xs text-muted-foreground">{{ item.author }}</span>
            <Space size="small">
              <Button
                v-if="item.is_installed && !item.is_system"
                danger
                size="small"
                @click="handleUninstall(item)"
              >
                卸载
              </Button>
              <Button size="small" type="primary" @click="handleInstall(item)">
                {{ item.is_installed ? '重新安装' : '安装' }}
              </Button>
            </Space>
          </div>
        </Card>
      </Col>
    </Row>
  </Page>
</template>
