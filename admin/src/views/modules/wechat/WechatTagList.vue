<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">标签管理</span>
            <span class="card-desc">管理微信公众号粉丝标签</span>
          </div>
          <div class="card-actions">
            <el-button type="primary" @click="handleSync" v-permission="'wechat-tag:sync'">
              <el-icon><Refresh /></el-icon>同步标签
            </el-button>
            <el-button type="success" @click="handleCreate">
              <el-icon><Plus /></el-icon>创建标签
            </el-button>
          </div>
        </div>
      </template>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="tag_id" label="标签ID（微信）" width="140" align="center" />
        <el-table-column prop="name" label="标签名称" min-width="160" />
        <el-table-column prop="count" label="粉丝数量" width="120" align="center" />
        <el-table-column prop="created_at" label="创建时间" width="180" />
        <el-table-column prop="updated_at" label="更新时间" width="180" />
        <el-table-column label="操作" width="260" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'wechat-tag:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleViewUsers(row)">查看粉丝</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handleScanTag(row)">扫码打标</el-button>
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

    <!-- 创建/编辑标签对话框 -->
    <el-dialog
      v-model="tagDialogVisible"
      :title="isEdit ? '编辑标签' : '创建标签'"
      width="500px"
      destroy-on-close
    >
      <el-form ref="tagFormRef" :model="tagForm" :rules="tagRules" label-width="80px">
        <el-form-item label="标签名称" prop="name">
          <el-input
            v-model="tagForm.name"
            placeholder="请输入标签名称"
            maxlength="30"
            show-word-limit
            clearable
          />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="tagDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="submitTagForm" :loading="tagSubmitting" v-permission="'wechat-tag:edit'">确定</el-button>
      </template>
    </el-dialog>

    <!-- 查看粉丝对话框 -->
    <el-dialog v-model="usersDialogVisible" title="标签粉丝列表" width="700px" destroy-on-close>
      <div class="users-dialog-header">
        <span>标签：<strong>{{ currentTag?.name }}</strong></span>
        <span class="users-count">共 {{ usersTotal }} 位粉丝</span>
      </div>
      <el-table :data="tagUsersData" stripe max-height="400">
        <el-table-column prop="openid" label="OpenID" min-width="240" show-overflow-tooltip>
          <template #default="{ row }">
            <div class="openid-cell">
              <span>{{ row }}</span>
              <el-button type="primary" size="small" link @click="handleCopyOpenid(row)">
                <el-icon><CopyDocument /></el-icon>复制
              </el-button>
            </div>
          </template>
        </el-table-column>
      </el-table>
      <div class="users-pagination-area" v-if="usersTotal > 100">
        <el-pagination
          v-model:current-page="usersPage"
          :page-size="100"
          :total="usersTotal"
          layout="prev, pager, next"
          @current-change="loadTagUsers"
          background
        />
      </div>
      <template #footer>
        <el-button @click="usersDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>

    <!-- 扫码打标对话框 -->
    <el-dialog v-model="scanTagDialogVisible" title="扫码打标" width="600px" destroy-on-close>
      <el-form :model="scanTagForm" label-width="80px">
        <el-form-item label="OpenID">
          <el-input v-model="scanTagForm.openid" placeholder="请输入用户openid" clearable />
        </el-form-item>
        <el-form-item label="选择标签">
          <el-select v-model="scanTagForm.tag_id" placeholder="请选择标签" style="width: 100%">
            <el-option
              v-for="tag in tableData"
              :key="tag.id"
              :label="tag.name"
              :value="tag.tag_id"
            />
          </el-select>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="scanTagDialogVisible = false">取消</el-button>
        <el-button type="success" @click="handleTagUser" :loading="scanTagSubmitting">
          <el-icon><Check /></el-icon>打标
        </el-button>
        <el-button type="warning" @click="handleUntagUser" :loading="scanTagSubmitting">
          <el-icon><Close /></el-icon>去标
        </el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Refresh, Plus, CopyDocument, Check, Close } from '@element-plus/icons-vue'
import type { FormInstance, FormRules } from 'element-plus'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

// 表格数据
const tableData = ref<any[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 20
})

// 标签表单相关
const tagDialogVisible = ref(false)
const isEdit = ref(false)
const tagFormRef = ref<FormInstance>()
const tagForm = reactive({
  id: 0,
  name: ''
})
const tagRules: FormRules = {
  name: [
    { required: true, message: '请输入标签名称', trigger: 'blur' },
    { max: 30, message: '标签名称不能超过30个字符', trigger: 'blur' }
  ]
}
const tagSubmitting = ref(false)

// 查看粉丝相关
const usersDialogVisible = ref(false)
const currentTag = ref<any>(null)
const tagUsersData = ref<string[]>([])
const usersTotal = ref(0)
const usersPage = ref(1)
let nextOpenid = ref('')

// 扫码打标相关
const scanTagDialogVisible = ref(false)
const scanTagForm = reactive({
  openid: '',
  tag_id: 0
})
const scanTagSubmitting = ref(false)

/**
 * 加载标签列表
 */
