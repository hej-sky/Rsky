<template>
  <el-dialog
    :model-value="visible"
    :title="editData ? '编辑页面' : '新增页面'"
    width="700px"
    @close="emit('close')"
  >
    <el-form :model="form" :rules="rules" ref="formRef" label-width="140px">
      <el-divider content-position="left">基本信息</el-divider>

      <el-form-item label="页面标题" prop="title">
        <el-input v-model="form.title" placeholder="请输入小程序端显示标题" />
      </el-form-item>

      <el-form-item label="图标" prop="icon">
        <el-input v-model="form.icon" placeholder="请输入图标 URL" />
      </el-form-item>

      <el-form-item label="原生页面路径" prop="native_path">
        <el-input v-model="form.native_path" placeholder="如 pages/index/index" />
      </el-form-item>

      <el-form-item label="排序" prop="sort">
        <el-input-number v-model="form.sort" :min="0" :max="9999" />
      </el-form-item>

      <el-form-item label="需要登录">
        <el-switch v-model="form.require_login" />
      </el-form-item>

      <el-divider content-position="left">H5 来源配置</el-divider>

      <el-form-item label="页面类型" prop="webview_type">
        <el-radio-group v-model="webviewTypeModel">
          <el-radio :value="''">纯原生页</el-radio>
          <el-radio value="page">单页</el-radio>
          <el-radio value="content">内容</el-radio>
          <el-radio value="custom">自定义 URL</el-radio>
        </el-radio-group>
      </el-form-item>

      <!-- 单页选择 -->
      <el-form-item v-if="form.webview_type === 'page'" label="选择单页" prop="webview_target_id">
        <el-select v-model="form.webview_target_id" placeholder="请选择单页" filterable style="width: 100%;">
          <el-option v-for="p in pageList" :key="p.id" :label="p.title" :value="p.id" />
        </el-select>
      </el-form-item>

      <!-- 内容选择 -->
      <el-form-item v-if="form.webview_type === 'content'" label="选择内容" prop="webview_target_id">
        <el-select v-model="form.webview_target_id" placeholder="请选择内容" filterable style="width: 100%;">
          <el-option v-for="c in contentList" :key="c.id" :label="c.title" :value="c.id" />
        </el-select>
      </el-form-item>

      <!-- 自定义 URL -->
      <el-form-item v-if="form.webview_type === 'custom'" label="自定义 URL" prop="webview_url">
        <el-input v-model="form.webview_url" placeholder="请输入完整的 H5 页面 URL" />
      </el-form-item>

      <el-divider content-position="left">分享设置</el-divider>

      <el-form-item label="分享标题">
        <el-input v-model="form.share_title" placeholder="为空时使用页面标题" />
      </el-form-item>

      <el-form-item label="分享图片">
        <el-input v-model="form.share_image" placeholder="为空时使用页面图标" />
      </el-form-item>

      <el-form-item label="分享描述">
        <el-input v-model="form.share_desc" placeholder="请输入分享描述" />
      </el-form-item>
    </el-form>

    <template #footer>
      <el-button @click="emit('close')">取消</el-button>
      <el-button type="primary" @click="handleSubmit" :loading="submitting">确定</el-button>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
/**
 * 小程序页面配置弹窗
 *
 * 核心交互：
 * - H5 来源类型切换时，动态显示对应的配置项
 * - 单页/内容类型从后端拉取列表供选择
 * - 自定义 URL 类型直接输入完整 URL
 * - 分享设置支持独立配置标题/图片/描述
 */
import { ref, reactive, computed, watch, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

const props = defineProps<{
  visible: boolean
  editData: any
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'saved'): void
}>()

const formRef = ref()
const submitting = ref(false)
const pageList = ref<any[]>([])
const contentList = ref<any[]>([])

const form = reactive({
  title: '',
  icon: '',
  native_path: '',
  sort: 0,
  require_login: false,
  webview_type: null as string | null,
  webview_target_id: null as number | null,
  webview_url: '',
  share_title: '',
  share_image: '',
  share_desc: '',
  status: 1
})

/**
 * 页面类型双向绑定
 *
 * el-radio-group 的 v-model 不接受 null，而业务上用 null 表示「纯原生页」，
 * 这里用 computed 做一层 '' <-> null 的转换，提交时仍保持 null 语义。
 */
const webviewTypeModel = computed({
  get: () => form.webview_type ?? '',
  set: (val: string) => {
    form.webview_type = val === '' ? null : val
  }
})

const rules = {
  title: [{ required: true, message: '请输入页面标题', trigger: 'blur' }]
}

// 加载单页列表
async function loadPageList() {
  try {
    const res = await request.get('/page/list', { params: { limit: 200 } })
    pageList.value = res.data?.list || []
  } catch (e) { /* 忽略 */ }
}

// 加载内容列表
async function loadContentList() {
  try {
    const res = await request.get('/content/list', { params: { limit: 200 } })
    contentList.value = res.data?.list || []
  } catch (e) { /* 忽略 */ }
}

// 提交
async function handleSubmit() {
  try {
    await formRef.value.validate()
    submitting.value = true

    const data: any = { ...form }
    // 纯原生页时清除 webview 相关字段
    if (!data.webview_type) {
      data.webview_target_id = null
      data.webview_url = ''
    }

    if (props.editData) {
      await request.post(`/miniapppage/edit/${props.editData.id}`, data)
    } else {
      await request.post('/miniapppage/add', data)
    }

    ElMessage.success(props.editData ? '编辑成功' : '添加成功')
    emit('saved')
  } catch (e) {
    console.error('保存失败', e)
  } finally {
    submitting.value = false
  }
}

// 监听编辑数据
watch(() => props.editData, (val) => {
  if (val) {
    Object.assign(form, {
      title: val.title || '',
      icon: val.icon || '',
      native_path: val.native_path || '',
      sort: val.sort || 0,
      require_login: val.require_login || false,
      webview_type: val.webview_type || null,
      webview_target_id: val.webview_target_id || null,
      webview_url: val.webview_url || '',
      share_title: val.share_title || '',
      share_image: val.share_image || '',
      share_desc: val.share_desc || '',
      status: val.status ?? 1
    })
  } else {
    Object.assign(form, {
      title: '', icon: '', native_path: '', sort: 0,
      require_login: false, webview_type: null,
      webview_target_id: null, webview_url: '',
      share_title: '', share_image: '', share_desc: '', status: 1
    })
  }
}, { immediate: true })

// 监听 webview_type 变化，加载对应列表
watch(() => form.webview_type, (val) => {
  if (val === 'page') loadPageList()
  if (val === 'content') loadContentList()
})

onMounted(() => {
  // 编辑模式时预加载列表
  if (props.editData?.webview_type === 'page') loadPageList()
  if (props.editData?.webview_type === 'content') loadContentList()
})
</script>
