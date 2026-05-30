<?php

namespace app\modules\codegen\generator;

class FrontendGenerator
{
    public function generate(array $config, array $fields): array
    {
        $nameEn = $config['name_en'];
        $nameZh = $config['name_zh'];

        $listVue = $this->generateListVue($nameEn, $nameZh, $fields);
        $addVue = $this->generateAddVue($nameEn, $nameZh, $fields);
        $siteListVue = $this->generateSiteListVue($nameEn, $nameZh, $fields);
        $siteDetailVue = $this->generateSiteDetailVue($nameEn, $nameZh, $fields);

        return [
            'list_vue' => $listVue,
            'add_vue' => $addVue,
            'site_list_vue' => $siteListVue,
            'site_detail_vue' => $siteDetailVue,
        ];
    }

    protected function generateListVue(string $nameEn, string $nameZh, array $fields): string
    {
        $pascalName = $this->toPascalCase($nameEn);
        $apiUrl = "/{$nameEn}";

        $searchArea = $this->buildSearchArea($nameZh, $fields);
        $tableColumns = $this->buildTableColumns($fields);
        $searchFieldsDef = $this->buildSearchFieldsDefinition($fields);

        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        return <<<VUE
<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">{$nameZh}管理</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增{$nameZh}
          </el-button>
        </div>
      </template>

      <div class="search-area">
        <el-input v-model="queryForm.keyword" placeholder="关键词搜索" clearable style="width: 200px;" />
{$searchArea}
        <el-button type="primary" @click="loadData">搜索</el-button>
        <el-button @click="resetFilter">重置</el-button>
      </div>

      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
{$tableColumns}
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination-container">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :page-sizes="[10, 20, 50, 100]"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          @size-change="handleSizeChange"
          @current-change="handleCurrentChange"
        />
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
{$marker}
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import { useListPage } from '@/composables/useListPage'
import request from '@/utils/request'

const router = useRouter()

const {
  tableData,
  total,
  loading,
  queryForm,
  loadData,
  resetFilter,
  handleDelete,
  handleSizeChange,
  handleCurrentChange,
} = useListPage({
  apiUrl: '{$apiUrl}',
  searchFields: [{$searchFieldsDef}],
})

const handleAdd = () => {
  router.push('/module/{$nameEn}/add')
}

const handleEdit = (row: any) => {
  router.push('/module/{$nameEn}/add/' + row.id)
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-area {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.search-area {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 20px;
  align-items: center;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>
VUE;
    }

    protected function buildSearchArea(string $nameZh, array $fields): string
    {
        $lines = [];
        foreach ($fields as $field) {
            if (empty($field['is_searchable'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';

            if ($formType === 'select' || $formType === 'radio') {
                $options = $field['form_options'] ?? [];
                $optionsStr = $this->buildOptionsString($options);
                $lines[] = "        <el-select v-model=\"queryForm.{$fieldName}\" placeholder=\"{$fieldComment}\" clearable style=\"width: 140px\">";
                $lines[] = "          <el-option v-for=\"item in [{$optionsStr}]\" :key=\"item.value\" :label=\"item.label\" :value=\"item.value\" />";
                $lines[] = "        </el-select>";
            } elseif ($formType === 'date') {
                $lines[] = "        <el-date-picker v-model=\"queryForm.{$fieldName}\" type=\"date\" placeholder=\"{$fieldComment}\" value-format=\"YYYY-MM-DD\" style=\"width: 160px\" />";
            } elseif ($formType === 'datetime') {
                $lines[] = "        <el-date-picker v-model=\"queryForm.{$fieldName}\" type=\"datetime\" placeholder=\"{$fieldComment}\" value-format=\"YYYY-MM-DD HH:mm:ss\" style=\"width: 200px\" />";
            } else {
                $lines[] = "        <el-input v-model=\"queryForm.{$fieldName}\" placeholder=\"{$fieldComment}\" clearable style=\"width: 160px\" />";
            }
        }

        return implode("\n", $lines);
    }

    protected function buildTableColumns(array $fields): string
    {
        $lines = [];
        $lines[] = "        <el-table-column prop=\"id\" label=\"ID\" width=\"80\" align=\"center\" />";

        foreach ($fields as $field) {
            if (empty($field['is_list_column'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $listWidth = $field['list_width'] ?? '';
            $formType = $field['form_type'] ?? 'text';

            if ($fieldName === 'id') {
                continue;
            }

            $widthAttr = $listWidth ? " width=\"{$listWidth}\"" : ' min-width="150"';
            $alignAttr = ' align="center"';

            if (in_array($formType, ['image'])) {
                $lines[] = "        <el-table-column prop=\"{$fieldName}\" label=\"{$fieldComment}\"{$widthAttr}{$alignAttr}>";
                $lines[] = "          <template #default=\"{ row }\">";
                $lines[] = "            <el-image v-if=\"row.{$fieldName}\" :src=\"row.{$fieldName}\" style=\"width: 60px; height: 60px\" fit=\"cover\" />";
                $lines[] = "            <span v-else>-</span>";
                $lines[] = "          </template>";
                $lines[] = "        </el-table-column>";
            } elseif (in_array($formType, ['select', 'radio'])) {
                $options = $field['form_options'] ?? [];
                if (!empty($options)) {
                    $optionsMap = [];
                    foreach ($options as $opt) {
                        $val = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                        $label = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                        $optionsMap[] = "'{$val}': '{$label}'";
                    }
                    $mapStr = '{ ' . implode(', ', $optionsMap) . ' }';
                    $lines[] = "        <el-table-column prop=\"{$fieldName}\" label=\"{$fieldComment}\"{$widthAttr}{$alignAttr}>";
                    $lines[] = "          <template #default=\"{ row }\">";
                    $lines[] = "            {{ {$mapStr}[row.{$fieldName}] || row.{$fieldName} }}";
                    $lines[] = "          </template>";
                    $lines[] = "        </el-table-column>";
                } else {
                    $lines[] = "        <el-table-column prop=\"{$fieldName}\" label=\"{$fieldComment}\"{$widthAttr}{$alignAttr} />";
                }
            } elseif ($formType === 'textarea') {
                $lines[] = "        <el-table-column prop=\"{$fieldName}\" label=\"{$fieldComment}\"{$widthAttr} show-overflow-tooltip />";
            } else {
                $lines[] = "        <el-table-column prop=\"{$fieldName}\" label=\"{$fieldComment}\"{$widthAttr}{$alignAttr} />";
            }
        }

        $lines[] = "        <el-table-column prop=\"create_time\" label=\"创建时间\" width=\"180\" align=\"center\" />";

        return implode("\n", $lines);
    }

    protected function buildSearchFieldsDefinition(array $fields): string
    {
        $items = [];
        foreach ($fields as $field) {
            if (empty($field['is_searchable'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';

            if (in_array($formType, ['select', 'radio'])) {
                $items[] = "{ key: '{$fieldName}', label: '{$fieldComment}', type: 'select' }";
            } elseif ($formType === 'date') {
                $items[] = "{ key: '{$fieldName}', label: '{$fieldComment}', type: 'date' }";
            } elseif ($formType === 'datetime') {
                $items[] = "{ key: '{$fieldName}', label: '{$fieldComment}', type: 'date' }";
            } else {
                $items[] = "{ key: '{$fieldName}', label: '{$fieldComment}', type: 'input' }";
            }
        }

        return implode(', ', $items);
    }

    protected function generateAddVue(string $nameEn, string $nameZh, array $fields): string
    {
        $pascalName = $this->toPascalCase($nameEn);
        $apiUrl = "/{$nameEn}";

        $formItems = $this->buildFormItems($nameZh, $fields);
        $defaultForm = $this->buildDefaultForm($fields);
        $importUploadImage = false;
        $importUploadFile = false;

        foreach ($fields as $field) {
            $formType = $field['form_type'] ?? 'text';
            if ($formType === 'image') {
                $importUploadImage = true;
            }
            if (in_array($formType, ['file', 'other'])) {
                $importUploadFile = true;
            }
        }

        $importLines = [];
        $importLines[] = "import { useFormPage } from '@/composables/useFormPage'";
        if ($importUploadImage) {
            $importLines[] = "import UploadImage from '@/components/UploadImage.vue'";
        }
        if ($importUploadFile) {
            $importLines[] = "import UploadFile from '@/components/UploadFile.vue'";
        }
        $importStr = implode("\n", $importLines);

        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        return <<<VUE
<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span class="card-title">{{ isEdit ? '编辑{$nameZh}' : '新增{$nameZh}' }}</span>
        </div>
      </template>

      <el-form :model="form" :rules="rules" ref="formRef" label-width="120px" style="max-width: 600px;">
{$formItems}
        <el-form-item>
          <el-button type="primary" @click="handleSubmit" :loading="loading">提交</el-button>
          <el-button @click="router.back()">返回</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
{$marker}
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import type { FormInstance, FormRules } from 'element-plus'
{$importStr}
import request from '@/utils/request'

const router = useRouter()
const formRef = ref<FormInstance>()
const loading = ref(false)
const isEdit = ref(false)
const editId = ref<number | null>(null)

const defaultForm: Record<string, any> = {
{$defaultForm}
}

const form = ref<Record<string, any>>({ ...defaultForm })

const rules: FormRules = {
{$this->buildFormRules($fields)}
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      loading.value = true
      try {
        let res
        if (isEdit.value && editId.value !== null) {
          res = await request.post('{$apiUrl}/edit/' + editId.value, form.value)
        } else {
          res = await request.post('{$apiUrl}/add', form.value)
        }
        if (res.code === 200) {
          ElMessage.success(res.message || (isEdit.value ? '编辑成功' : '新增成功'))
          router.back()
        }
      } finally {
        loading.value = false
      }
    }
  })
}

// 检查是否编辑模式
const route = useRoute()
const routeId = route.params.id
if (routeId) {
  editId.value = Number(routeId)
  isEdit.value = true
  // 加载详情
  request.get('{$apiUrl}/detail/' + editId.value).then((res: any) => {
    if (res.code === 200) {
      form.value = { ...defaultForm, ...res.data }
    }
  })
}
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}
</style>
VUE;
    }

    protected function buildFormItems(string $nameZh, array $fields): string
    {
        $lines = [];

        foreach ($fields as $field) {
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';
            $isRequired = !empty($field['is_required']);
            $options = $field['form_options'] ?? [];

            $requiredProp = $isRequired ? " prop=\"{$fieldName}\"" : '';

            switch ($formType) {
                case 'textarea':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-input v-model=\"form.{$fieldName}\" type=\"textarea\" :rows=\"3\" placeholder=\"请输入{$fieldComment}\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'number':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-input-number v-model=\"form.{$fieldName}\" :min=\"0\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'date':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-date-picker v-model=\"form.{$fieldName}\" type=\"date\" placeholder=\"请选择{$fieldComment}\" value-format=\"YYYY-MM-DD\" style=\"width: 100%\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'datetime':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-date-picker v-model=\"form.{$fieldName}\" type=\"datetime\" placeholder=\"请选择{$fieldComment}\" value-format=\"YYYY-MM-DD HH:mm:ss\" style=\"width: 100%\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'select':
                    $optionsStr = $this->buildOptionsString($options);
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-select v-model=\"form.{$fieldName}\" placeholder=\"请选择{$fieldComment}\" style=\"width: 100%\">";
                    $lines[] = "            <el-option v-for=\"item in [{$optionsStr}]\" :key=\"item.value\" :label=\"item.label\" :value=\"item.value\" />";
                    $lines[] = "          </el-select>";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'radio':
                    $optionsStr = $this->buildOptionsString($options);
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-radio-group v-model=\"form.{$fieldName}\">";
                    $lines[] = "            <el-radio v-for=\"item in [{$optionsStr}]\" :key=\"item.value\" :value=\"item.value\">{{ item.label }}</el-radio>";
                    $lines[] = "          </el-radio-group>";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'checkbox':
                    $optionsStr = $this->buildOptionsString($options);
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-checkbox-group v-model=\"form.{$fieldName}\">";
                    $lines[] = "            <el-checkbox v-for=\"item in [{$optionsStr}]\" :key=\"item.value\" :label=\"item.label\" :value=\"item.value\" />";
                    $lines[] = "          </el-checkbox-group>";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'image':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <UploadImage v-model=\"form.{$fieldName}\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'file':
                case 'other':
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <UploadFile v-model=\"form.{$fieldName}\" />";
                    $lines[] = "        </el-form-item>";
                    break;

                case 'text':
                default:
                    $lines[] = "        <el-form-item label=\"{$fieldComment}\"{$requiredProp}>";
                    $lines[] = "          <el-input v-model=\"form.{$fieldName}\" placeholder=\"请输入{$fieldComment}\" />";
                    $lines[] = "        </el-form-item>";
                    break;
            }
        }

        return implode("\n", $lines);
    }

    protected function buildDefaultForm(array $fields): string
    {
        $lines = [];
        foreach ($fields as $field) {
            $fieldName = $field['field_name'];
            $formType = $field['form_type'] ?? 'text';
            $default = $field['field_default'] ?? '';

            if ($formType === 'checkbox') {
                $defaultValue = '[]';
            } elseif ($formType === 'number') {
                $defaultValue = is_numeric($default) ? $default : '0';
            } elseif ($default !== '') {
                $defaultValue = "'{$default}'";
            } else {
                $defaultValue = "''";
            }

            $lines[] = "  {$fieldName}: {$defaultValue},";
        }

        return implode("\n", $lines);
    }

    protected function buildFormRules(array $fields): string
    {
        $lines = [];
        foreach ($fields as $field) {
            if (empty($field['is_required'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';

            if (in_array($formType, ['select', 'radio', 'checkbox', 'date', 'datetime'])) {
                $lines[] = "  {$fieldName}: [{ required: true, message: '请选择{$fieldComment}', trigger: 'change' }],";
            } else {
                $lines[] = "  {$fieldName}: [{ required: true, message: '请输入{$fieldComment}', trigger: 'blur' }],";
            }
        }

        if (empty($lines)) {
            return '';
        }

        return implode("\n", $lines);
    }

    protected function buildOptionsString(array $options): string
    {
        if (empty($options)) {
            return '';
        }

        $items = [];
        foreach ($options as $opt) {
            if (is_array($opt)) {
                $value = $opt['value'] ?? '';
                $label = $opt['label'] ?? $value;
                $items[] = "{ value: '{$value}', label: '{$label}' }";
            } else {
                $items[] = "{ value: '{$opt}', label: '{$opt}' }";
            }
        }

        return implode(', ', $items);
    }

    protected function generateSiteListVue(string $nameEn, string $nameZh, array $fields): string
    {
        $pascalName = $this->toPascalCase($nameEn);
        $apiUrl = "/{$nameEn}";
        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        $cardFields = $this->buildSiteListCardFields($nameZh, $fields);
        $detailRoute = "/module/{$nameEn}/{$nameEn}-detail";

        return <<<VUE
<template>
  <div class="{$nameEn}-list-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="\$router.push('/')">{{ siteName }}</h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/module/{$nameEn}/{$nameEn}-list" class="active">{$nameZh}</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <div class="breadcrumb-bar">
        <el-breadcrumb separator="/">
          <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
          <el-breadcrumb-item>{$nameZh}</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <div class="list-container" v-loading="loading">
        <el-result
          v-if="moduleUninstalled"
          icon="warning"
          title="模块已卸载"
          sub-title="{$nameZh}模块已被管理员卸载，此功能暂时不可用。"
        >
          <template #extra>
            <el-button type="primary" @click="\$router.push('/')">返回首页</el-button>
          </template>
        </el-result>
        <template v-else>
        <div class="{$nameEn}-list">
          <el-card
            class="{$nameEn}-card"
            v-for="item in list"
            :key="item.id"
            shadow="hover"
            @click="goToDetail(item.id)"
          >
            <div class="card-body">
{$cardFields}
            </div>
            <div class="card-footer">
              <el-button type="primary" link size="small">
                查看详情 <el-icon><ArrowRight /></el-icon>
              </el-button>
            </div>
          </el-card>
        </div>
        <el-empty v-if="!loading && list.length === 0" description="暂无数据" />
        <div class="pagination-area" v-if="total > pageSize">
          <el-pagination
            v-model:current-page="currentPage"
            :page-size="pageSize"
            :total="total"
            layout="prev, pager, next"
            @current-change="loadData"
            background
          />
        </div>
        </template>
      </div>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
{$marker}
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ArrowRight } from '@element-plus/icons-vue'
import request from '@/utils/request'

const router = useRouter()
const list = ref<any[]>([])
const loading = ref(false)
const total = ref(0)
const currentPage = ref(1)
const pageSize = ref(12)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)

const goToDetail = (id: number) => {
  router.push('{$detailRoute}/' + id)
}

const loadData = async () => {
  loading.value = true
  try {
    const res = await request.get('{$apiUrl}/list', {
      params: {
        page: currentPage.value,
        limit: pageSize.value
      }
    })
    list.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error: any) {
    console.error('加载{$nameZh}列表失败:', error)
    if (error.response?.status === 403) {
      moduleUninstalled.value = true
    }
    list.value = []
  }
  loading.value = false
}

const loadSiteConfig = async () => {
  try {
    const res = await request.get('/config/list?group=cms')
    const configs = res.data || []
    configs.forEach((item: any) => {
      if (item.key === 'site_name') {
        siteName.value = item.value || 'RskyCMS'
      }
    })
  } catch (error) {
    console.error('加载网站配置失败:', error)
  }
}

onMounted(() => {
  loadSiteConfig()
  loadData()
})
</script>

<style scoped>
.{$nameEn}-list-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 0 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
  letter-spacing: 1px;
}

.nav {
  display: flex;
  align-items: center;
  gap: 4px;
}

.nav a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
}

.nav a:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.nav a.active {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.2);
  font-weight: 500;
}

.main {
  flex: 1;
  max-width: 1200px;
  margin: 0 auto;
  padding: 30px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 24px;
}

.list-container {
  min-height: 400px;
}

.{$nameEn}-list {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
  gap: 20px;
}

.{$nameEn}-card {
  cursor: pointer;
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease;
  border: none;
}

.{$nameEn}-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 32px rgba(102, 126, 234, 0.15);
}

.card-body {
  margin-bottom: 12px;
}

.card-field {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 6px 0;
  border-bottom: 1px solid #f5f5f5;
}

.card-field:last-child {
  border-bottom: none;
}

.card-field-label {
  font-size: 14px;
  color: #909399;
  flex-shrink: 0;
}

.card-field-value {
  font-size: 14px;
  color: #303133;
  font-weight: 500;
  text-align: right;
  max-width: 60%;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.card-image {
  width: 100%;
  max-height: 200px;
  object-fit: cover;
  border-radius: 8px;
  margin-bottom: 12px;
}

.card-footer {
  display: flex;
  justify-content: flex-end;
  padding-top: 12px;
  border-top: 1px solid #f0f0f0;
}

.pagination-area {
  display: flex;
  justify-content: center;
  margin-top: 32px;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
  margin-top: auto;
}

.footer p {
  margin: 0;
  font-size: 14px;
}

@media (max-width: 768px) {
  .header-content {
    flex-direction: column;
    height: auto;
    padding: 12px 0;
    gap: 12px;
  }

  .nav {
    flex-wrap: wrap;
    justify-content: center;
  }

  .nav a {
    padding: 6px 10px;
    font-size: 14px;
  }

  .{$nameEn}-list {
    grid-template-columns: 1fr;
  }
}
</style>
VUE;
    }

    protected function buildSiteListCardFields(string $nameZh, array $fields): string
    {
        $lines = [];
        $hasImage = false;

        foreach ($fields as $field) {
            if (empty($field['is_list_column'])) {
                continue;
            }
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';

            if ($fieldName === 'id') {
                continue;
            }

            if ($formType === 'image' && !$hasImage) {
                $hasImage = true;
                $lines[] = "            <el-image v-if=\"item.{$fieldName}\" :src=\"item.{$fieldName}\" class=\"card-image\" fit=\"cover\" />";
            } elseif ($formType === 'image') {
                continue;
            } elseif (in_array($formType, ['select', 'radio'])) {
                $options = $field['form_options'] ?? [];
                if (!empty($options)) {
                    $optionsMap = [];
                    foreach ($options as $opt) {
                        $val = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                        $label = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                        $optionsMap[] = "'{$val}': '{$label}'";
                    }
                    $mapStr = '{ ' . implode(', ', $optionsMap) . ' }';
                    $lines[] = "            <div class=\"card-field\" v-if=\"item.{$fieldName}\">";
                    $lines[] = "              <span class=\"card-field-label\">{$fieldComment}</span>";
                    $lines[] = "              <span class=\"card-field-value\">{{ {$mapStr}[item.{$fieldName}] || item.{$fieldName} }}</span>";
                    $lines[] = "            </div>";
                } else {
                    $lines[] = "            <div class=\"card-field\" v-if=\"item.{$fieldName}\">";
                    $lines[] = "              <span class=\"card-field-label\">{$fieldComment}</span>";
                    $lines[] = "              <span class=\"card-field-value\">{{ item.{$fieldName} }}</span>";
                    $lines[] = "            </div>";
                }
            } elseif ($formType === 'textarea') {
                $lines[] = "            <div class=\"card-field\" v-if=\"item.{$fieldName}\">";
                $lines[] = "              <span class=\"card-field-label\">{$fieldComment}</span>";
                $lines[] = "              <span class=\"card-field-value\">{{ item.{$fieldName} }}</span>";
                $lines[] = "            </div>";
            } else {
                $lines[] = "            <div class=\"card-field\" v-if=\"item.{$fieldName}\">";
                $lines[] = "              <span class=\"card-field-label\">{$fieldComment}</span>";
                $lines[] = "              <span class=\"card-field-value\">{{ item.{$fieldName} }}</span>";
                $lines[] = "            </div>";
            }
        }

        $lines[] = "            <div class=\"card-field\" v-if=\"item.create_time\">";
        $lines[] = "              <span class=\"card-field-label\">发布时间</span>";
        $lines[] = "              <span class=\"card-field-value\">{{ item.create_time }}</span>";
        $lines[] = "            </div>";

        return implode("\n", $lines);
    }

    protected function generateSiteDetailVue(string $nameEn, string $nameZh, array $fields): string
    {
        $pascalName = $this->toPascalCase($nameEn);
        $apiUrl = "/{$nameEn}";
        $marker = "// [CODEGEN-MODULE: {$nameEn}]";

        $detailFields = $this->buildSiteDetailFields($nameZh, $fields);
        $listRoute = "/module/{$nameEn}/{$nameEn}-list";

        return <<<VUE
<template>
  <div class="{$nameEn}-detail-page">
    <header class="header">
      <div class="header-content">
        <h1 class="logo" @click="\$router.push('/')">{{ siteName }}</h1>
        <nav class="nav">
          <router-link to="/">首页</router-link>
          <router-link to="/module/{$nameEn}/{$nameEn}-list">{$nameZh}</router-link>
        </nav>
      </div>
    </header>
    <main class="main">
      <div class="breadcrumb-bar">
        <el-breadcrumb separator="/">
          <el-breadcrumb-item :to="{ path: '/' }">首页</el-breadcrumb-item>
          <el-breadcrumb-item :to="{ path: '/module/{$nameEn}/{$nameEn}-list' }">{$nameZh}</el-breadcrumb-item>
          <el-breadcrumb-item>{$nameZh}详情</el-breadcrumb-item>
        </el-breadcrumb>
      </div>
      <el-result
        v-if="moduleUninstalled"
        icon="warning"
        title="模块已卸载"
        sub-title="{$nameZh}模块已被管理员卸载，此功能暂时不可用。"
      >
        <template #extra>
          <el-button type="primary" @click="\$router.push('/module/{$nameEn}/{$nameEn}-list')">返回{$nameZh}列表</el-button>
          <el-button @click="\$router.push('/')">返回首页</el-button>
        </template>
      </el-result>
      <el-card v-else class="detail-card" v-loading="loading">
        <template #header>
          <div class="card-header">
            <h2 class="card-title">{{ detail.title || '{$nameZh}详情' }}</h2>
            <el-button @click="\$router.push('/module/{$nameEn}/{$nameEn}-list')">返回列表</el-button>
          </div>
        </template>
        <div class="detail-content">
{$detailFields}
        </div>
      </el-card>
    </main>
    <footer class="footer">
      <p>&copy; {{ new Date().getFullYear() }} {{ siteName }}</p>
    </footer>
  </div>
</template>

<script setup lang="ts">
{$marker}
import { ref, onMounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import request from '@/utils/request'

const router = useRouter()
const route = useRoute()
const detail = ref<any>({})
const loading = ref(false)
const siteName = ref('RskyCMS')
const moduleUninstalled = ref(false)

const loadData = async () => {
  const id = route.params.id
  if (!id) {
    console.warn('缺少 id 参数，中止请求')
    return
  }

  loading.value = true
  try {
    const res = await request.get('{$apiUrl}/detail/' + id)
    detail.value = res.data || {}
  } catch (error: any) {
    console.error('加载{$nameZh}详情失败:', error)
    if (error.response?.status === 403) {
      moduleUninstalled.value = true
    }
  }
  loading.value = false
}

const loadSiteConfig = async () => {
  try {
    const res = await request.get('/config/list?group=cms')
    const configs = res.data || []
    configs.forEach((item: any) => {
      if (item.key === 'site_name') {
        siteName.value = item.value || 'RskyCMS'
      }
    })
  } catch (error) {
    console.error('加载网站配置失败:', error)
  }
}

onMounted(() => {
  loadSiteConfig()
  loadData()
})

watch(() => route.params.id, () => {
  loadData()
})
</script>

<style scoped>
.{$nameEn}-detail-page {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  background-color: #f5f7fa;
}

.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  padding: 0 20px;
  box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header-content {
  max-width: 1200px;
  margin: 0 auto;
  height: 64px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  margin: 0;
  font-size: 24px;
  font-weight: 700;
  cursor: pointer;
}

.nav a {
  color: rgba(255, 255, 255, 0.85);
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 15px;
  transition: all 0.2s ease;
}

.nav a:hover {
  color: #fff;
  background-color: rgba(255, 255, 255, 0.15);
}

.main {
  flex: 1;
  max-width: 1000px;
  margin: 0 auto;
  padding: 24px 20px;
  width: 100%;
}

.breadcrumb-bar {
  margin-bottom: 20px;
}

.detail-card {
  margin-bottom: 30px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title {
  margin: 0;
  font-size: 20px;
  font-weight: 600;
  color: #303133;
}

.detail-content {
  padding: 10px 0;
}

.detail-section {
  margin-bottom: 30px;
}

.detail-section-title {
  font-size: 18px;
  font-weight: 600;
  color: #303133;
  margin-bottom: 16px;
  padding-left: 10px;
  border-left: 3px solid #409eff;
}

.detail-image {
  width: 100%;
  max-width: 600px;
  border-radius: 8px;
  margin-bottom: 16px;
}

.detail-text-content {
  padding: 16px;
  background: #f5f7fa;
  border-radius: 6px;
  color: #606266;
  line-height: 1.8;
  white-space: pre-wrap;
}

.footer {
  background: #1a1a2e;
  color: rgba(255, 255, 255, 0.6);
  text-align: center;
  padding: 24px;
  margin-top: auto;
}

.footer p {
  margin: 0;
  font-size: 14px;
}

:deep(.el-descriptions__label) {
  font-weight: 500;
  color: #606266;
}

@media (max-width: 768px) {
  .header-content {
    flex-direction: column;
    height: auto;
    padding: 12px 0;
    gap: 12px;
  }

  .nav {
    flex-wrap: wrap;
    justify-content: center;
  }

  .nav a {
    padding: 6px 10px;
    font-size: 14px;
  }

  .main {
    padding: 16px 12px;
  }

  .card-title {
    font-size: 18px;
  }
}
</style>
VUE;
    }

    protected function buildSiteDetailFields(string $nameZh, array $fields): string
    {
        $descriptionsItems = [];
        $imageFields = [];
        $textareaFields = [];

        foreach ($fields as $field) {
            $fieldName = $field['field_name'];
            $fieldComment = $field['field_comment'] ?: $fieldName;
            $formType = $field['form_type'] ?? 'text';

            if ($fieldName === 'id') {
                $descriptionsItems[] = "          <el-descriptions-item label=\"ID\">{{ detail.{$fieldName} }}</el-descriptions-item>";
                continue;
            }

            if ($formType === 'image') {
                $imageFields[] = "          <div class=\"detail-image\" v-if=\"detail.{$fieldName}\">";
                $imageFields[] = "            <el-image :src=\"detail.{$fieldName}\" fit=\"contain\" style=\"width: 100%; max-width: 600px;\" />";
                $imageFields[] = "          </div>";
                continue;
            }

            if ($formType === 'textarea') {
                $textareaFields[] = "          <div class=\"detail-section\" v-if=\"detail.{$fieldName}\">";
                $textareaFields[] = "            <h3 class=\"detail-section-title\">{$fieldComment}</h3>";
                $textareaFields[] = "            <div class=\"detail-text-content\">{{ detail.{$fieldName} }}</div>";
                $textareaFields[] = "          </div>";
                continue;
            }

            if (in_array($formType, ['select', 'radio'])) {
                $options = $field['form_options'] ?? [];
                if (!empty($options)) {
                    $optionsMap = [];
                    foreach ($options as $opt) {
                        $val = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                        $label = is_array($opt) ? ($opt['label'] ?? $val) : $opt;
                        $optionsMap[] = "'{$val}': '{$label}'";
                    }
                    $mapStr = '{ ' . implode(', ', $optionsMap) . ' }';
                    $descriptionsItems[] = "          <el-descriptions-item label=\"{$fieldComment}\" v-if=\"detail.{$fieldName}\">{{ {$mapStr}[detail.{$fieldName}] || detail.{$fieldName} }}</el-descriptions-item>";
                } else {
                    $descriptionsItems[] = "          <el-descriptions-item label=\"{$fieldComment}\" v-if=\"detail.{$fieldName}\">{{ detail.{$fieldName} }}</el-descriptions-item>";
                }
                continue;
            }

            if (in_array($formType, ['file', 'other'])) {
                $descriptionsItems[] = "          <el-descriptions-item label=\"{$fieldComment}\" v-if=\"detail.{$fieldName}\"><a :href=\"detail.{$fieldName}\" target=\"_blank\">查看文件</a></el-descriptions-item>";
                continue;
            }

            $descriptionsItems[] = "          <el-descriptions-item label=\"{$fieldComment}\" v-if=\"detail.{$fieldName}\">{{ detail.{$fieldName} }}</el-descriptions-item>";
        }

        $descriptionsItems[] = "          <el-descriptions-item label=\"创建时间\" v-if=\"detail.create_time\">{{ detail.create_time }}</el-descriptions-item>";

        $lines = [];

        if (!empty($imageFields)) {
            $lines[] = "          <div class=\"detail-section\">";
            foreach ($imageFields as $imgLine) {
                $lines[] = $imgLine;
            }
            $lines[] = "          </div>";
        }

        if (!empty($descriptionsItems)) {
            $lines[] = "          <div class=\"detail-section\">";
            $lines[] = "            <h3 class=\"detail-section-title\">基本信息</h3>";
            $lines[] = "            <el-descriptions :column=\"2\" border>";
            foreach ($descriptionsItems as $descLine) {
                $lines[] = $descLine;
            }
            $lines[] = "            </el-descriptions>";
            $lines[] = "          </div>";
        }

        foreach ($textareaFields as $textareaLine) {
            $lines[] = $textareaLine;
        }

        return implode("\n", $lines);
    }

    protected function toPascalCase(string $name): string
    {
        return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $name)));
    }
}