const loadData = async () => {
  try {
    const res = await wechatApi.tag.list({
      page: queryForm.page,
      limit: queryForm.limit
    })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

/**
 * 同步标签
 */
const handleSync = async () => {
  requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm('确定要同步微信标签吗？', '提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      })
      const res = await wechatApi.tag.sync()
      ElMessage.success(res.message || '同步成功')
      loadData()
    } catch (error) {
      if (error !== 'cancel') {
        console.error(error)
      }
    }
  })
}

/**
 * 打开创建标签对话框
 */
const handleCreate = () => {
  isEdit.value = false
  tagForm.id = 0
  tagForm.name = ''
  tagDialogVisible.value = true
}

/**
 * 打开编辑标签对话框
 */
const handleEdit = (row: any) => {
  isEdit.value = true
  tagForm.id = row.id
  tagForm.name = row.name
  tagDialogVisible.value = true
}

/**
 * 提交标签表单
 */
const submitTagForm = async () => {
  if (!tagFormRef.value) return

  await tagFormRef.value.validate(async (valid) => {
    if (!valid) return

    requireWechatApi(async () => {
      tagSubmitting.value = true
      try {
        if (isEdit.value) {
          await wechatApi.tag.update({
            id: tagForm.id,
            name: tagForm.name
          })
          ElMessage.success('更新成功')
        } else {
          await wechatApi.tag.create({
            name: tagForm.name
          })
          ElMessage.success('创建成功')
        }
        tagDialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      } finally {
        tagSubmitting.value = false
      }
    })
  })
}

/**
 * 删除标签
 */
const handleDelete = async (row: any) => {
  requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm(
        `确定要删除标签 "${row.name}" 吗？`,
        '确认删除',
        {
          confirmButtonText: '确定',
          cancelButtonText: '取消',
          type: 'warning'
        }
      )
      await wechatApi.tag.delete(row.id)
      ElMessage.success('删除成功')
      loadData()
    } catch (error) {
      if (error !== 'cancel') {
        console.error(error)
      }
    }
  })
}

/**
 * 查看标签粉丝
 */
const handleViewUsers = (row: any) => {
  currentTag.value = row
  usersPage.value = 1
  nextOpenid.value = ''
  usersDialogVisible.value = true
  loadTagUsers()
}

/**
 * 加载标签粉丝列表
 */
const loadTagUsers = async () => {
  if (!currentTag.value) return

  try {
    const params: { tag_id: number; next_openid?: string } = {
      tag_id: currentTag.value.tag_id
    }
    // 微信API分页使用next_openid
    if (usersPage.value > 1 && nextOpenid.value) {
      params.next_openid = nextOpenid.value
    }

    const res = await wechatApi.tag.getUserByTag(params)
    const data = res.data || {}
    tagUsersData.value = data.openid_list || []
    usersTotal.value = data.total || 0
    nextOpenid.value = data.next_openid || ''
  } catch (error) {
    console.error(error)
  }
}

/**
 * 复制openid
 */
const handleCopyOpenid = async (openid: string) => {
  try {
    await navigator.clipboard.writeText(openid)
    ElMessage.success('已复制到剪贴板')
  } catch {
    // 降级处理
    const textarea = document.createElement('textarea')
    textarea.value = openid
    textarea.style.position = 'fixed'
    textarea.style.opacity = '0'
    document.body.appendChild(textarea)
    textarea.select()
    document.execCommand('copy')
    document.body.removeChild(textarea)
    ElMessage.success('已复制到剪贴板')
  }
}

/**
 * 打开扫码打标对话框
 */
const handleScanTag = (row?: any) => {
  scanTagForm.openid = ''
  scanTagForm.tag_id = row?.tag_id || 0
  scanTagDialogVisible.value = true
}

/**
 * 执行打标
 */
const handleTagUser = async () => {
  if (!scanTagForm.openid || !scanTagForm.tag_id) {
    ElMessage.warning('请填写openid并选择标签')
    return
  }

  requireWechatApi(async () => {
    scanTagSubmitting.value = true
    try {
      await wechatApi.tag.tagUser({
        openid: scanTagForm.openid,
        tag_id: scanTagForm.tag_id
      })
      ElMessage.success('打标成功')
      scanTagDialogVisible.value = false
      loadData()
    } catch (error) {
      console.error(error)
    } finally {
      scanTagSubmitting.value = false
    }
  })
}

/**
 * 执行去标
 */
const handleUntagUser = async () => {
  if (!scanTagForm.openid || !scanTagForm.tag_id) {
    ElMessage.warning('请填写openid并选择标签')
    return
  }

  requireWechatApi(async () => {
    scanTagSubmitting.value = true
    try {
      await wechatApi.tag.untagUser({
        openid: scanTagForm.openid,
        tag_id: scanTagForm.tag_id
      })
      ElMessage.success('去标成功')
      scanTagDialogVisible.value = false
      loadData()
    } catch (error) {
      console.error(error)
    } finally {
      scanTagSubmitting.value = false
    }
  })
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.page {
  width: 100%;
}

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

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.openid-cell {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
}

.users-dialog-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
  padding: 8px 12px;
  background: #f5f7fa;
  border-radius: 4px;
}

.users-count {
  color: #909399;
  font-size: 14px;
}

.users-pagination-area {
  display: flex;
  justify-content: center;
  margin-top: 16px;
}
</style>
