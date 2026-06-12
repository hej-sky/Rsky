<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">微信场景</span>
            <span class="card-desc">管理微信场景营销</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'wechat-scene:add'">
            <el-icon><Plus /></el-icon>新增场景
          </el-button>
        </div>
      </template>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="name" label="场景名称" width="150" />
        <el-table-column prop="scene_id" label="场景值" width="120" align="center" />
        <el-table-column prop="description" label="场景描述" min-width="200" show-overflow-tooltip />
        <el-table-column prop="qr_code" label="二维码" width="150" align="center">
          <template #default="{ row }">
            <el-button v-if="row.qr_code" type="text" @click="handlePreviewQr(row.qr_code)">查看二维码</el-button>
            <span v-else>未生成</span>
          </template>
        </el-table-column>
        <el-table-column prop="scan_count" label="扫码次数" width="120" align="center" />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" width="180" />
        <el-table-column label="操作" width="200" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleGenerateQr(row)">生成二维码</el-button>
            <el-divider direction="vertical" />
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="场景名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入场景名称" />
        </el-form-item>
        <el-form-item label="场景值" prop="scene_id">
          <el-input-number v-model="form.scene_id" :min="1" :max="100000" />
        </el-form-item>
        <el-form-item label="场景描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入场景描述" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" v-permission="'wechat-scene:edit'">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="qrDialogVisible" title="二维码预览" width="400px">
      <div class="qr-preview" v-if="currentQrCode">
        <img :src="currentQrCode" alt="二维码" class="qr-image" />
      </div>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { Plus } from '@element-plus/icons-vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

const tableData = ref<any[]>([])
const dialogVisible = ref(false)
const qrDialogVisible = ref(false)
const isEdit = ref(false)
const formRef = ref<FormInstance>()
const currentQrCode = ref('')

const form = reactive({
  id: null as number | null,
  name: '',
  scene_id: 0,
  description: '',
  qr_code: '',
  scan_count: 0,
  status: 1
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入场景名称', trigger: 'blur' }],
  scene_id: [{ required: true, message: '请输入场景值', trigger: 'blur' }]
}

const dialogTitle = computed(() => (isEdit.value ? '编辑场景' : '新增场景'))

const loadData = async () => {
  try {
    const res = await request.get('/wechat/scene/list')
    tableData.value = res.data.list || res.data
  } catch (error) {
    console.error(error)
  }
}

const handleAdd = () => {
  isEdit.value = false
  Object.assign(form, { id: null, name: '', scene_id: 0, description: '', qr_code: '', scan_count: 0, status: 1 })
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  isEdit.value = true
  Object.assign(form, row)
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该场景吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/wechat/scene/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleGenerateQr = async (row: any) => {
  await requireWechatApi(async () => {
    try {
      const res = await request.post(`/wechat/scene/generate/${row.id}`)
      ElMessage.success('二维码生成成功')
      loadData()
    } catch (error) {
      console.error(error)
    }
  })
}

const handlePreviewQr = (qrCode: string) => {
  currentQrCode.value = qrCode
  qrDialogVisible.value = true
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/wechat/scene/edit/${form.id}`, form)
        } else {
          await request.post('/wechat/scene/add', form)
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

.qr-preview {
  display: flex;
  justify-content: center;
  padding: 20px;
}

.qr-image {
  max-width: 100%;
  height: auto;
}
</style>