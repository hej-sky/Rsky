<script setup lang="ts">
import type { CrudField } from './types';

import { onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import {
  Button,
  Card,
  Input,
  InputNumber,
  Select,
  Space,
  Switch,
  Textarea,
  message,
} from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyModuleConfigPage' });

const props = defineProps<{
  configFields?: CrudField[];
  description?: string;
  getUrl: string;
  saveUrl: string;
  title: string;
}>();

const loading = ref(false);
const saving = ref(false);
const form = reactive<Record<string, any>>({});

const baseFields: CrudField[] = [
  { field: 'name', label: '模块名称', component: 'input' },
  { field: 'description', label: '模块描述', component: 'textarea' },
  { field: 'author', label: '作者', component: 'input' },
  { field: 'icon', label: '图标', component: 'input' },
  { field: 'sort', label: '排序', component: 'number' },
];

function getByPath(obj: Record<string, any>, path: string) {
  return path.split('.').reduce<any>((acc, key) => acc?.[key], obj);
}

function setByPath(obj: Record<string, any>, path: string, value: any) {
  const keys = path.split('.');
  let cur = obj;
  for (let i = 0; i < keys.length - 1; i++) {
    if (!cur[keys[i]] || typeof cur[keys[i]] !== 'object') cur[keys[i]] = {};
    cur = cur[keys[i]];
  }
  cur[keys[keys.length - 1]] = value;
}

async function loadConfig() {
  loading.value = true;
  try {
    const data = await requestClient.get<Record<string, any>>(props.getUrl);
    for (const key of Object.keys(form)) delete form[key];
    const fields = [...baseFields, ...(props.configFields ?? [])];
    for (const field of fields) {
      form[field.field] = getByPath(data ?? {}, field.field) ?? field.defaultValue ?? '';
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
    const payload: Record<string, any> = {};
    const config: Record<string, any> = {};
    for (const field of [...baseFields, ...(props.configFields ?? [])]) {
      const value = form[field.field];
      if (field.field.startsWith('config.')) {
        config[field.field.slice(7)] = value;
      } else if (['frontend_domain', 'detail_path', 'list_path'].includes(field.field)) {
        payload[field.field] = value;
        config[field.field] = value;
      } else {
        payload[field.field] = value;
      }
    }
    if (Object.keys(config).length) payload.config = config;
    await requestClient.post(props.saveUrl, payload);
    message.success('配置保存成功');
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    saving.value = false;
  }
}

onMounted(loadConfig);
</script>

<template>
  <Page :title="title" :description="description || '管理模块基础信息与配置项'">
    <template #extra>
      <Space>
        <Button @click="loadConfig">重新加载</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <div class="grid gap-4 lg:grid-cols-2">
      <Card title="基础信息" :loading="loading" :bordered="false">
        <div v-for="field in baseFields" :key="field.field" class="mb-4">
          <div class="mb-1 text-sm font-medium">{{ field.label }}</div>
          <Textarea
            v-if="field.component === 'textarea'"
            v-model:value="form[field.field]"
            :rows="3"
          />
          <InputNumber
            v-else-if="field.component === 'number'"
            v-model:value="form[field.field]"
            class="w-full"
          />
          <Input v-else v-model:value="form[field.field]" />
        </div>
      </Card>

      <Card title="模块配置项" :loading="loading" :bordered="false">
        <div v-if="!configFields?.length" class="py-8 text-center text-muted-foreground">
          该模块暂无额外配置项
        </div>
        <div v-for="field in configFields" :key="field.field" class="mb-4">
          <div class="mb-1 text-sm font-medium">{{ field.label }}</div>
          <Switch
            v-if="field.component === 'switch'"
            v-model:checked="form[field.field]"
          />
          <Select
            v-else-if="field.component === 'select'"
            v-model:value="form[field.field]"
            :options="field.options"
          />
          <InputNumber
            v-else-if="field.component === 'number'"
            v-model:value="form[field.field]"
            class="w-full"
          />
          <Textarea
            v-else-if="field.component === 'textarea'"
            v-model:value="form[field.field]"
            :rows="3"
          />
          <Input.Password
            v-else-if="field.component === 'password'"
            v-model:value="form[field.field]"
          />
          <Input v-else v-model:value="form[field.field]" />
        </div>
      </Card>
    </div>
  </Page>
</template>
