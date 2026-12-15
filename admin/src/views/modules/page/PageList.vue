<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">单页面管理</span>
            <span class="card-desc">管理独立页面内容，如关于我们、联系方式等</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'page:add'">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索标题、目录或关键词" clearable :prefix-icon="Search" style="width: 240px" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <div v-if="selectedRows.length > 0" class="batch-action-bar">
        <span class="batch-tip">已选择 {{ selectedRows.length }} 项</span>
        <el-button type="danger" size="small" @click="handleBatchDelete" v-permission="'page:batchDelete'">批量删除</el-button>
        <el-button type="info" size="small" @click="accessDialogVisible = true" v-permission="'page:setAccess'">设置权限</el-button>
        <el-button size="small" @click="clearSelection">取消选择</el-button>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe @selection-change="handleSelectionChange">
        <el-table-column type="selection" width="50" align="center" />
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="页面标题" min-width="200" show-overflow-tooltip />
        <el-table-column prop="pagedir" label="页面目录" width="120" />
        <el-table-column prop="keywords" label="关键词" min-width="150" show-overflow-tooltip />
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column label="更新时间" width="170">
          <template #default="{ row }">
            {{ formatTimestamp(row.updatetime) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="320" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handlePreview(row)">预览</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleCopyLink(row)">复制链接</el-button>
            <el-divider direction="vertical" />
            <el-button type="info" size="small" link @click="handleShare(row)">分享</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
      <div class="pagination-area">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          :page-sizes="[10, 20, 50]"
          @current-change="loadData"
          @size-change="loadData"
          background
        />
      </div>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="800px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="栏目ID" prop="catid">
              <el-input-number v-model="form.catid" :min="0" style="width: 100%" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="页面目录" prop="pagedir">
              <el-input v-model="form.pagedir" placeholder="请输入页面目录" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-form-item label="页面标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入页面标题" />
        </el-form-item>
        <el-form-item label="关键词" prop="keywords">
          <el-input v-model="form.keywords" placeholder="请输入关键词，多个用逗号分隔" />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="2" placeholder="请输入描述" />
        </el-form-item>
        <el-form-item label="页面内容" prop="content">
          <div class="editor-container">
            <QuillEditor v-model:content="form.content" contentType="html" theme="snow" toolbar="full" placeholder="请输入页面内容" />
          </div>
        </el-form-item>
        <el-divider>访问权限设置</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="访问类型">
              <el-select v-model="form.access_type" placeholder="请选择访问类型" style="width: 100%" @change="handleFormAccessTypeChange">
                <el-option label="公开（所有人可访问）" value="free" />
                <el-option label="登录（需要登录）" value="member" />
                <el-option label="会员组（指定会员组）" value="group" />
                <el-option label="指定用户（指定用户ID）" value="user" />
              </el-select>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item v-if="form.access_type === 'group'" label="会员组">
              <el-select v-model="form.access_group_ids" multiple placeholder="请选择会员组" style="width: 100%">
                <el-option v-for="group in groupList" :key="group.id" :label="group.name" :value="group.id" />
              </el-select>
            </el-form-item>
            <el-form-item v-else-if="form.access_type === 'user'" label="用户ID">
              <el-input v-model="form.access_user_ids" placeholder="多个用逗号分隔" />
            </el-form-item>
            <el-form-item v-else label=" ">
              <span style="color: #909399">所有人可访问</span>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row v-if="form.access_type !== 'free'" :gutter="20">
          <el-col :span="12">
            <el-form-item label="允许预览">
              <el-switch v-model="form.allow_guest_preview" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item v-if="form.allow_guest_preview" label="预览长度">
              <el-input-number v-model="form.preview_length" :min="0" :max="1000" style="width: 100%" />
              <span style="margin-left: 10px; color: #909399; font-size: 12px">字符</span>
            </el-form-item>
          </el-col>
        </el-row>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="accessDialogVisible" title="设置访问权限" width="500px">
      <el-alert title="为选中的单页批量设置访问权限" type="info" :closable="false" style="margin-bottom: 20px" />
      <el-form :model="accessForm" label-width="120px">
        <el-form-item label="访问类型">
          <el-select v-model="accessForm.access_type" placeholder="请选择访问类型" style="width: 100%" @change="handleAccessTypeChange">
            <el-option label="公开（所有人可访问）" value="free" />
            <el-option label="登录（需要登录）" value="member" />
            <el-option label="会员组（指定会员组）" value="group" />
            <el-option label="指定用户（指定用户ID）" value="user" />
          </el-select>
        </el-form-item>
        <el-form-item v-if="accessForm.access_type === 'group'" label="会员组">
          <el-select v-model="accessForm.group_ids" multiple placeholder="请选择会员组" style="width: 100%">
            <el-option v-for="group in groupList" :key="group.id" :label="group.name" :value="group.id" />
          </el-select>
        </el-form-item>
        <el-form-item v-if="accessForm.access_type === 'user'" label="用户ID">
          <el-input v-model="accessForm.user_ids" placeholder="请输入用户ID，多个用逗号分隔" />
        </el-form-item>
        <el-form-item v-if="accessForm.access_type !== 'free'" label="允许预览">
          <el-switch v-model="accessForm.allow_preview" />
          <span style="margin-left: 10px; color: #909399; font-size: 12px">开启后未登录或无权限用户可看到部分内容</span>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="accessDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleBatchSetAccess" :loading="batchLoading">确定</el-button>
      </template>
    </el-dialog>

    <!-- 分享二维码弹窗：单页分享链接通过后端 /share-url/page/{id} 动态生成 -->
    <ShareQrcodeDialog
      v-model="shareDialogVisible"
      :url="shareInfo.url"
      :title="shareInfo.title"
      type="page"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, onUnmounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, View, CopyDocument, Search } from '@element-plus/icons-vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import request from '@/utils/request'
import ShareQrcodeDialog from '@/components/ShareQrcodeDialog.vue'

const tableData = ref<any[]>([])
const total = ref(0)
const selectedRows = ref<any[]>([])
const batchLoading = ref(false)
const accessDialogVisible = ref(false)
const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: ''
})
const dialogVisible = ref(false)
const dialogTitle = ref('新增页面')
const formRef = ref<FormInstance>()

