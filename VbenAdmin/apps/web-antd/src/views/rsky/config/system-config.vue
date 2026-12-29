<script setup lang="ts">
import { onMounted, reactive, ref } from 'vue';

import { Page } from '@vben/common-ui';

import {
  Button,
  Card,
  Input,
  InputNumber,
  Select,
  Space,
  Tabs,
  message,
} from 'ant-design-vue';

import { requestClient } from '#/api/request';

defineOptions({ name: 'RskySystemConfigPage' });

const loading = ref(false);
const saving = ref(false);

const form = reactive({
  site_name: '',
  site_description: '',
  site_keywords: '',
  admin_email: '',
  icp: '',
  site_copyright: '',
  upload_type: 'local',
  upload_max_size: 10,
  upload_allow_ext: '',
  storage_access_key: '',
  storage_secret_key: '',
  storage_endpoint: '',
  storage_region: '',
  storage_bucket: '',
  storage_cdn_domain: '',
  storage_prefix: 'images/',
  qiniu_access_key: '',
  qiniu_secret_key: '',
  qiniu_bucket: '',
  qiniu_region: 'z0',
  qiniu_cdn_domain: '',
  qiniu_prefix: 'images/',
  frontend_domain: '',
});

const uploadTypeOptions = [
  { label: '本地存储', value: 'local' },
  { label: '阿里云 OSS', value: 'oss' },
  { label: '腾讯云 COS', value: 'cos' },
  { label: '七牛云', value: 'qiniu' },
  { label: '标准 S3 / 飞牛', value: 's3' },
];

const qiniuRegionOptions = [
  { label: '华东 (z0)', value: 'z0' },
  { label: '华北 (z1)', value: 'z1' },
  { label: '华南 (z2)', value: 'z2' },
  { label: '北美 (na0)', value: 'na0' },
  { label: '东南亚 (as0)', value: 'as0' },
];

async function loadConfig() {
  loading.value = true;
  try {
    const data = await requestClient.get<Array<{ key: string; value: any }>>(
      '/config/list',
    );
    if (Array.isArray(data)) {
      for (const item of data) {
        if (!item || !item.key || !(item.key in form)) continue;
        let value: any = item.value;
        if (item.key === 'upload_max_size') {
          value = parseInt(value, 10) || 10;
        }
        (form as any)[item.key] = value;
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
    const configs = Object.keys(form).map((key) => ({
      key,
      value: String((form as any)[key] ?? ''),
    }));
    await requestClient.post('/config/save', { group: 'cms', configs });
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
  <Page title="系统配置" description="站点基础信息、文件上传与前端访问设置">
    <template #extra>
      <Space>
        <Button @click="loadConfig">重新加载</Button>
        <Button :loading="saving" type="primary" @click="handleSave">保存配置</Button>
      </Space>
    </template>

    <Card :loading="loading" :bordered="false">
      <Tabs>
        <Tabs.TabPane key="basic" tab="基本设置">
          <div class="max-w-2xl space-y-4 pt-2">
            <div>
              <div class="mb-1 text-sm font-medium">站点名称</div>
              <Input v-model:value="form.site_name" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">站点描述</div>
              <Input.TextArea v-model:value="form.site_description" :rows="3" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">站点关键词</div>
              <Input v-model:value="form.site_keywords" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">管理员邮箱</div>
              <Input v-model:value="form.admin_email" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">备案号</div>
              <Input v-model:value="form.icp" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">版权信息</div>
              <Input v-model:value="form.site_copyright" />
            </div>
          </div>
        </Tabs.TabPane>

        <Tabs.TabPane key="upload" tab="上传设置">
          <div class="max-w-2xl space-y-4 pt-2">
            <div>
              <div class="mb-1 text-sm font-medium">存储驱动</div>
              <Select v-model:value="form.upload_type" :options="uploadTypeOptions" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">最大文件大小 (MB)</div>
              <InputNumber v-model:value="form.upload_max_size" :max="100" :min="1" />
            </div>
            <div>
              <div class="mb-1 text-sm font-medium">允许的文件类型</div>
              <Input v-model:value="form.upload_allow_ext" placeholder="jpg,jpeg,png,gif,bmp,webp" />
            </div>

            <template v-if="['oss', 'cos', 's3'].includes(form.upload_type)">
              <div class="border-t border-border pt-4 text-base font-semibold">S3 协议配置</div>
              <div>
                <div class="mb-1 text-sm font-medium">AccessKey</div>
                <Input v-model:value="form.storage_access_key" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">SecretKey</div>
                <Input.Password v-model:value="form.storage_secret_key" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">Endpoint</div>
                <Input v-model:value="form.storage_endpoint" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">Region</div>
                <Input v-model:value="form.storage_region" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">Bucket</div>
                <Input v-model:value="form.storage_bucket" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">访问域名 (CDN)</div>
                <Input v-model:value="form.storage_cdn_domain" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">存储前缀</div>
                <Input v-model:value="form.storage_prefix" />
              </div>
            </template>

            <template v-if="form.upload_type === 'qiniu'">
              <div class="border-t border-border pt-4 text-base font-semibold">七牛云配置</div>
              <div>
                <div class="mb-1 text-sm font-medium">AccessKey</div>
                <Input v-model:value="form.qiniu_access_key" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">SecretKey</div>
                <Input.Password v-model:value="form.qiniu_secret_key" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">存储桶</div>
                <Input v-model:value="form.qiniu_bucket" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">存储区域</div>
                <Select v-model:value="form.qiniu_region" :options="qiniuRegionOptions" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">访问域名 (CDN)</div>
                <Input v-model:value="form.qiniu_cdn_domain" />
              </div>
              <div>
                <div class="mb-1 text-sm font-medium">存储前缀</div>
                <Input v-model:value="form.qiniu_prefix" />
              </div>
            </template>
          </div>
        </Tabs.TabPane>

        <Tabs.TabPane key="frontend" tab="前端访问">
          <div class="max-w-2xl space-y-4 pt-2">
            <div>
              <div class="mb-1 text-sm font-medium">全局前端域名</div>
              <Input v-model:value="form.frontend_domain" placeholder="留空则使用当前访问域名" />
              <p class="mt-1 text-xs text-muted-foreground">
                留空时按「模块覆盖项 → 全局配置 → 环境变量 → 当前请求域名」顺序解析。
              </p>
            </div>
          </div>
        </Tabs.TabPane>
      </Tabs>
    </Card>
  </Page>
</template>
