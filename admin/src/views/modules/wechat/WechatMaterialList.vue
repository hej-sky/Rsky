<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">素材管理</span>
            <span class="card-desc">管理微信公众号素材</span>
          </div>
          <div class="card-actions">
            <el-button type="primary" @click="handleUpload" v-permission="'wechat-material:upload'">
              <el-icon><Upload /></el-icon>上传素材
            </el-button>
            <el-button type="default" @click="handleSync">
              <el-icon><Refresh /></el-icon>同步素材
            </el-button>
          </div>
        </div>
      </template>

      <el-form :inline="true" :model="searchForm" class="search-form">
        <el-form-item label="素材类型">
          <el-select v-model="searchForm.type" placeholder="请选择类型" clearable>
            <el-option label="图片" :value="'image'" />
            <el-option label="语音" :value="'voice'" />
            <el-option label="视频" :value="'video'" />
            <el-option label="图文" :value="'news'" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="loadData">搜索</el-button>
        </el-form-item>
      </el-form>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="素材名称" min-width="150" />
        <el-table-column prop="type" label="素材类型" width="120" align="center">
          <template #default="{ row }">
            <el-tag :type="getTypeTagType(row.type)">{{ getTypeName(row.type) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="url" label="素材地址" min-width="300" show-overflow-tooltip />
        <el-table-column prop="media_id" label="媒体ID" min-width="200" show-overflow-tooltip />
        <el-table-column prop="update_time" label="更新时间" min-width="180" />
        <el-table-column label="预览" width="100" align="center">
          <template #default="{ row }">
            <el-button v-if="row.type === 'image' && (row.url || row.thumb_url)" type="primary" size="small" link @click="handlePreview(row)">预览</el-button>
            <span v-else>-</span>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="120" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-model:current-page="pagination.page"
        v-model:page-size="pagination.limit"
        :total="pagination.total"
        :page-sizes="[10, 20, 50, 100]"
        layout="total, sizes, prev, pager, next, jumper"
        @size-change="loadData"
        @current-change="loadData"
      />
    </el-card>

    <el-dialog v-model="uploadDialogVisible" title="上传素材" width="500px" destroy-on-close>
      <el-form :model="uploadForm" :rules="uploadRules" ref="uploadFormRef" label-width="100px">
        <el-form-item label="素材类型" prop="type">
          <el-select v-model="uploadForm.type" placeholder="请选择素材类型">
            <el-option label="图片" :value="'image'" />
            <el-option label="语音" :value="'voice'" />
            <el-option label="视频" :value="'video'" />
          </el-select>
        </el-form-item>
        <el-form-item label="素材文件" prop="file">
          <el-upload
            v-model:file-list="uploadForm.fileList"
            action="/wechat/material/upload"
            :auto-upload="false"
            :on-change="handleFileChange"
            accept="image/*,audio/*,video/*"
          >
            <el-button type="primary">选择文件</el-button>
          </el-upload>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="uploadDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmitUpload" v-permission="'wechat-material:upload'">上传</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="previewDialogVisible" title="图片预览" width="500px">
      <div class="preview-container" v-if="currentPreviewUrl">
        <img :src="currentPreviewUrl" alt="预览图片" class="preview-image" referrerpolicy="no-referrer" />
      </div>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { Upload, Refresh } from '@element-plus/icons-vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

const tableData = ref<any[]>([])
const uploadDialogVisible = ref(false)
const previewDialogVisible = ref(false)
const uploadFormRef = ref<FormInstance>()
const currentPreviewUrl = ref('')

const searchForm = reactive({
  type: ''
})

const pagination = reactive({
  page: 1,
  limit: 10,
  total: 0
})

const uploadForm = reactive({
  type: 'image',
  fileList: [] as any[]
})

const uploadRules: FormRules = {
  type: [{ required: true, message: '请选择素材类型', trigger: 'change' }]
}

const typeMap: Record<string, string> = {
  image: '图片',
  voice: '语音',
  video: '视频',
  news: '图文'
}

const getTypeName = (type: string) => typeMap[type] || type

const getTypeTagType = (type: string) => {
  if (type === 'image') return 'success'
  if (type === 'voice') return 'warning'
  if (type === 'video') return 'info'
  return 'primary'
}

const loadData = async () => {
  try {
    const res = await request.get('/wechat/material/list', {
      params: {
        page: pagination.page,
        limit: pagination.limit,
        type: searchForm.type
      }
    })
    tableData.value = res.data.list || res.data
    pagination.total = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

const handleUpload = () => {
  uploadForm.type = 'image'
  uploadForm.fileList = []
  uploadDialogVisible.value = true
}

const handleFileChange = () => {
}

const handleSubmitUpload = async () => {
  await uploadFormRef.value?.validate(async (valid) => {
    if (valid) {
      await requireWechatApi(async () => {
        try {
          const formData = new FormData()
          formData.append('type', uploadForm.type)
          if (uploadForm.fileList.length > 0) {
            formData.append('file', uploadForm.fileList[0].raw)
          }
          await request.post('/wechat/material/upload', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          })
          ElMessage.success('上传成功')
          uploadDialogVisible.value = false
          loadData()
        } catch (error) {
          console.error(error)
        }
      })
    }
  })
}

const handleSync = async () => {
  await requireWechatApi(async () => {
    try {
      await request.post('/wechat/material/sync')
      ElMessage.success('同步成功')
      loadData()
    } catch (error) {
      console.error(error)
    }
  })
}

const handlePreview = (row: any) => {
  currentPreviewUrl.value = row.url || row.thumb_url || ''
  previewDialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该素材吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/wechat/material/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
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

.card-actions {
  display: flex;
  gap: 8px;
}

.preview-container {
  display: flex;
  justify-content: center;
  padding: 20px;
}

.preview-image {
  max-width: 100%;
  max-height: 400px;
  object-fit: contain;
}
</style>