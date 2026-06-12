<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">留言管理</span>
            <span class="card-desc">查看和管理用户留言反馈</span>
          </div>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索标题、姓名或手机号" clearable :prefix-icon="Search" style="width: 240px" />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.ischeck" placeholder="审核状态" clearable style="width: 110px">
              <el-option label="全部" value="" />
              <el-option label="已审核" :value="1" />
              <el-option label="未审核" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item label="留言日期">
            <el-date-picker
              v-model="dateRange"
              type="daterange"
              range-separator="至"
              start-placeholder="开始日期"
              end-placeholder="结束日期"
              value-format="YYYY-MM-DD"
              style="width: 240px"
            />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadDataWithDate">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <div v-if="selectedRows.length > 0" class="batch-action-bar">
        <span class="batch-tip">已选择 {{ selectedRows.length }} 项</span>
        <el-button type="danger" size="small" @click="handleBatchDelete" v-permission="'guestbook:batchDelete'">批量删除</el-button>
        <el-button type="success" size="small" @click="handleBatchCheck(1)" v-permission="'guestbook:check'">审核通过</el-button>
        <el-button type="warning" size="small" @click="handleBatchCheck(0)" v-permission="'guestbook:check'">取消审核</el-button>
        <el-button size="small" @click="clearSelection">取消选择</el-button>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe @selection-change="handleSelectionChange">
        <el-table-column type="selection" width="50" align="center" />
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="留言标题" min-width="200" show-overflow-tooltip />
        <el-table-column prop="mobile" label="手机号" width="120" />
        <el-table-column prop="site" label="来源" min-width="200" />
        <el-table-column prop="ischeck" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.ischeck === 1 ? 'success' : 'warning'" effect="dark" round>
              {{ row.ischeck === 1 ? '已审核' : '未审核' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="booktime" label="留言时间" width="180" />
        <el-table-column label="操作" width="180" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleDetail(row)">详情</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handleReply(row)" v-permission="'guestbook:reply'">回复</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'guestbook:delete'">删除</el-button>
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
          background
        />
      </div>
    </el-card>

    <el-dialog v-model="detailDialogVisible" title="留言详情" width="600px" destroy-on-close>
      <div class="detail-info">
        <div class="detail-row">
          <span class="detail-label">留言标题：</span>
          <span class="detail-value">{{ detailRow.title }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">留言人：</span>
          <span class="detail-value">{{ detailRow.name }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">手机号：</span>
          <span class="detail-value">{{ detailRow.mobile || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">邮箱：</span>
          <span class="detail-value">{{ detailRow.email || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">QQ：</span>
          <span class="detail-value">{{ detailRow.qq || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">地址：</span>
          <span class="detail-value">{{ detailRow.address || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">留言时间：</span>
          <span class="detail-value">{{ detailRow.booktime }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">来源：</span>
          <span class="detail-value">{{ detailRow.site || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">审核状态：</span>
          <span class="detail-value">
            <el-tag :type="detailRow.ischeck === 1 ? 'success' : 'warning'" effect="dark" round>
              {{ detailRow.ischeck === 1 ? '已审核' : '未审核' }}
            </el-tag>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">留言内容：</span>
          <div class="detail-content">{{ detailRow.bookmsg }}</div>
        </div>
      </div>
      <template #footer>
        <el-button @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="dialogVisible" title="回复留言" width="500px" destroy-on-close>
      <div class="reply-info">
        <div class="reply-info-item">
          <span class="reply-label">留言人：</span>
          <span>{{ currentRow.name }}</span>
        </div>
        <div class="reply-info-item">
          <span class="reply-label">留言内容：</span>
          <span>{{ currentRow.bookmsg }}</span>
        </div>
      </div>
      <el-form :model="form" ref="formRef" label-width="80px" style="margin-top: 16px">
        <el-form-item label="回复内容" prop="reply">
          <el-input v-model="form.reply" type="textarea" :rows="4" placeholder="请输入回复内容" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">回复</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
/**
 * 留言管理列表页
 *
 * 已使用 useListPage 抽取：
 * - 列表加载、loading 状态、分页参数
 * - 关键词、审核状态筛选
 *
 * 暂未抽取（页面特有）：
 * - 日期范围：dateRange -> queryForm.start_date / end_date
 * - 批量删除 / 审核：调用的是专有的 batchDelete / batchSetStatus 接口
 * - 详情、回复弹窗：表单字段较简单，但交互流程独立
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
// 引入 Search 图标作为搜索框前缀图标（按需引入模式必须显式 import）
import { Search } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { useListPage } from '@/composables/useListPage'

// 日期范围选择器
const dateRange = ref<[string, string] | null>(null)
// 弹窗状态
const dialogVisible = ref(false)
const detailDialogVisible = ref(false)
// 详情与回复的当前行
const currentRow = ref<any>({})
const detailRow = ref<any>({})
// 回复表单
const form = reactive({ reply: '' })
// 表格多选行
const selectedRows = ref<any[]>([])

/**
 * 列表页通用逻辑
 *
 * 注意：queryForm 中会再追加 ischeck、start_date、end_date 三个字段，
 * useListPage 在 loadData 时会自动将非空字段拼装到请求参数里。
 */
const {
  tableData,
  total,
  loading,
  queryForm,
  loadData,
  resetFilter
} = useListPage({ apiUrl: '/guestbook/list' })

// 追加留言列表特有的查询字段
queryForm.ischeck = ''
queryForm.start_date = ''
queryForm.end_date = ''

/**
 * 重置查询条件
 *
 * 覆盖 useListPage 默认的 resetFilter，额外清理 dateRange
 */
const resetQuery = () => {
  resetFilter()
  dateRange.value = null
}

/**
 * 表格多选回调
 */
const handleSelectionChange = (rows: any[]) => {
  selectedRows.value = rows
}

/**
 * 清除当前多选
 */
const clearSelection = () => {
  selectedRows.value = []
}

/**
 * 批量删除
 */
const handleBatchDelete = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除的留言')
    return
  }
  try {
    await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项留言吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const ids = selectedRows.value.map((row) => row.id)
    await request.post('/guestbook/batchDelete', { ids })
    ElMessage.success('批量删除成功')
    clearSelection()
    loadData()
  } catch (error) {
    // 用户取消时不打印日志
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 批量审核 / 取消审核
 *
 * @param ischeck 1=通过，0=取消
 */
const handleBatchCheck = async (ischeck: number) => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要设置的留言')
    return
  }
  try {
    const ids = selectedRows.value.map((row) => row.id)
    await request.post('/guestbook/batchSetStatus', { ids, ischeck })
    ElMessage.success(ischeck === 1 ? '批量审核成功' : '批量取消审核成功')
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  }
}

/**
 * 查看留言详情
 */
const handleDetail = (row: any) => {
  detailRow.value = row
  detailDialogVisible.value = true
}

/**
 * 打开回复弹窗
 */
const handleReply = (row: any) => {
  currentRow.value = row
  form.reply = row.reply || ''
  dialogVisible.value = true
}

/**
 * 提交回复
 */
const handleSubmit = async () => {
  if (!form.reply) {
    ElMessage.warning('请输入回复内容')
    return
  }
  try {
    await request.post(`/guestbook/reply/${currentRow.value.id}`, form)
    ElMessage.success('回复成功')
    dialogVisible.value = false
    loadData()
  } catch (error) {
    console.error(error)
  }
}

/**
 * 删除单条留言
 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/guestbook/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    // 用户取消时不打印日志
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

// 包装 useListPage.loadData：调用前将 dateRange 同步到 queryForm
const loadDataWithDate = async () => {
  if (dateRange.value && dateRange.value.length === 2) {
    queryForm.start_date = dateRange.value[0]
    queryForm.end_date = dateRange.value[1]
  } else {
    queryForm.start_date = ''
    queryForm.end_date = ''
  }
  await loadData()
}

// 页面挂载后加载第一页
onMounted(() => {
  loadDataWithDate()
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

.reply-info {
  padding: 12px;
  background: #f8f9fb;
  border-radius: 8px;
}

.reply-info-item {
  margin-bottom: 8px;
}

.reply-info-item:last-child {
  margin-bottom: 0;
}

.reply-label {
  color: #909399;
  font-size: 13px;
}

.detail-info {
  padding: 16px;
}

.detail-row {
  display: flex;
  margin-bottom: 16px;
  align-items: flex-start;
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

.detail-content {
  color: #303133;
  font-size: 14px;
  flex: 1;
  line-height: 1.8;
  white-space: pre-wrap;
  word-break: break-all;
}
</style>