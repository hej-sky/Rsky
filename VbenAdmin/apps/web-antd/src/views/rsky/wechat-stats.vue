<script setup lang="ts">
import { ref } from 'vue';

import { Page } from '@vben/common-ui';

import { Button, Card, Col, DatePicker, Row, Space, Table, Tag, message } from 'ant-design-vue';
import dayjs from 'dayjs';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyWechatStatsPage' });

const beginDate = ref<any>(dayjs().subtract(7, 'day'));
const endDate = ref<any>(dayjs());
const loading = ref(false);
const userSummary = ref<any[]>([]);
const userCumulate = ref<any[]>([]);
const interfaceSummary = ref<any[]>([]);

function fmt(d: any) {
  return dayjs.isDayjs(d) ? d.format('YYYY-MM-DD') : String(d || '');
}

async function loadStats() {
  loading.value = true;
  try {
    const params = {
      begin_date: fmt(beginDate.value),
      end_date: fmt(endDate.value),
    };
    const [u, c, i] = await Promise.all([
      requestClient.get('/wechat/stats/userSummary', { params }).catch(() => []),
      requestClient.get('/wechat/stats/userCumulate', { params }).catch(() => []),
      requestClient.get('/wechat/stats/interfaceSummary', { params }).catch(() => []),
    ]);
    userSummary.value = Array.isArray(u) ? u : (u?.list ?? []);
    userCumulate.value = Array.isArray(c) ? c : (c?.list ?? []);
    interfaceSummary.value = Array.isArray(i) ? i : (i?.list ?? []);
  } catch {
    message.error('统计数据加载失败');
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <Page title="数据统计" description="微信公众号用户增长与接口调用统计">
    <template #extra>
      <Space>
        <DatePicker v-model:value="beginDate" />
        <DatePicker v-model:value="endDate" />
        <Button :loading="loading" type="primary" @click="loadStats">查询</Button>
      </Space>
    </template>

    <div class="grid gap-4 lg:grid-cols-2">
      <Card title="用户增减数据" :bordered="false">
        <Table
          :columns="[
            { title: '日期', dataIndex: 'ref_date' },
            { title: '新增关注', dataIndex: 'new_user' },
            { title: '取消关注', dataIndex: 'cancel_user' },
            { title: '净增', dataIndex: 'net_increase' },
          ]"
          :data-source="userSummary"
          :loading="loading"
          :pagination="false"
          row-key="ref_date"
          size="small"
        />
      </Card>
      <Card title="累计用户数据" :bordered="false">
        <Table
          :columns="[
            { title: '日期', dataIndex: 'ref_date' },
            { title: '累积用户', dataIndex: 'cumulate_user' },
          ]"
          :data-source="userCumulate"
          :loading="loading"
          :pagination="false"
          row-key="ref_date"
          size="small"
        />
      </Card>
      <Card title="接口调用统计" :bordered="false" class="lg:col-span-2">
        <Table
          :columns="[
            { title: '日期', dataIndex: 'ref_date' },
            { title: '调用次数', dataIndex: 'callback_count' },
            { title: '失败次数', dataIndex: 'fail_count' },
            { title: '平均耗时', dataIndex: 'time_cost' },
          ]"
          :data-source="interfaceSummary"
          :loading="loading"
          :pagination="false"
          row-key="ref_date"
          size="small"
        />
      </Card>
    </div>
    <div v-if="!userSummary.length && !loading" class="mt-4 text-center text-sm text-muted-foreground">
      <Tag color="purple">提示</Tag> 暂无统计数据，可能尚未开通微信统计接口或所选日期无数据
    </div>
  </Page>
</template>
