<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">单页面管理</span>
            <span class="card-desc">管理独立页面内容，如关于我们、联系方式等</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索标题、目录或关键词" clearable prefix-icon="Search" style="width: 240px" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="catid" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="页面标题" min-width="200" show-overflow-tooltip />
        <el-table-column prop="pagedir" label="页面目录" width="120" />
        <el-table-column prop="keywords" label="关键词" min-width="150" show-overflow-tooltip />
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column label="更新时间" width="170">
          <template #default="{ row }">
            {{ formatTimestamp(row.updatetime) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="200" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleShare(row)">分享</el-button>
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
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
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
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import request from '@/utils/request'
import ShareQrcodeDialog from '@/components/ShareQrcodeDialog.vue'

const tableData = ref<any[]>([])
const total = ref(0)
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
  catid: 0,
  title: '',
  pagedir: '',
  keywords: '',
  description: '',
  content: '',
  updatetime: 0
})

const rules: FormRules = {
  catid: [{ required: true, message: '请输入栏目ID', trigger: 'blur' }],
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

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑页面'
  Object.assign(form, row)
  dialogVisible.value = true
}

/**
 * 打开分享二维码弹窗
 *
 * 调用后端 /share-url/page/{id} 获取完整的前台访问链接（域名从模块配置读取），
 * 拿到 URL 后传递给 ShareQrcodeDialog 渲染二维码。
 */
const handleShare = async (row: any) => {
  try {
    const res = await request.get(`/share-url/page/${row.catid}`)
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

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/page/delete/${row.catid}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.catid) {
          await request.post(`/page/edit/${form.catid}`, form)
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