// 分享弹窗相关状态
const shareDialogVisible = ref(false)
const shareInfo = reactive({
  url: '',
  title: ''
})

const form = reactive({
  id: 0,
  catid: 0,
  title: '',
  pagedir: '',
  keywords: '',
  description: '',
  content: '',
  updatetime: 0,
  access_type: 'free',
  access_group_ids: [] as number[],
  access_user_ids: '',
  allow_guest_preview: true,
  preview_length: 200
})

const accessForm = reactive({
  access_type: 'free',
  group_ids: [] as number[],
  user_ids: '',
  allow_preview: true
})

const groupList = ref<any[]>([])

const rules: FormRules = {
  title: [{ required: true, message: '请输入页面标题', trigger: 'blur' }]
}

const formatTimestamp = (timestamp: any) => {
  if (!timestamp) return '-'
  
  let ts: number
  if (typeof timestamp === 'string') {
    const trimmed = timestamp.trim()
    if (/^\d+$/.test(trimmed)) {
      ts = parseInt(trimmed, 10)
    } else {
      const parsed = Date.parse(timestamp)
      if (!isNaN(parsed)) {
        return new Date(parsed).toLocaleString('zh-CN')
      }
      return '-'
    }
  } else if (typeof timestamp === 'number') {
    ts = timestamp
  } else {
    return '-'
  }
  
  if (isNaN(ts)) return '-'
  
  let date: Date
  const tsStr = ts.toString()
  
  if (tsStr.length === 10) {
    date = new Date(ts * 1000)
  } else if (tsStr.length === 13) {
    date = new Date(ts)
  } else if (ts >= 1000000000000) {
    date = new Date(ts)
  } else {
    date = new Date(ts * 1000)
  }
  
  if (isNaN(date.getTime())) return '-'
  
  const pad = (n: number) => n.toString().padStart(2, '0')
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`
}

const loadData = async () => {
  try {
    const res = await request.get('/page/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.page = 1
  loadData()
}

const handleAdd = () => {
  dialogTitle.value = '新增页面'
  Object.assign(form, {
    id: 0,
    catid: 0,
    title: '',
    pagedir: '',
    keywords: '',
    description: '',
    content: '',
    updatetime: 0
  })
  dialogVisible.value = true
}

const handleEdit = async (row: any) => {
  dialogTitle.value = '编辑页面'
  Object.assign(form, row)
  
  try {
    const res = await request.get(`/content-access/get/page/${row.id}/page`)
    if (res.data && res.data.access_type) {
      form.access_type = res.data.access_type || 'free'
      const accessValue = res.data.access_value || []
      if (res.data.access_type === 'group') {
        form.access_group_ids = Array.isArray(accessValue) ? accessValue : []
      } else if (res.data.access_type === 'user') {
        form.access_user_ids = Array.isArray(accessValue) ? accessValue.join(',') : (accessValue || '')
      }
      form.allow_guest_preview = Boolean(res.data.allow_guest_preview ?? true)
      form.preview_length = Number(res.data.preview_length) || 200
    }
  } catch (error) {
    console.log('加载权限配置失败，使用默认值', error)
  }
  
  dialogVisible.value = true
}

const handleFormAccessTypeChange = () => {
  if (form.access_type === 'group') {
    form.access_group_ids = []
  } else if (form.access_type === 'user') {
    form.access_user_ids = ''
  }
}

const handleAccessTypeChange = () => {
  if (accessForm.access_type === 'group') {
    accessForm.group_ids = []
  } else if (accessForm.access_type === 'user') {
    accessForm.user_ids = ''
  }
}

const handleSelectionChange = (rows: any[]) => {
  selectedRows.value = rows
}

const clearSelection = () => {
  selectedRows.value = []
}

const handleBatchDelete = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除的单页')
    return
  }
  try {
    await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项单页吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/page/batchDelete', { ids })
    ElMessage.success('批量删除成功')
    clearSelection()
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm(`确定要删除单页「${row.title || row.id}」吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/page/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const loadGroups = async () => {
  try {
    const res = await request.get('/user-group/list', { params: { page: 1, limit: 100 } })
    groupList.value = res.data.list || []
  } catch (error) {
    console.error('加载会员组失败', error)
  }
}

const handleBatchSetAccess = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要设置权限的单页')
    return
  }
  if (accessForm.access_type === 'group' && accessForm.group_ids.length === 0) {
    ElMessage.warning('请选择至少一个会员组')
    return
  }
  if (accessForm.access_type === 'user' && !accessForm.user_ids.trim()) {
    ElMessage.warning('请输入用户ID')
    return
  }
  
  batchLoading.value = true
  try {
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/content-access/batch-set', {
      content_type: 'page',
      target_ids: ids,
      target_type: 'page',
      access_type: accessForm.access_type,
      access_value: accessForm.access_type === 'group' ? accessForm.group_ids : (accessForm.access_type === 'user' ? accessForm.user_ids.split(',').map((id: string) => parseInt(id.trim())).filter((id: number) => !isNaN(id)) : []),
      allow_guest_preview: accessForm.allow_preview,
      preview_length: 200
    })
    ElMessage.success('权限设置成功')
    accessDialogVisible.value = false
    accessForm.access_type = 'free'
    accessForm.group_ids = []
    accessForm.user_ids = ''
    accessForm.allow_preview = true
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    batchLoading.value = false
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/page/edit/${form.id}`, form)
          
          if (form.access_type) {
            await request.post('/content-access/save', {
              content_type: 'page',
              target_id: form.id,
              target_type: 'page',
              access_type: form.access_type,
              access_value: form.access_type === 'group' ? form.access_group_ids : (form.access_type === 'user' ? (form.access_user_ids || '').split(',').map((id: string) => parseInt(id.trim())).filter((id: number) => !isNaN(id)) : []),
              allow_guest_preview: form.allow_guest_preview,
              preview_length: form.preview_length
            })
          }
        } else {
          await request.post('/page/add', form)
        }
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      }
    }
  })
}

const getPagePreviewUrl = (row: any) => {
  const origin = window.location.origin
  return `${origin}/app/module/page/page-detail/${row.slug}`
}

const handlePreview = (row: any) => {
  const url = getPagePreviewUrl(row)
  window.open(url, '_blank')
}

const handleCopyLink = async (row: any) => {
  const url = getPagePreviewUrl(row)
  try {
    await navigator.clipboard.writeText(url)
    ElMessage.success('链接已复制到剪贴板')
  } catch (error) {
    const textarea = document.createElement('textarea')
    textarea.value = url
    textarea.style.position = 'fixed'
    textarea.style.opacity = '0'
    document.body.appendChild(textarea)
    textarea.select()
    document.execCommand('copy')
    document.body.removeChild(textarea)
    ElMessage.success('链接已复制到剪贴板')
  }
}

/**
 * 打开分享二维码弹窗
 *
 * 调用后端 /share-url/page/{id} 获取完整的前台访问链接（域名从模块配置读取），
 * 拿到 URL 后传递给 ShareQrcodeDialog 渲染二维码。
 */
const handleShare = async (row: any) => {
  try {
    const res = await request.get(`/share-url/page/${row.id}`)
    const url = res.data?.url
    if (!url) {
      ElMessage.error('未获取到分享链接，请稍后重试')
      return
    }
    shareInfo.url = url
    shareInfo.title = row.title || '未命名页面'
    shareDialogVisible.value = true
  } catch (error) {
    console.error('[PageList] 获取分享链接失败:', error)
    ElMessage.error('生成分享链接失败，请重试')
  }
}

onMounted(() => {
  loadData()
  loadGroups()
})

onUnmounted(() => {
  dialogVisible.value = false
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

.card-desc {
  font-size: 12px;
  color: #909399;
}

.query-area {
  margin-bottom: 16px;
  padding: 16px;
  background: #f8f9fb;
  border-radius: 8px;
}

.query-form {
  margin-bottom: 0;
}

.query-form :deep(.el-form-item) {
  margin-bottom: 0;
}

.batch-action-bar {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  margin-bottom: 16px;
  background: #ecf5ff;
  border: 1px solid #d9ecff;
  border-radius: 6px;
}

.batch-tip {
  color: #409eff;
  font-weight: 500;
  margin-right: 8px;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.editor-container {
  width: 100%;
  border: 1px solid #dcdfe6;
  border-radius: 4px;
}

.editor-container :deep(.ql-container) {
  height: 300px;
  font-size: 14px;
}

.editor-container :deep(.ql-toolbar) {
  border-top: none;
  border-left: none;
  border-right: none;
  border-bottom: 1px solid #dcdfe6;
  border-radius: 4px 4px 0 0;
}

.editor-container :deep(.ql-container.ql-snow) {
  border: none;
}

.editor-container :deep(.ql-editor) {
  min-height: 280px;
}
</style>
