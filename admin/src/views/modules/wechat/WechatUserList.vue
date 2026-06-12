<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">粉丝管理</span>
            <span class="card-desc">管理微信公众号关注粉丝</span>
          </div>
          <div class="card-actions">
            <el-button type="primary" @click="handleSync" v-permission="'wechatuser:sync'">
              <el-icon><Refresh /></el-icon>同步粉丝
            </el-button>
          </div>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索昵称或OpenID" clearable :prefix-icon="Search" style="width: 200px" />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.status" placeholder="关注状态" clearable style="width: 120px">
              <el-option label="全部" value="" />
              <el-option label="已关注" :value="1" />
              <el-option label="已取消" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="openid" label="OpenID" min-width="180" show-overflow-tooltip />
        <el-table-column prop="nickname" label="昵称" min-width="140">
          <template #default="{ row }">
            <div class="user-cell">
              <el-avatar :size="28" :src="row.headimgurl" class="user-avatar">{{ row.nickname?.charAt(0) }}</el-avatar>
              <span>{{ row.nickname || '-' }}</span>
            </div>
          </template>
        </el-table-column>
        <el-table-column prop="sex_text" label="性别" width="80" align="center" />
        <el-table-column prop="subscribe_time" label="关注时间" width="180" />
        <el-table-column prop="status_text" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status_text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="关联用户" min-width="180">
          <template #default="{ row }">
            <div v-if="row.bound_user" class="bound-user-cell">
              <el-icon color="#67C23A"><Link /></el-icon>
              <span class="bound-user-name">{{ row.bound_user.nickname || row.bound_user.username }}</span>
              <el-button type="primary" size="small" link @click="handleUnbind(row)" v-permission="'wechatuser:unbind'">解绑</el-button>
            </div>
            <el-tag v-else type="info" size="small" effect="plain">未关联</el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleView(row)">查看</el-button>
            <el-divider direction="vertical" />
            <el-button v-if="!row.bound_user" type="success" size="small" link @click="handleBind(row)" v-permission="'wechatuser:bind'">关联</el-button>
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

    <!-- 粉丝详情对话框 -->
    <el-dialog v-model="detailDialogVisible" title="粉丝详情" width="600px" destroy-on-close>
      <div class="detail-info">
        <div class="detail-row">
          <span class="detail-label">昵称：</span>
          <span class="detail-value">{{ detailRow.nickname || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">OpenID：</span>
          <span class="detail-value">{{ detailRow.openid }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">头像：</span>
          <span class="detail-value">
            <el-avatar :size="48" :src="detailRow.headimgurl" />
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">性别：</span>
          <span class="detail-value">{{ detailRow.sex_text }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">省份：</span>
          <span class="detail-value">{{ detailRow.province || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">城市：</span>
          <span class="detail-value">{{ detailRow.city || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">关注时间：</span>
          <span class="detail-value">{{ detailRow.subscribe_time }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">状态：</span>
          <span class="detail-value">
            <el-tag :type="detailRow.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ detailRow.status_text }}
            </el-tag>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">UnionID：</span>
          <span class="detail-value">{{ detailRow.unionid || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">备注：</span>
          <span class="detail-value">{{ detailRow.remark || '-' }}</span>
        </div>
        <div class="detail-row" v-if="detailRow.bound_user">
          <span class="detail-label">关联用户：</span>
          <span class="detail-value">
            <el-tag type="success" effect="plain">
              <el-icon><Link /></el-icon>
              {{ detailRow.bound_user.nickname || detailRow.bound_user.username }}
            </el-tag>
          </span>
        </div>
      </div>
      <template #footer>
        <el-button @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>

    <!-- 关联用户对话框 -->
    <el-dialog v-model="bindDialogVisible" title="关联用户" width="500px" destroy-on-close>
      <div class="bind-dialog-content">
        <p class="bind-tip">为粉丝 <strong>{{ currentWechatUser?.nickname || currentWechatUser?.openid }}</strong> 关联系统用户</p>
        <el-input
          v-model="bindSearchKeyword"
          placeholder="搜索用户名/昵称/邮箱/手机号"
          clearable
          @input="handleSearchUsers"
          :prefix-icon="Search"
        />
        <el-table
          :data="searchUserResults"
          style="width: 100%; margin-top: 12px"
          stripe
          max-height="300"
          @row-click="handleSelectUser"
          highlight-current-row
        >
          <el-table-column prop="id" label="ID" width="60" align="center" />
          <el-table-column prop="username" label="用户名" min-width="100" />
          <el-table-column prop="nickname" label="昵称" min-width="100" />
          <el-table-column label="状态" width="80" align="center">
            <template #default="{ row }">
              <el-tag v-if="row.is_bound" type="warning" size="small">已关联</el-tag>
              <el-tag v-else type="success" size="small">可用</el-tag>
            </template>
          </el-table-column>
        </el-table>
        <div v-if="searchUserResults.length === 0 && bindSearchKeyword" class="empty-tip">
          未找到匹配的用户
        </div>
      </div>
      <template #footer>
        <el-button @click="bindDialogVisible = false">取消</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Refresh, Link, Search } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 20,
  keyword: '',
  status: ''
})
const detailDialogVisible = ref(false)
const detailRow = ref<any>({})

// 关联用户相关
const bindDialogVisible = ref(false)
const currentWechatUser = ref<any>(null)
const bindSearchKeyword = ref('')
const searchUserResults = ref<any[]>([])

const loadData = async () => {
  try {
    const res = await request.get('/wechatuser/list', { params: queryForm })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

const resetQuery = () => {
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.page = 1
  loadData()
}

const handleView = (row: any) => {
  detailRow.value = row
  detailDialogVisible.value = true
}

const handleSync = async () => {
  try {
    await ElMessageBox.confirm('确定要同步微信粉丝吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const res = await request.post('/wechatuser/sync')
    ElMessage.success(res.message || '同步成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 打开关联用户对话框
 */
const handleBind = (row: any) => {
  currentWechatUser.value = row
  bindSearchKeyword.value = ''
  searchUserResults.value = []
  bindDialogVisible.value = true
}

/**
 * 搜索可关联的用户
 */
const handleSearchUsers = async () => {
  if (!bindSearchKeyword.value) {
    searchUserResults.value = []
    return
  }
  try {
    const res = await request.get('/wechatuser/search-users', {
      params: { keyword: bindSearchKeyword.value, limit: 20 }
    })
    searchUserResults.value = res.data.list || []
  } catch (error) {
    console.error(error)
  }
}

/**
 * 选择用户进行关联
 */
const handleSelectUser = async (user: any) => {
  if (!currentWechatUser.value) return

  try {
    await ElMessageBox.confirm(
      `确定要将粉丝 "${currentWechatUser.value.nickname}" 关联到用户 "${user.nickname || user.username}" 吗？`,
      '确认关联',
      {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      }
    )
    const res = await request.post('/wechatuser/bind', {
      wechat_user_id: currentWechatUser.value.id,
      user_id: user.id
    })
    ElMessage.success(res.message || '关联成功')
    bindDialogVisible.value = false
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 解除关联
 */
const handleUnbind = async (row: any) => {
  const userName = row.bound_user?.nickname || row.bound_user?.username || '未知用户'
  try {
    await ElMessageBox.confirm(
      `确定要解除粉丝 "${row.nickname}" 与用户 "${userName}" 的关联吗？`,
      '确认解绑',
      {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      }
    )
    const res = await request.post('/wechatuser/unbind', {
      wechat_user_id: row.id
    })
    ElMessage.success(res.message || '解绑成功')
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

.query-area {
  margin-bottom: 16px;
}

.query-form {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.user-cell {
  display: flex;
  align-items: center;
  gap: 8px;
}

.user-avatar {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: #fff;
  font-size: 12px;
  font-weight: 600;
  flex-shrink: 0;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.detail-info {
  padding: 16px;
}

.detail-row {
  display: flex;
  margin-bottom: 16px;
  align-items: center;
}

.detail-row:last-child {
  margin-bottom: 0;
}

.detail-label {
  color: #909399;
  font-size: 14px;
  width: 100px;
  flex-shrink: 0;
}

.detail-value {
  color: #303133;
  font-size: 14px;
  flex: 1;
}

.bound-user-cell {
  display: flex;
  align-items: center;
  gap: 6px;
}

.bound-user-name {
  flex: 1;
  color: #67C23A;
  font-weight: 500;
}

.bind-dialog-content {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.bind-tip {
  margin: 0 0 8px 0;
  color: #606266;
  font-size: 14px;
}

.empty-tip {
  text-align: center;
  color: #909399;
  padding: 16px 0;
  font-size: 14px;
}
</style>
