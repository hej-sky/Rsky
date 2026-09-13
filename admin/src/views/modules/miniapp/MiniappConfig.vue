<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">模块配置</span>
            <span class="card-desc">配置微信小程序模块的基本信息和微信凭证</span>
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

        <el-form-item label="排序" prop="sort">
          <el-input v-model.number="form.sort" type="number" placeholder="请输入排序数字" style="width: 200px;" />
        </el-form-item>

        <el-divider content-position="left">微信小程序凭证</el-divider>

        <el-form-item label="小程序名称" prop="config.miniapp_name">
          <el-input v-model="form.config.miniapp_name" placeholder="请输入小程序名称" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="AppID" prop="config.miniapp_appid">
          <el-input v-model="form.config.miniapp_appid" placeholder="请输入微信小程序 AppID" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="AppSecret" prop="config.miniapp_appsecret">
          <el-input v-model="form.config.miniapp_appsecret" placeholder="请输入微信小程序 AppSecret" type="password" show-password style="width: 400px;" />
        </el-form-item>

        <el-divider content-position="left">无界微前端配置</el-divider>

        <el-form-item label="启用无界微前端">
          <el-switch v-model="form.config.use_wujie" />
          <div class="form-tip">
            <el-text size="small" type="info">
              开启后，H5 编译目标下将使用无界微前端嵌入 RskyCMS 前台页面，支持子应用保活和 props 通信；小程序端仍使用原生 web-view
            </el-text>
          </div>
        </el-form-item>

        <el-divider content-position="left">前端访问配置</el-divider>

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

        <el-divider content-position="left">业务域名配置提示</el-divider>

        <el-form-item label="业务域名">
          <el-alert type="warning" :closable="false" show-icon>
            <template #title>
              请在「微信公众平台 → 小程序后台 → 开发设置 → 业务域名」中配置 webview 允许的 H5 域名
            </template>
          </el-alert>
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
 * 微信小程序模块配置页
 *
 * 配置项说明：
 * - AppID/AppSecret：微信小程序凭证，用于后端 jscode2session 接口
 * - use_wujie：是否启用无界微前端（仅 H5 编译目标生效）
 * - frontend_domain：前端域名覆盖项，留空走全局配置
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'
import { useGlobalFrontendDomain } from '@/composables/useGlobalFrontendDomain'

const { globalFrontendDomain, loadGlobalFrontendDomain, frontendDomainPlaceholder } = useGlobalFrontendDomain()

const formRef = ref()
const form = reactive({
  name: '',
  description: '',
  author: '',
  sort: 50,
  frontend_domain: '',
  config: {
    miniapp_name: '',
    miniapp_appid: '',
    miniapp_appsecret: '',
    use_wujie: false,
  }
})

const rules = {
  name: [{ required: true, message: '请输入模块名称', trigger: 'blur' }]
}

// 加载配置
async function loadConfig() {
  try {
    const res = await request.get('/miniappconfig/getConfig')
    if (res.data) {
      form.name = res.data.name || ''
      form.description = res.data.description || ''
      form.author = res.data.author || ''
      form.sort = res.data.sort || 50
      form.frontend_domain = res.data.config?.frontend_domain || ''
      form.config.miniapp_name = res.data.config?.miniapp_name || ''
      form.config.miniapp_appid = res.data.config?.miniapp_appid || ''
      form.config.miniapp_appsecret = res.data.config?.miniapp_appsecret || ''
      form.config.use_wujie = res.data.config?.use_wujie || false
    }
  } catch (e) {
    console.error('加载配置失败', e)
  }
}

// 保存配置
async function handleSubmit() {
  try {
    await formRef.value.validate()
    await request.post('/miniappconfig/saveConfig', {
      name: form.name,
      description: form.description,
      author: form.author,
      sort: form.sort,
      frontend_domain: form.frontend_domain,
      config: form.config
    })
    ElMessage.success('配置保存成功')
  } catch (e) {
    console.error('保存配置失败', e)
  }
}

// 重置
function handleReset() {
  loadConfig()
}

onMounted(() => {
  Promise.all([
    loadGlobalFrontendDomain().catch(() => {}),
    loadConfig()
  ])
})
</script>

<style scoped>
.page { padding: 20px; }
.card-header { display: flex; justify-content: space-between; align-items: center; }
.card-title-area { display: flex; flex-direction: column; gap: 4px; }
.card-title { font-size: 16px; font-weight: 600; }
.card-desc { font-size: 12px; color: #909399; }
.form-tip { margin-top: 4px; }
</style>
