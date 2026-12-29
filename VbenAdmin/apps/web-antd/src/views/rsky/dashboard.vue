<script setup lang="ts">
import { computed, onMounted, ref } from 'vue';

import { Page } from '@vben/common-ui';
import { IconifyIcon } from '@vben/icons';
import { useUserStore } from '@vben/stores';

import { Card, Col, Progress, Row, Spin, Tag } from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyDashboard' });

interface ModuleStat {
  count: number;
  installed: boolean;
  name: string;
}

interface DashboardStats {
  adminCount: number;
  modules: Record<string, ModuleStat>;
  userCount: number;
}

const loading = ref(false);
const stats = ref<DashboardStats>({
  adminCount: 0,
  modules: {},
  userCount: 0,
});
const userStore = useUserStore();

const modules = computed(() =>
  Object.entries(stats.value.modules || {}).map(([code, item]) => ({
    code,
    ...item,
  })),
);

const totalContent = computed(() =>
  modules.value.reduce((sum, item) => sum + (Number(item.count) || 0), 0),
);

const metricCards = computed(() => [
  {
    title: '管理员账号',
    value: stats.value.adminCount,
    icon: 'ant-design:team-outlined',
    color: '#7c3aed',
    desc: '系统后台管理员总数',
  },
  {
    title: '前台会员',
    value: stats.value.userCount,
    icon: 'ant-design:user-outlined',
    color: '#2563eb',
    desc: '已注册会员总数',
  },
  {
    title: '已安装模块',
    value: modules.value.filter((m) => m.installed).length,
    icon: 'ant-design:appstore-outlined',
    color: '#0891b2',
    desc: `共 ${modules.value.length} 个可用模块`,
  },
  {
    title: '模块数据总量',
    value: totalContent.value,
    icon: 'ant-design:database-outlined',
    color: '#db2777',
    desc: '各业务模块内容统计',
  },
]);

async function loadStats() {
  loading.value = true;
  try {
    stats.value = await requestClient.get<DashboardStats>('/dashboard/stats');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    loading.value = false;
  }
}

onMounted(loadStats);
</script>

<template>
  <Page title="仪表盘" description="RskyCMS 内容管理平台运行概览">
    <Spin :spinning="loading">
      <div class="mb-4 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 p-6 text-white">
        <div class="text-xl font-semibold">
          你好，{{ (userStore.userInfo as any)?.realName || '管理员' }} 👋
        </div>
        <div class="mt-2 text-sm opacity-90">
          欢迎使用全新 Vben Admin 风格后台，当前数据实时来自 RskyCMS 后端接口。
        </div>
      </div>

      <Row :gutter="[16, 16]">
        <Col v-for="card in metricCards" :key="card.title" :span="6" :xs="24" :sm="12" :lg="6">
          <Card class="h-full" :bordered="false">
            <div class="flex items-start justify-between">
              <div>
                <div class="text-sm text-muted-foreground">{{ card.title }}</div>
                <div class="mt-2 text-3xl font-bold">{{ card.value }}</div>
                <div class="mt-2 text-xs text-muted-foreground">{{ card.desc }}</div>
              </div>
              <div
                class="flex h-12 w-12 items-center justify-center rounded-xl text-white"
                :style="{ backgroundColor: card.color }"
              >
                <IconifyIcon :icon="card.icon" :size="22" />
              </div>
            </div>
          </Card>
        </Col>
      </Row>

      <Row :gutter="[16, 16]" class="mt-4">
        <Col :span="16" :xs="24" :lg="16">
          <Card title="模块数据分布" :bordered="false">
            <div v-if="!modules.length" class="py-10 text-center text-muted-foreground">
              暂无模块统计数据
            </div>
            <div v-for="item in modules" :key="item.code" class="mb-4">
              <div class="mb-1 flex items-center justify-between text-sm">
                <span>
                  {{ item.name }}
                  <Tag class="ml-2" :color="item.installed ? 'purple' : 'default'">
                    {{ item.installed ? '已安装' : '未安装' }}
                  </Tag>
                </span>
                <span class="font-semibold">{{ item.count }}</span>
              </div>
              <Progress
                :percent="
                  totalContent > 0 ? Math.round((item.count / totalContent) * 100) : 0
                "
                :show-info="false"
                stroke-color="#7c3aed"
              />
            </div>
          </Card>
        </Col>
        <Col :span="8" :xs="24" :lg="8">
          <Card title="快捷入口" :bordered="false">
            <div class="flex flex-col gap-3">
              <div class="rounded-lg border border-border p-3 text-sm">
                <div class="font-medium">内容管理</div>
                <div class="mt-1 text-xs text-muted-foreground">管理站点文章与分类</div>
              </div>
              <div class="rounded-lg border border-border p-3 text-sm">
                <div class="font-medium">系统管理</div>
                <div class="mt-1 text-xs text-muted-foreground">管理员、角色、菜单与配置</div>
              </div>
              <div class="rounded-lg border border-border p-3 text-sm">
                <div class="font-medium">模块管理</div>
                <div class="mt-1 text-xs text-muted-foreground">插件安装与模块配置</div>
              </div>
            </div>
          </Card>
        </Col>
      </Row>
    </Spin>
  </Page>
</template>
