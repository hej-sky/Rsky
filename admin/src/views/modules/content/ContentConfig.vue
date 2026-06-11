<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">模块配置</span>
            <span class="card-desc">配置内容管理模块的基本信息和前端访问设置</span>
          </div>
        </div>
      </template>

      <el-form :model="form" :rules="rules" ref="formRef" label-width="180px" label-position="right">
        <el-divider content-position="left">基本信息</el-divider>

        <el-form-item label="模块名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入模块名称" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="模块描述" prop="description">
          <el-input v-model="form.description" placeholder="请输入模块描述" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="作者" prop="author">
          <el-input v-model="form.author" placeholder="请输入作者名称" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="图标" prop="icon">
          <el-input v-model="form.icon" placeholder="请输入图标名称（Element Plus图标）" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="排序" prop="sort">
          <el-input v-model.number="form.sort" type="number" placeholder="请输入排序数字" style="width: 200px;" />
        </el-form-item>

        <el-divider content-position="left">前端访问配置</el-divider>

        <!--
          高级覆盖项：留空时使用「系统配置 → 前端访问」中的全局 frontend_domain。
          解析优先级详见后端 app\library\FrontendDomain::resolve()。
        -->
        <el-form-item label="前端域名（覆盖项）" prop="frontend_domain">
          <el-input
            v-model="form.frontend_domain"
            :placeholder="frontendDomainPlaceholder"
            clearable
            style="width: 400px;"
          />
          <div class="form-tip">
            <el-text size="small" type="info">
              留空则使用全局配置：<b>{{ globalFrontendDomain || '（未配置）' }}</b>
            </el-text>
          </div>
        </el-form-item>

        <el-form-item label="详情页路径" prop="detail_path">
          <el-input v-model="form.detail_path" placeholder="请输入详情页路径，如 /content/show/" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="列表页路径" prop="list_path">
          <el-input v-model="form.list_path" placeholder="请输入列表页路径，如 /content/list/" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="预览">
          <el-input :value="previewUrl" disabled style="width: 500px;" placeholder="预览生成的完整URL" />
        </el-form-item>

        <el-form-item>
          <el-button type="primary" @click="handleSubmit">保存配置</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
/**
 * 内容管理模块配置页
 *
 * 行为变更（前端域名升级为"高级覆盖项"）：
 * - 模块 module.json 的 config.frontend_domain 字段仍保留；
 *   非空时作为本模块的"覆盖项"使用（适用少数模块指向不同前台）。
 * - 留空时由后端 FrontendDomain::resolve() 走「全局配置 → 请求头推断」兜底。
 */
import { ref, reactive, computed, onMounted } from 'vue'
import { FormInstance, ElMessage } from 'element-plus'
import request from '@/utils/request'
import { useGlobalFrontendDomain } from '@/composables/useGlobalFrontendDomain'

const { globalFrontendDomain, loadGlobalFrontendDomain } = useGlobalFrontendDomain()

const formRef = ref<FormInstance>()

// 表单初始值：frontend_domain 留空代表"未配置，走全局"
const form = reactive({
  name: '内容管理',
  description: '内容管理模块',
  author: 'RSKY',
  icon: 'Document',
  sort: 10,
  frontend_domain: '',
  detail_path: '/content/show/',
  list_path: '/content/list/'
})

const originalForm = reactive({})

// 输入框 placeholder：让用户看到留空时实际生效的全局值
const frontendDomainPlaceholder = computed(() => {
  return `留空使用全局配置：${globalFrontendDomain.value || '（请到「系统配置 → 前端访问」设置）'}`
})

// 预览 URL 拼接：模块覆盖 > 全局配置 > 浏览器 origin
const previewUrl = computed(() => {
  const domain = (form.frontend_domain || '').trim()
    || (globalFrontendDomain.value || '').trim()
    || (typeof window !== 'undefined' ? window.location.origin : '')
  return `${domain}${form.detail_path}123`
})

// 校验规则：frontend_domain 改为可选（覆盖项），detail_path 仍然必填
const rules = {
  name: [
    { required: true, message: '请输入模块名称', trigger: 'blur' }
  ],
  description: [
    { required: true, message: '请输入模块描述', trigger: 'blur' }
  ],
  author: [
    { required: true, message: '请输入作者', trigger: 'blur' }
  ],
  icon: [
    { required: true, message: '请输入图标名称', trigger: 'blur' }
  ],
  sort: [
    { required: true, message: '请输入排序', trigger: 'blur' },
    { type: 'number', message: '排序必须为数字', trigger: 'blur' }
  ],
  frontend_domain: [
    // 留空合法：后端走全局；非空时做 URL 格式校验
    { type: 'url', message: '请输入有效的URL地址（留空则使用全局配置）', trigger: 'blur' }
  ],
  detail_path: [
    { required: true, message: '请输入详情页路径', trigger: 'blur' },
    { pattern: /^\/.*\/$/, message: '路径必须以 / 开头和结尾', trigger: 'blur' }
  ]
}

const handleSubmit = async () => {
  if (!formRef.value) return

  formRef.value.validate(async (valid) => {
    if (valid) {
      try {
        await request.post('/content/saveConfig', form)
        ElMessage.success('配置保存成功')
        Object.assign(originalForm, form)
      } catch (error) {
        ElMessage.error('保存失败')
      }
    }
  })
}

const handleReset = () => {
  if (!formRef.value) return
  formRef.value.resetFields()
  Object.assign(form, originalForm)
}

const loadConfig = async () => {
  // 先拉全局 frontend_domain，确保 placeholder 拿到最新值
  await loadGlobalFrontendDomain()
  try {
    const res = await request.get('/content/getConfig')
    if (res.data) {
      form.name = res.data.name || '内容管理'
      form.description = res.data.description || '内容管理模块'
      form.author = res.data.author || 'RSKY'
      form.icon = res.data.icon || 'Document'
      form.sort = res.data.sort || 10
      if (res.data.config) {
        // 覆盖项：保留 module.json 已有的值，让管理员显式清空才能走全局
        form.frontend_domain = res.data.config.frontend_domain || ''
        form.detail_path = res.data.config.detail_path || '/content/show/'
        form.list_path = res.data.config.list_path || '/content/list/'
      } else {
        form.frontend_domain = ''
        form.detail_path = '/content/show/'
        form.list_path = '/content/list/'
      }
      Object.assign(originalForm, form)
    }
  } catch (error) {
    console.error('加载配置失败:', error)
  }
}

onMounted(() => {
  loadConfig()
})
</script>

<style scoped>
.page { padding: 20px; }
.card-header { display: flex; justify-content: space-between; align-items: center; }
.card-title-area { display: flex; flex-direction: column; gap: 4px; }
.card-title { font-size: 18px; font-weight: 600; color: #303133; }
.card-desc { font-size: 14px; color: #909399; }

/* 表单项下的辅助说明文字 */
.form-tip {
  margin-top: 6px;
  line-height: 1.5;
}
</style>
