<script setup lang="ts">
import type { CrudConfig, CrudField, CrudOption } from './types';

import { computed, h, onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import {
  Button,
  Checkbox,
  DatePicker,
  Input,
  InputNumber,
  Modal,
  Popconfirm,
  Select,
  Space,
  Switch,
  Table,
  Tag,
  message,
} from 'ant-design-vue';
import dayjs from 'dayjs';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskyCrudPage' });

const props = withDefaults(defineProps<{ config: CrudConfig }>(), {});

const loading = ref(false);
const list = ref<Record<string, any>[]>([]);
const total = ref(0);
const current = ref(1);
const pageSize = ref(15);
const selectedRowKeys = ref<(number | string)[]>([]);
const searchForm = reactive<Record<string, any>>({});
const formVisible = ref(false);
const saving = ref(false);
const editingRecord = ref<Record<string, any> | null>(null);
const formState = reactive<Record<string, any>>({});

const rowKey = computed(() => props.config.rowKey || 'id');

const searchFields = ref<CrudField[]>([]);
const formFields = ref<CrudField[]>([]);

const listUrl = computed(
  () => props.config.listUrl || `${props.config.endpoint}/list`,
);
const addUrl = computed(
  () => props.config.addUrl || `${props.config.endpoint}/add`,
);
const editUrl = computed(
  () => props.config.editUrl || `${props.config.endpoint}/edit/:id`,
);
const deleteUrl = computed(
  () => props.config.deleteUrl || `${props.config.endpoint}/delete/:id`,
);
const batchDeleteUrl = computed(
  () => props.config.batchDeleteUrl || `${props.config.endpoint}/batchDelete`,
);

const tableColumns = computed(() => {
  const cols: any[] = props.config.columns.map((col) => ({
    title: col.title,
    dataIndex: col.dataIndex,
    key: col.key || col.dataIndex,
    width: col.width,
    ellipsis: col.ellipsis,
    sorter: col.sorter,
    customRender: ({ record }: any) => {
      const value = record[col.dataIndex];
      if (col.render) return col.render(value, record);
      if (['status', 'ischeck', 'display'].includes(col.dataIndex)) {
        return renderStatus(value);
      }
      if (/time|date/i.test(col.dataIndex)) {
        return renderTime(value);
      }
      return value ?? '-';
    },
  }));
  if (props.config.showDelete !== false || props.config.showAdd !== false || props.config.extraActions) {
    cols.push({
      title: '操作',
      key: '__action',
      width: 180,
      fixed: 'right',
      customRender: ({ record }: any) => {
        const actions: any[] = [];
        if (props.config.showAdd !== false) {
          actions.push(
            h(Button, { size: 'small', type: 'link', onClick: () => openEdit(record) }, () => '编辑'),
          );
        }
        if (props.config.showDelete !== false) {
          actions.push(
            h(
              Popconfirm,
              { title: '确认删除这条记录吗？', onConfirm: () => handleDelete(record) },
              { default: () => h(Button, { danger: true, size: 'small', type: 'link' }, () => '删除') },
            ),
          );
        }
        if (props.config.extraActions) {
          actions.push(...props.config.extraActions(record, loadData));
        }
        return h(Space, { size: 'small' }, () => actions);
      },
    });
  }
  return cols;
});

function renderStatus(value: any) {
  const num = Number(value);
  if (num === 1) return h(Tag, { color: 'green' }, () => '启用');
  if (num === 0) return h(Tag, { color: 'red' }, () => '禁用');
  return h(Tag, {}, () => value ?? '-');
}

function renderTime(value: any) {
  if (!value) return '-';
  return String(value).slice(0, 19).replace('T', ' ');
}

function renderBool(value: any) {
  return Number(value) === 1
    ? h(Tag, { color: 'blue' }, () => '是')
    : h(Tag, {}, () => '否');
}

/** 兼容三类后端返回：分页对象 {list,total}、平铺数组、树形数组（含 children） */
function normalizeListResponse(raw: any): { list: any[]; total: number } {
  let rows: any[] = [];
  let count = 0;
  if (Array.isArray(raw)) {
    rows = raw;
  } else if (raw && typeof raw === 'object') {
    const candidate = raw.list ?? raw.items ?? raw.data ?? raw.rows;
    if (Array.isArray(candidate)) {
      rows = candidate;
    } else if (Array.isArray(raw.wechat_list) || Array.isArray(raw.local_list)) {
      rows = [...(raw.wechat_list ?? []), ...(raw.local_list ?? [])];
      count = Number(raw.wechat_total ?? 0) + Number(raw.local_total ?? 0);
    }
    count = count || Number(raw.total ?? raw.count ?? 0);
  }
  // 树形接口（如 /nav/tree、/category/tree）展开子节点，保证所有记录可见
  const flat: any[] = [];
  const flatten = (items: any[]) => {
    for (const item of items) {
      if (!item || typeof item !== 'object') continue;
      flat.push(item);
      if (Array.isArray(item.children) && item.children.length) {
        flatten(item.children);
      }
    }
  };
  flatten(rows);
  return { list: flat, total: count || flat.length };
}

function resetSearch() {
  for (const field of searchFields.value) {
    searchForm[field.field] = field.defaultValue ?? undefined;
  }
  current.value = 1;
  void loadData();
}

async function loadData() {
  loading.value = true;
  try {
    const params: Record<string, any> = {
      page: current.value,
      limit: pageSize.value,
      ...props.config.fixedParams,
    };
    for (const field of searchFields.value) {
      const val = searchForm[field.field];
      if (val !== undefined && val !== null && val !== '') {
        params[field.field] = val;
      }
    }
    const raw = await requestClient.get(listUrl.value, { params });
    const parsed = props.config.transformList
      ? props.config.transformList(raw)
      : normalizeListResponse(raw);
    list.value = Array.isArray(parsed.list) ? parsed.list : [];
    total.value = parsed.total;
  } catch {
    list.value = [];
    total.value = 0;
  } finally {
    loading.value = false;
  }
}

function openCreate() {
  editingRecord.value = null;
  for (const key of Object.keys(formState)) delete formState[key];
  for (const field of formFields.value) {
    formState[field.field] = field.defaultValue ?? undefined;
  }
  formVisible.value = true;
}

function openEdit(record: Record<string, any>) {
  editingRecord.value = record;
  for (const key of Object.keys(formState)) delete formState[key];
  for (const field of formFields.value) {
    formState[field.field] = record[field.field] ?? field.defaultValue ?? undefined;
  }
  formVisible.value = true;
}

function normalizeValue(field: CrudField, value: any) {
  if (dayjs.isDayjs(value)) {
    return value.format(
      field.props?.format || 'YYYY-MM-DD HH:mm:ss',
    );
  }
  return value;
}

async function handleSubmit() {
  const values: Record<string, any> = {};
  for (const field of formFields.value) {
    values[field.field] = normalizeValue(field, formState[field.field]);
  }
  const payload = props.config.beforeSubmit
    ? props.config.beforeSubmit(values, !!editingRecord.value)
    : values;
  saving.value = true;
  try {
    const url = editingRecord.value
      ? props.config.idInBody
        ? editUrl.value
        : editUrl.value.replace(':id', String(editingRecord.value[rowKey.value]))
      : addUrl.value;
    if (editingRecord.value && props.config.idInBody) {
      payload[rowKey.value] = editingRecord.value[rowKey.value];
    }
    await requestClient.post(url, payload);
    message.success(editingRecord.value ? '保存成功' : '添加成功');
    formVisible.value = false;
    await loadData();
  } catch {
    // 错误提示由请求拦截器统一处理
  } finally {
    saving.value = false;
  }
}

async function handleDelete(record: Record<string, any>) {
  try {
    const url = props.config.idInBody
      ? deleteUrl.value
      : deleteUrl.value.replace(':id', String(record[rowKey.value]));
    await requestClient.post(
      url,
      props.config.idInBody ? { [rowKey.value]: record[rowKey.value] } : {},
    );
    message.success('删除成功');
    await loadData();
  } catch {
    // 错误提示由请求拦截器统一处理
  }
}

async function handleBatchDelete() {
  if (!selectedRowKeys.value.length) return;
  try {
    await requestClient.post(batchDeleteUrl.value, {
      ids: selectedRowKeys.value,
    });
    message.success('批量删除成功');
    selectedRowKeys.value = [];
    await loadData();
  } catch {
    // 错误提示由请求拦截器统一处理
  }
}

function handleTableChange(pag: any, _filters: any, _sorter: any) {
  current.value = pag.current || 1;
  pageSize.value = pag.pageSize || 15;
  void loadData();
}

async function loadDynamicOptions() {
  const fields = [...formFields.value, ...searchFields.value];
  const urls = new Set(fields.filter((f) => f.optionsUrl).map((f) => f.optionsUrl));
  const cache = new Map<string, CrudOption[]>();
  for (const url of urls) {
    if (!url) continue;
    try {
      const raw = await requestClient.get(url);
      let arr: any[] = Array.isArray(raw) ? raw : (raw?.list ?? raw?.data ?? []);
      if (!Array.isArray(arr) && raw && typeof raw === 'object') {
        arr = Object.entries(raw).map(([value, label]) => ({ value, label }));
      }
      cache.set(url, Array.isArray(arr) ? arr : []);
    } catch {
      cache.set(url, []);
    }
  }
  for (const field of fields) {
    if (!field.optionsUrl) continue;
    const arr = cache.get(field.optionsUrl) ?? [];
    const labelKey = field.optionsLabel || 'name';
    const valueKey = field.optionsValue || 'id';
    field.options = arr.map((item) => {
      if (typeof item === 'string' || typeof item === 'number') {
        return { label: String(item), value: item };
      }
      return {
        label: String(item[labelKey] ?? item.title ?? item.id ?? ''),
        value: item[valueKey],
      };
    });
  }
}

onMounted(async () => {
  formFields.value = (props.config.formFields ?? props.config.columns).map((f) => ({ ...f }));
  searchFields.value = (props.config.searchFields ?? []).map((f) => ({ ...f }));
  await loadDynamicOptions();
  resetSearch();
});

defineExpose({ loadData, openCreate, openEdit, renderStatus, renderTime, renderBool });
</script>

<template>
  <Page :title="config.title" :description="config.description">
    <template #extra>
      <Space>
        <Button v-if="config.showAdd !== false" type="primary" @click="openCreate">
          {{ config.addText || '新增' }}
        </Button>
        <Popconfirm
          v-if="config.rowSelection && selectedRowKeys.length"
          title="确认删除选中的记录吗？"
          @confirm="handleBatchDelete"
        >
          <Button danger>批量删除 ({{ selectedRowKeys.length }})</Button>
        </Popconfirm>
        <Button @click="loadData">刷新</Button>
      </Space>
    </template>

    <div class="mb-4 rounded-lg bg-card p-4">
      <div class="flex flex-wrap items-center gap-3">
        <template v-for="field in searchFields" :key="field.field">
          <div class="flex items-center gap-2">
            <span class="text-sm text-muted-foreground">{{ field.label }}</span>
            <Select
              v-if="field.component === 'select'"
              v-model:value="searchForm[field.field]"
              :options="field.options"
              :placeholder="field.placeholder || `请选择${field.label}`"
              allow-clear
              class="w-40"
            />
            <DatePicker
              v-else-if="field.component === 'date'"
              v-model:value="searchForm[field.field]"
              class="w-44"
            />
            <Input
              v-else
              v-model:value="searchForm[field.field]"
              :placeholder="field.placeholder || `请输入${field.label}`"
              allow-clear
              class="w-44"
              @press-enter="resetSearch"
            />
          </div>
        </template>
        <Button type="primary" @click="resetSearch">查询</Button>
        <Button @click="resetSearch">重置</Button>
      </div>
    </div>

    <div class="rounded-lg bg-card p-4">
      <Table
        :columns="tableColumns"
        :data-source="list"
        :loading="loading"
        :pagination="{
          current,
          pageSize,
          total,
          showSizeChanger: true,
          showTotal: (t: number) => `共 ${t} 条`,
        }"
        :row-key="rowKey"
        :row-selection="
          config.rowSelection
            ? { selectedRowKeys, onChange: (keys: any[]) => (selectedRowKeys = keys) }
            : undefined
        "
        :scroll="{ x: 'max-content' }"
        size="middle"
        @change="handleTableChange"
      />
    </div>

    <Modal
      v-model:open="formVisible"
      :confirm-loading="saving"
      :title="editingRecord ? `编辑${config.title}` : `新增${config.title}`"
      :width="config.modalWidth || 640"
      destroy-on-close
      @ok="handleSubmit"
    >
      <div class="py-2">
        <div v-for="field in formFields" :key="field.field" class="mb-4">
          <div class="mb-1 text-sm font-medium">
            {{ field.label }}
            <span v-if="field.required" class="text-red-500">*</span>
          </div>
          <Select
            v-if="field.component === 'select'"
            v-model:value="formState[field.field]"
            :options="field.options"
            :placeholder="field.placeholder || `请选择${field.label}`"
            v-bind="field.props"
          />
          <Switch
            v-else-if="field.component === 'switch'"
            v-model:checked="formState[field.field]"
            :checked-value="1"
            :un-checked-value="0"
            v-bind="field.props"
          />
          <InputNumber
            v-else-if="field.component === 'number'"
            v-model:value="formState[field.field]"
            :placeholder="field.placeholder || `请输入${field.label}`"
            class="w-full"
            v-bind="field.props"
          />
          <DatePicker
            v-else-if="field.component === 'date'"
            v-model:value="formState[field.field]"
            class="w-full"
            v-bind="field.props"
          />
          <Input.TextArea
            v-else-if="field.component === 'textarea'"
            v-model:value="formState[field.field]"
            :placeholder="field.placeholder || `请输入${field.label}`"
            :rows="3"
            v-bind="field.props"
          />
          <Checkbox
            v-else-if="field.component === 'checkbox'"
            v-model:checked="formState[field.field]"
            v-bind="field.props"
          >
            {{ field.label }}
          </Checkbox>
          <Input.Password
            v-else-if="field.component === 'password'"
            v-model:value="formState[field.field]"
            :placeholder="field.placeholder || `请输入${field.label}`"
            v-bind="field.props"
          />
          <Input
            v-else
            v-model:value="formState[field.field]"
            :placeholder="field.placeholder || `请输入${field.label}`"
            v-bind="field.props"
          />
        </div>
      </div>
    </Modal>
  </Page>
</template>
