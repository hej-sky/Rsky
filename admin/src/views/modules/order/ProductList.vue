<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">商品管理</span>
            <span class="card-desc">管理订单系统中的商品信息</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'orderproduct:add'">
            <el-icon><Plus /></el-icon>新增商品
          </el-button>
        </div>
      </template>
      
      <!-- 查询区域 -->
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input 
              v-model="queryForm.keyword" 
              placeholder="搜索商品名称、编号" 
              clearable 
              :prefix-icon="Search" 
              style="width: 240px" 
            />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.status" placeholder="商品状态" clearable style="width: 120px">
              <el-option label="全部" :value="''" />
              <el-option label="上架" :value="1" />
              <el-option label="下架" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>

      <!-- 批量操作栏 -->
      <div v-if="selectedRows.length > 0" class="batch-action-bar">
        <span class="batch-tip">已选择 {{ selectedRows.length }} 项</span>
        <el-button type="danger" size="small" @click="handleBatchDelete" v-permission="'orderproduct:batchDelete'">批量删除</el-button>
        <el-button size="small" @click="clearSelection">取消选择</el-button>
      </div>

      <!-- 商品列表表格 -->
      <el-table :data="tableData" style="width: 100%" stripe @selection-change="handleSelectionChange">
        <el-table-column type="selection" width="50" align="center" />
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="thumb" label="商品图片" width="100" align="center">
          <template #default="{ row }">
            <el-image 
              v-if="row.thumb" 
              :src="row.thumb" 
              fit="cover" 
              class="product-thumb" 
              :preview-src-list="[row.thumb]" 
              preview-teleported 
            />
            <span v-else class="text-muted">-</span>
          </template>
        </el-table-column>
        <el-table-column prop="name" label="商品名称" min-width="200" show-overflow-tooltip />
        <el-table-column prop="product_no" label="商品编号" width="120" show-overflow-tooltip />
        <el-table-column prop="price" label="价格" width="100" align="right">
          <template #default="{ row }">
            <span class="price-text">¥{{ row.price.toFixed(2) }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="stock" label="库存" width="90" align="center" />
        <el-table-column prop="sales" label="销量" width="90" align="center" />
        <el-table-column prop="status" label="状态" width="90" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '上架' : '下架' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="listorder" label="排序" width="80" align="center" />
        <el-table-column label="创建时间" width="170">
          <template #default="{ row }">
            {{ formatTimestamp(row.create_time) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="200" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'orderproduct:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'orderproduct:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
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

    <!-- 新增/编辑商品弹窗 -->
    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="800px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="商品名称" prop="name">
              <el-input v-model="form.name" placeholder="请输入商品名称" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="商品编号" prop="product_no">
              <el-input v-model="form.product_no" placeholder="请输入商品编号" />
            </el-form-item>
          </el-col>
        </el-row>
        
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="商品价格" prop="price">
              <el-input-number v-model="form.price" :min="0" :precision="2" :step="0.01" style="width: 100%" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="库存数量" prop="stock">
              <el-input-number v-model="form.stock" :min="0" :step="1" style="width: 100%" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="商品状态" prop="status">
              <el-radio-group v-model="form.status">
                <el-radio :value="1">上架</el-radio>
                <el-radio :value="0">下架</el-radio>
              </el-radio-group>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="排序" prop="listorder">
              <el-input-number v-model="form.listorder" :min="0" :max="255" style="width: 100%" />
            </el-form-item>
          </el-col>
        </el-row>

        <el-form-item label="商品图片" prop="thumb">
          <div class="thumb-upload-container">
            <el-upload
              class="thumb-uploader"
              action="#"
              :auto-upload="false"
              :show-file-list="false"
              :on-change="handleThumbChange"
              :before-upload="beforeThumbUpload"
              drag
            >
              <div v-if="form.thumb" class="thumb-preview">
                <el-image :src="form.thumb" fit="cover" class="thumb-image" :preview-src-list="[form.thumb]" />
                <div class="thumb-actions">
                  <el-button type="primary" size="small" @click.stop="handleRemoveThumb">移除</el-button>
                </div>
              </div>
              <div v-else class="thumb-placeholder">
                <el-icon class="thumb-icon"><Plus /></el-icon>
                <div class="thumb-text">点击或拖拽上传商品图片</div>
                <div class="thumb-hint">支持 jpg, png, gif, webp 格式,最大 10MB</div>
              </div>
            </el-upload>
          </div>
          <div v-if="uploadProgress > 0 && uploadProgress < 100" class="upload-progress">
            <el-progress :percentage="uploadProgress" :stroke-width="6" />
          </div>
        </el-form-item>

        <el-form-item label="商品描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入商品描述" />
        </el-form-item>

        <el-form-item label="商品详情" prop="content">
          <div class="editor-container">
            <QuillEditor v-model:content="form.content" contentType="html" theme="snow" toolbar="full" placeholder="请输入商品详情" />
          </div>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" :loading="submitting">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
/**
 * 商品管理列表页
 * 管理订单系统中的商品信息,包括新增、编辑、删除、上下架等操作
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Search } from '@element-plus/icons-vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import request from '@/utils/request'

// 表格数据
const tableData = ref<any[]>([])
const total = ref(0)

// 查询表单
const queryForm = reactive({
  page: 1,
  limit: 10,
  keyword: '',
  status: ''
})

// 弹窗相关
const dialogVisible = ref(false)
const dialogTitle = ref('新增商品')
const formRef = ref<FormInstance>()
const submitting = ref(false)
const uploadProgress = ref(0)

// 批量操作
const selectedRows = ref<any[]>([])

// 表单数据
const form = reactive({
  id: null as number | null,
  name: '',
  product_no: '',
  price: 0,
  stock: 0,
  thumb: '',
  description: '',
  content: '',
  status: 1,
  listorder: 0,
  sales: 0
})

// 表单验证规则
const rules: FormRules = {
  name: [{ required: true, message: '请输入商品名称', trigger: 'blur' }],
  price: [{ required: true, message: '请输入商品价格', trigger: 'blur' }],
  stock: [{ required: true, message: '请输入库存数量', trigger: 'blur' }]
}

// 格式化时间戳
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

// 加载商品列表
const loadData = async () => {
  try {
    const res = await request.get('/orderproduct/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

// 重置查询
const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.page = 1
  loadData()
}

// 重置表单
const resetForm = () => {
  Object.assign(form, {
    id: null,
    name: '',
    product_no: '',
    price: 0,
    stock: 0,
    thumb: '',
    description: '',
    content: '',
    status: 1,
    listorder: 0,
    sales: 0
  })
}

// 新增商品
const handleAdd = () => {
  dialogTitle.value = '新增商品'
  resetForm()
  dialogVisible.value = true
}

// 编辑商品
const handleEdit = async (row: any) => {
  dialogTitle.value = '编辑商品'
  Object.assign(form, row)
  dialogVisible.value = true
}

// 删除商品
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该商品吗?', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/orderproduct/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

// 批量删除
const handleBatchDelete = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除的商品')
    return
  }
  try {
    await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项商品吗?`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/orderproduct/batchDelete', { ids })
    ElMessage.success('批量删除成功')
    clearSelection()
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

// 表格多选回调
const handleSelectionChange = (rows: any[]) => {
  selectedRows.value = rows
}

// 清除多选
const clearSelection = () => {
  selectedRows.value = []
}

// 上传前验证
const beforeThumbUpload = (file: File) => {
  const isImage = file.type.startsWith('image/')
  const isLt10M = file.size / 1024 / 1024 < 10

  if (!isImage) {
    ElMessage.error('只能上传图片文件!')
    return false
  }
  if (!isLt10M) {
    ElMessage.error('图片大小不能超过 10MB!')
    return false
  }
  return true
}

// 处理图片上传
const handleThumbChange = async (file: any) => {
  const rawFile = file.raw
  if (!beforeThumbUpload(rawFile)) {
    return
  }

  uploadProgress.value = 0

  try {
    const formData = new FormData()
    formData.append('file', rawFile)

    const res = await request.post('/upload/image', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      },
      onUploadProgress: (progressEvent: any) => {
        if (progressEvent.total) {
          uploadProgress.value = Math.round((progressEvent.loaded * 100) / progressEvent.total)
        }
      }
    })

    if (res.code === 200 || res.code === 0) {
      form.thumb = res.data.url
      ElMessage.success('商品图片上传成功')
    } else {
      ElMessage.error(res.message || '上传失败')
    }
  } catch (error: any) {
    ElMessage.error(error.message || '上传失败,请重试')
  } finally {
    uploadProgress.value = 0
  }
}

// 移除图片
const handleRemoveThumb = () => {
  form.thumb = ''
}

// 提交表单
const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      submitting.value = true
      try {
        if (form.id) {
          await request.post(`/orderproduct/edit/${form.id}`, form)
        } else {
          await request.post('/orderproduct/add', form)
        }
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      } finally {
        submitting.value = false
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

.product-thumb {
  width: 60px;
  height: 60px;
  border-radius: 4px;
}

.price-text {
  color: #f56c6c;
  font-weight: 600;
}

.text-muted {
  color: #c0c4cc;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.thumb-upload-container {
  width: 100%;
}

.thumb-uploader {
  width: 100%;
}

.thumb-uploader :deep(.el-upload) {
  width: 100%;
  border: 1px dashed #d9d9d9;
  border-radius: 8px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: border-color 0.3s;
}

.thumb-uploader :deep(.el-upload:hover) {
  border-color: #667eea;
}

.thumb-preview {
  width: 100%;
  min-height: 150px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  position: relative;
}

.thumb-image {
  width: 100%;
  max-height: 200px;
  display: block;
}

.thumb-actions {
  margin-top: 10px;
}

.thumb-placeholder {
  padding: 40px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.thumb-icon {
  font-size: 40px;
  color: #c0c4cc;
  margin-bottom: 10px;
}

.thumb-text {
  color: #606266;
  font-size: 14px;
}

.thumb-hint {
  color: #909399;
  font-size: 12px;
  margin-top: 5px;
}

.upload-progress {
  margin-top: 10px;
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
