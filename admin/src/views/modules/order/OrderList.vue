<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">订单管理</span>
            <span class="card-desc">管理用户提交的订单信息</span>
          </div>
        </div>
      </template>
      
      <!-- 查询区域 -->
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-input 
              v-model="queryForm.order_no" 
              placeholder="搜索订单号" 
              clearable 
              :prefix-icon="Search" 
              style="width: 200px" 
            />
          </el-form-item>
          <el-form-item>
            <el-input 
              v-model="queryForm.keyword" 
              placeholder="搜索用户姓名、手机号" 
              clearable 
              style="width: 200px" 
            />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.status" placeholder="订单状态" clearable style="width: 120px">
              <el-option label="全部" :value="''" />
              <el-option label="待支付" :value="0" />
              <el-option label="已支付" :value="1" />
              <el-option label="已取消" :value="2" />
              <el-option label="已退款" :value="3" />
            </el-select>
          </el-form-item>
          <el-form-item label="下单日期">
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

      <!-- 订单列表表格 -->
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="order_no" label="订单号" width="180" show-overflow-tooltip />
        <el-table-column prop="user_name" label="用户姓名" width="120" />
        <el-table-column prop="mobile" label="手机号" width="120" />
        <el-table-column label="商品信息" min-width="250" show-overflow-tooltip>
          <template #default="{ row }">
            <div v-for="item in row.items" :key="item.id" class="order-item-info">
              {{ item.product_name }} × {{ item.quantity }}
            </div>
          </template>
        </el-table-column>
        <el-table-column prop="total_amount" label="订单金额" width="110" align="right">
          <template #default="{ row }">
            <span class="price-text">¥{{ row.total_amount.toFixed(2) }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="pay_amount" label="实付金额" width="110" align="right">
          <template #default="{ row }">
            <span class="price-text">¥{{ row.pay_amount.toFixed(2) }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="getStatusType(row.status)" effect="dark" round>
              {{ getStatusText(row.status) }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="pay_type" label="支付方式" width="100" align="center">
          <template #default="{ row }">
            {{ getPayTypeText(row.pay_type) }}
          </template>
        </el-table-column>
        <el-table-column label="下单时间" width="170">
          <template #default="{ row }">
            {{ formatTimestamp(row.create_time) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="150" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleDetail(row)">详情</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'order:delete'">删除</el-button>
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

    <!-- 订单详情弹窗 -->
    <el-dialog v-model="detailDialogVisible" title="订单详情" width="800px" destroy-on-close>
      <div class="order-detail">
        <el-descriptions :column="2" border>
          <el-descriptions-item label="订单号">{{ detailRow.order_no }}</el-descriptions-item>
          <el-descriptions-item label="订单状态">
            <el-tag :type="getStatusType(detailRow.status)" effect="dark" round>
              {{ getStatusText(detailRow.status) }}
            </el-tag>
          </el-descriptions-item>
          <el-descriptions-item label="用户姓名">{{ detailRow.user_name }}</el-descriptions-item>
          <el-descriptions-item label="手机号">{{ detailRow.mobile }}</el-descriptions-item>
          <el-descriptions-item label="收货地址" :span="2">{{ detailRow.address }}</el-descriptions-item>
          <el-descriptions-item label="订单备注" :span="2">{{ detailRow.remark || '-' }}</el-descriptions-item>
          <el-descriptions-item label="订单金额">
            <span class="price-text">¥{{ detailRow.total_amount.toFixed(2) }}</span>
          </el-descriptions-item>
          <el-descriptions-item label="实付金额">
            <span class="price-text">¥{{ detailRow.pay_amount.toFixed(2) }}</span>
          </el-descriptions-item>
          <el-descriptions-item label="支付方式">{{ getPayTypeText(detailRow.pay_type) }}</el-descriptions-item>
          <el-descriptions-item label="支付时间">{{ formatTimestamp(detailRow.pay_time) }}</el-descriptions-item>
          <el-descriptions-item label="下单时间">{{ formatTimestamp(detailRow.create_time) }}</el-descriptions-item>
          <el-descriptions-item label="更新时间">{{ formatTimestamp(detailRow.update_time) }}</el-descriptions-item>
        </el-descriptions>

        <el-divider content-position="left">商品信息</el-divider>

        <el-table :data="detailRow.items" style="width: 100%">
          <el-table-column prop="product_name" label="商品名称" min-width="200" />
          <el-table-column prop="product_thumb" label="商品图片" width="100" align="center">
            <template #default="{ row }">
              <el-image 
                v-if="row.product_thumb" 
                :src="row.product_thumb" 
                fit="cover" 
                class="product-thumb" 
              />
              <span v-else class="text-muted">-</span>
            </template>
          </el-table-column>
          <el-table-column prop="price" label="单价" width="100" align="right">
            <template #default="{ row }">
              <span class="price-text">¥{{ row.price.toFixed(2) }}</span>
            </template>
          </el-table-column>
          <el-table-column prop="quantity" label="数量" width="80" align="center" />
          <el-table-column label="小计" width="100" align="right">
            <template #default="{ row }">
              <span class="price-text">¥{{ (row.price * row.quantity).toFixed(2) }}</span>
            </template>
          </el-table-column>
        </el-table>

        <div class="order-total">
          <span>商品总额：</span>
          <span class="price-text">¥{{ detailRow.total_amount.toFixed(2) }}</span>
        </div>
      </div>
      <template #footer>
        <el-button @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
/**
 * 订单管理列表页
 * 管理用户提交的订单信息,包括查看订单详情、删除订单等操作
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Search } from '@element-plus/icons-vue'
import request from '@/utils/request'

// 表格数据
const tableData = ref<any[]>([])
const total = ref(0)

// 查询表单
const queryForm = reactive({
  page: 1,
  limit: 10,
  order_no: '',
  keyword: '',
  status: '',
  start_date: '',
  end_date: ''
})

// 日期范围选择器
const dateRange = ref<[string, string] | null>(null)

// 详情弹窗
const detailDialogVisible = ref(false)
const detailRow = ref<any>({})

// 获取订单状态文本
const getStatusText = (status: number) => {
  const statusMap: Record<number, string> = {
    0: '待支付',
    1: '已支付',
    2: '已取消',
    3: '已退款'
  }
  return statusMap[status] || '未知状态'
}

// 获取订单状态类型
const getStatusType = (status: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' => {
  const typeMap: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    0: 'warning',
    1: 'success',
    2: 'info',
    3: 'danger'
  }
  return typeMap[status] || 'info'
}

// 获取支付方式文本
const getPayTypeText = (payType: string) => {
  const payTypeMap: Record<string, string> = {
    wechat: '微信支付',
    alipay: '支付宝',
    balance: '余额支付'
  }
  return payTypeMap[payType] || payType || '-'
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

// 加载订单列表
const loadData = async () => {
  try {
    const res = await request.get('/order/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

// 带日期范围加载数据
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

// 重置查询
const resetQuery = () => {
  queryForm.order_no = ''
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.start_date = ''
  queryForm.end_date = ''
  dateRange.value = null
  queryForm.page = 1
  loadData()
}

// 查看订单详情
const handleDetail = async (row: any) => {
  try {
    const res = await request.get(`/order/detail/${row.id}`)
    detailRow.value = res.data
    detailDialogVisible.value = true
  } catch (error) {
    console.error(error)
  }
}

// 删除订单
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该订单吗?', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/order/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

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

.order-item-info {
  margin-bottom: 4px;
  font-size: 13px;
}

.order-item-info:last-child {
  margin-bottom: 0;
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

.order-detail {
  padding: 16px;
}

.product-thumb {
  width: 50px;
  height: 50px;
  border-radius: 4px;
}

.order-total {
  margin-top: 16px;
  padding: 12px;
  background: #f8f9fb;
  border-radius: 6px;
  text-align: right;
  font-size: 14px;
}

.order-total span:first-child {
  color: #606266;
  margin-right: 8px;
}
</style>
