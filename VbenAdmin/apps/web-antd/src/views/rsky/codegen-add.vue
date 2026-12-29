<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';

import { Page } from '@vben/common-ui';

import { Button, Card, Input, Space, Table, message } from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyCodegenAddPage' });

const route = useRoute();
const router = useRouter();
const editId = ref<number | null>(route.query.id ? Number(route.query.id) : null);
const saving = ref(false);
const fields = ref<any[]>([]);

const form = reactive({
  name_zh: '',
  name_en: '',
  description: '',
  icon: '',
  table_name: '',
  table_comment: '',
});

async function loadDetail() {
  if (!editId.value) return;
  try {
    const data = await requestClient.get<Record<string, any>>(
      `/codegen/detail/${editId.value}`,
    );
    Object.assign(form, data);
    fields.value = Array.isArray(data?.fields) ? data.fields : [];
  } catch {
    // 错误提示由请求拦截器统一处理
  }
}

async function handleSave() {
  saving.value = true;
  try {
    const payload = { ...form, fields: fields.value };
    if (editId.value) {
      await requestClient.post(`/codegen/edit/${editId.value}`, payload);
    } else {
      await requestClient.post('/codegen/add', payload);
    }
    message.success('保存成功');
    await router.push('/module/codegen/list');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    saving.value = false;
  }
}

onMounted(loadDetail);
</script>

<template>
  <Page title="添加生成配置" description="配置数据表并生成插件代码">
    <template #extra>
      <Space>
        <Button @click="router.back()">返回</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <Card title="基本信息" :bordered="false" class="mb-4">
      <div class="grid max-w-3xl gap-4 md:grid-cols-2">
        <div>
          <div class="mb-1 text-sm font-medium">插件中文名</div>
          <Input v-model:value="form.name_zh" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">插件英文名</div>
          <Input v-model:value="form.name_en" />
        </div>
        <div class="md:col-span-2">
          <div class="mb-1 text-sm font-medium">描述</div>
          <Input.TextArea v-model:value="form.description" :rows="3" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">图标</div>
          <Input v-model:value="form.icon" />
        </div>
        <div>
          <div class="mb-1 text-sm font-medium">数据表名</div>
          <Input v-model:value="form.table_name" />
        </div>
        <div class="md:col-span-2">
          <div class="mb-1 text-sm font-medium">表注释</div>
          <Input v-model:value="form.table_comment" />
        </div>
      </div>
    </Card>

    <Card title="字段定义" :bordered="false">
      <Table
        :columns="[
          { title: '字段名', dataIndex: 'field_name' },
          { title: '字段类型', dataIndex: 'field_type' },
          { title: '字段注释', dataIndex: 'field_comment' },
        ]"
        :data-source="fields"
        :pagination="false"
        row-key="field_name"
        size="small"
      />
    </Card>
  </Page>
</template>
