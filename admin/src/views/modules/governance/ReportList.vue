<template>
  <div class="governance-report-list">
    <el-card class="box-card">
      <template #header>
        <div class="card-header">
          <span>交付检查报告</span>
          <el-button type="primary" @click="handleQualityGate" size="small">执行质量门禁</el-button>
        </div>
      </template>

      <!-- 搜索表单 -->
      <el-form :model="searchForm" inline size="small">
        <el-form-item label="总体结论">
          <el-select v-model="searchForm.overall_result" placeholder="全部" clearable>
            <el-option label="通过" :value="0" />
            <el-option label="有条件通过" :value="1" />
            <el-option label="失败" :value="2" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch" size="small">查询</el-button>
          <el-button @click="handleReset" size="small">重置</el-button>
        </el-form-item>
      </el-form>

      <!-- 数据表格 -->
      <el-table :data="tableData" v-loading="loading" style="width: 100%">
        <el-table-column prop="code" label="报告编号" width="120" />
        <el-table-column prop="scope" label="检查范围" width="100" />
        <el-table-column prop="check_time" label="检查时间" width="160" />
        <el-table-column prop="overall_result" label="总体结论" width="100">
          <template #default="scope">
            <el-tag size="small" :type="getResultType(scope.row.overall_result)">{{ getResultLabel(scope.row.overall_result) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="200" fixed="right">
          <template #default="scope">
            <el-button size="small" @click="handleDetail(scope.row)">详情</el-button>
            <el-button size="small" @click="handleCompare(scope.row)" type="primary">对比</el-button>
            <el-button size="small" @click="handleDelete(scope.row)" type="danger">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <el-pagination
        v-model:currentPage="pagination.page"
        v-model:page-size="pagination.pageSize"
        :total="pagination.total"
        layout="total, prev, pager, next, jumper"
        @size-change="handleSizeChange"
        @current-change="handleCurrentChange"
        style="margin-top: 20px; text-align: right"
      />
    </el-card>

    <!-- 详情弹窗 -->
    <el-dialog v-model="detailDialogVisible" title="报告详情" width="800px">
      <el-descriptions :column="2" border>
        <el-descriptions-item label="报告编号">{{ detailForm.code }}</el-descriptions-item>
        <el-descriptions-item label="检查范围">{{ detailForm.scope }}</el-descriptions-item>
        <el-descriptions-item label="检查时间">{{ detailForm.check_time }}</el-descriptions-item>
        <el-descriptions-item label="总体结论">
          <el-tag :type="getResultType(detailForm.overall_result)">{{ getResultLabel(detailForm.overall_result) }}</el-tag>
        </el-descriptions-item>
      </el-descriptions>

      <div v-if="detailItems.length > 0" class="detail-items">
        <h4>检查项详情</h4>
        <div v-for="item in detailItems" :key="item.id" class="detail-item">
          <div class="item-header">
            <span>{{ item.item_name }}</span>
            <el-tag :type="item.result === 0 ? 'success' : 'danger'">{{ item.result === 0 ? '通过' : '不通过' }}</el-tag>
          </div>
          <div v-if="item.evidence" class="item-evidence">
            证据：{{ item.evidence }}
          </div>
        </div>
      </div>

      <template #footer>
        <el-button size="small" @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script lang="ts" setup>
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { getReportList, getReportDetail, deleteReport, compareReport } from '@/api/governance/delivery'
import { useRouter } from 'vue-router'

const router = useRouter()

const loading = ref(false)
const detailDialogVisible = ref(false)

const searchForm = reactive({
  overall_result: ''
})

const pagination = reactive({
  page: 1,
  pageSize: 10,
  total: 0
})

/** 交付检查报告（与后端 governance_reports 表对应） */
interface ReportItem {
  id: number
  code: string
  scope: string
  check_time: string
  overall_result: number
  summary?: string
}

/** 报告下的门禁检查项 */
interface ReportCheckItem {
  id: number
  item_name: string
  item_code?: string
  result: number
  evidence?: string
}

const tableData = ref<ReportItem[]>([])
const detailForm = ref<Partial<ReportItem>>({})
const detailItems = ref<ReportCheckItem[]>([])

function getResultType(result?: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' {
  if (result === undefined) return 'info'
  const map: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    0: 'success',
    1: 'warning',
    2: 'danger'
  }
  return map[result] || 'info'
}

function getResultLabel(result?: number) {
  if (result === undefined) return '未知'
  const map: Record<number, string> = {
    0: '通过',
    1: '有条件通过',
    2: '失败'
  }
  return map[result] || '未知'
}

async function fetchData() {
  loading.value = true
  try {
    const res = await getReportList({
      page: pagination.page,
      limit: pagination.pageSize,
      overall_result: searchForm.overall_result || undefined
    })
    tableData.value = res.data.list || []
    pagination.total = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

function handleSearch() {
  pagination.page = 1
  fetchData()
}

function handleReset() {
  searchForm.overall_result = ''
  pagination.page = 1
  fetchData()
}

function handleSizeChange() {
  fetchData()
}

function handleCurrentChange() {
  fetchData()
}

async function handleDetail(row: any) {
  try {
    const res = await getReportDetail(row.id)
    detailForm.value = res.data.report || {}
    detailItems.value = res.data.items || []
    detailDialogVisible.value = true
  } catch (error) {
    console.error(error)
  }
}

async function handleCompare(row: any) {
  try {
    const res = await compareReport(row.id)
    ElMessage.success('对比完成')
    console.log('对比结果:', res.data)
  } catch (error) {
    console.error(error)
  }
}

async function handleDelete(row: any) {
  try {
    await ElMessageBox.confirm('确定要删除该报告吗？', '提示', { type: 'warning' })
    await deleteReport(row.id)
    ElMessage.success('删除成功')
    fetchData()
  } catch {
    // 取消删除
  }
}

function handleQualityGate() {
  router.push('/module/governance/quality-gate')
}

onMounted(() => {
  fetchData()
})
</script>

<style scoped>
.governance-report-list {
  padding: 20px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.detail-items {
  margin-top: 20px;
}

.detail-items h4 {
  margin-bottom: 10px;
}

.detail-item {
  margin-bottom: 15px;
  padding: 10px;
  border: 1px solid #e4e7ed;
  border-radius: 4px;
}

.item-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 5px;
}

.item-evidence {
  color: #606266;
  font-size: 14px;
}
</style>