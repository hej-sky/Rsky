<script setup lang="ts">
import type { CrudField } from './types';

import { computed, onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import {
  Alert,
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

const props = withDefaults(
  defineProps<{
    configFields?: CrudField[];
    defaults?: Record<string, any>;
    description?: string;
    getUrl: string;
    notice?: string;
    previewPath?: string;
    saveUrl: string;
    showIcon?: boolean;
    title: string;
  }>(),
  { showIcon: true },
);

const loading = ref(false);
const saving = ref(false);
const globalFrontendDomain = ref('');
const form = reactive<Record<string, any>>({});

const baseFields = computed<CrudField[]>(() => {
  const fields: CrudField[] = [
    { component: 'input', field: 'name', label: '模块名称' },
    { component: 'textarea', field: 'description', label: '模块描述' },
    { component: 'input', field: 'author', label: '作者' },
  ];
  if (props.showIcon) {
    fields.push({ component: 'input', field: 'icon', label: '图标' });
  }
  fields.push({ component: 'number', field: 'sort', label: '排序' });
  return fields;
});

const domainFields = computed<CrudField[]>(() =>
  (props.configFields ?? []).filter((f) => f.field === 'frontend_domain'),
);
const extraFields = computed<CrudField[]>(() =>
  (props.configFields ?? []).filter((f) => f.field !== 'frontend_domain'),
);

const frontendDomainPlaceholder = computed(
  () =>
    `留空使用全局配置：${globalFrontendDomain.value || '（请到「系统配置 → 前端访问」设置）'}`,
);

const effectiveDomain = computed(() => {
  return (
    String(form.frontend_domain || '').trim() ||
    globalFrontendDomain.value.trim() ||
    window.location.origin
  );
});

const frontendBasePath = (import.meta.env.VITE_FRONTEND_BASE_PATH || '/')
  .replace(/^\/+/, '')
  .replace(/\/+$/, '');

const previewUrl = computed(() => {
  if (!props.previewPath) return '';
  const domain = effectiveDomain.value.replace(/\/+$/, '');
  const path = [frontendBasePath, props.previewPath.replace(/^\/+/, '')]
    .filter(Boolean)
    .join('/');
  return domain ? `${domain}/${path}` : `/${path}`;
});

function getByPath(obj: Record<string, any>, path: string) {
  return path.split('.').reduce<any>((acc, key) => acc?.[key], obj);
}

/**
 * 后端 getConfig 将 frontend_domain / detail_path / list_path 放在 data.config 中，
 * 而基础字段在 data 顶层；小程序凭证等在 data.config 中但表单路径已带 config. 前缀。
 * 与 /admin/ 一致：先取顶层，再取 config 子对象，最后用默认值。
 */
function resolveFieldValue(
  data: Record<string, any>,
  path: string,
  fallback: any,
) {
  for (const source of [data, data?.config ?? {}]) {
    const value = getByPath(source, path);
    if (value !== undefined && value !== null && value !== '') return value;
  }
  return fallback ?? '';
}

async function loadGlobalFrontendDomain() {
  try {
    const data = await requestClient.get<any>('/config/getValue', {
      params: { key: 'frontend_domain', group: 'cms' },
    });
    const value = data?.value ?? data;
    globalFrontendDomain.value = typeof value === 'string' ? value.trim() : '';
  } catch {
    globalFrontendDomain.value = '';
  }
}

async function loadConfig() {
  loading.value = true;
  try {
    const [data] = await Promise.all([
      requestClient.get<Record<string, any>>(props.getUrl),
      loadGlobalFrontendDomain(),
    ]);
    for (const key of Object.keys(form)) delete form[key];
    const fields = [...baseFields.value, ...(props.configFields ?? [])];
    for (const field of fields) {
      const fallback = props.defaults?.[field.field] ?? field.defaultValue;
      form[field.field] = resolveFieldValue(data ?? {}, field.field, fallback);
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
    for (const field of [...baseFields.value, ...(props.configFields ?? [])]) {
      const value = form[field.field];
      if (field.field.startsWith('config.')) {
        config[field.field.slice(7)] = value;
      } else {
        // 与 /admin/ 一致：frontend_domain / detail_path / list_path 通过顶层提交，
        // 后端 ModuleConfigTrait::saveConfig 会自动合并进 config 节点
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
        <Button @click="loadConfig">重置</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <div class="grid gap-4 lg:grid-cols-2">
      <Card title="基本信息" :loading="loading" :bordered="false">
        <template #extra><span class="text-xs text-muted-foreground">模块元信息</span></template>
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

      <Card v-if="extraFields.length" title="模块配置项" :loading="loading" :bordered="false">
        <div v-for="field in extraFields" :key="field.field" class="mb-4">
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

      <Card
        v-if="domainFields.length || previewPath || notice"
        title="前端访问配置"
        :loading="loading"
        :bordered="false"
      >
        <template v-if="domainFields.length || previewPath || notice">
          <div v-for="field in domainFields" :key="field.field" class="mb-4">
            <div class="mb-1 text-sm font-medium">{{ field.label }}</div>
            <Input
              v-model:value="form[field.field]"
              :placeholder="frontendDomainPlaceholder"
              allow-clear
            />
            <div class="mt-1 text-xs text-muted-foreground">
              留空则使用全局配置：<b>{{ globalFrontendDomain || '（未配置）' }}</b>
            </div>
          </div>

          <div v-if="previewPath" class="mb-4">
            <div class="mb-1 text-sm font-medium">预览</div>
            <Input :value="previewUrl" disabled placeholder="预览生成的完整URL" />
          </div>

          <Alert v-if="notice" :message="notice" show-icon type="warning" />
        </template>
        <div v-else class="py-8 text-center text-muted-foreground">
          该模块暂无额外配置项
        </div>
      </Card>
    </div>
  </Page>
</template>
