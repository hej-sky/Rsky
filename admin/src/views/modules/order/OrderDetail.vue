<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">订单详情</span>
            <span class="card-desc">查看订单详细信息</span>
          </div>
          <el-button @click="goBack">
            <el-icon><ArrowLeft /></el-icon>返回
          </el-button>
        </div>
      </template>

      <div v-loading="loading">
        <template v-if="orderDetail">
          <!-- 订单基本信息 -->
          <el-descriptions :column="2" border class="order-info-section">
            <el-descriptions-item label="订单号">{{ orderDetail.order_no }}</el-descriptions-item>
            <el-descriptions-item label="订单状态">
              <el-tag :type="getStatusType(orderDetail.status)" effect="dark" round>
                {{ getStatusText(orderDetail.status) }}
              </el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="用户姓名">{{ orderDetail.user_name }}</el-descriptions-item>
            <el-descriptions-item label="手机号">{{ orderDetail.mobile }}</el-descriptions-item>
            <el-descriptions-item label="收货地址" :span="2">{{ orderDetail.address }}</el-descriptions-item>
            <el-descriptions-item label="订单备注" :span="2">{{ orderDetail.remark || '-' }}</el-descriptions-item>
            <el-descriptions-item label="订单金额">
              <span class="price-text">¥{{ orderDetail.total_amount.toFixed(2) }}</span>
            </el-descriptions-item>
            <el-descriptions-item label="实付金额">
              <span class="price-text">¥{{ orderDetail.pay_amount.toFixed(2) }}</span>
            </el-descriptions-item>
            <el-descriptions-item label="支付方式">{{ getPayTypeText(orderDetail.pay_type) }}</el-descriptions-item>
            <el-descriptions-item label="支付时间">{{ formatTimestamp(orderDetail.pay_time) }}</el-descriptions-item>
            <el-descriptions-item label="下单时间">{{ formatTimestamp(orderDetail.create_time) }}</el-descriptions-item>
            <el-descriptions-item label="更新时间">{{ formatTimestamp(orderDetail.update_time) }}</el-descriptions-item>
          </el-descriptions>

          <!-- 商品信息 -->
          <el-divider content-position="left">商品信息</el-divider>
          <el-table :data="orderDetail.items" style="width: 100%">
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
            <el-table-column prop="product_no" label="商品编号" width="120" />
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
            <span class="price-text">¥{{ orderDetail.total_amount.toFixed(2) }}</span>
          </div>

          <!-- 操作按钮 -->
          <div class="action-buttons" v-if="orderDetail.status === 1">
            <el-button type="danger" @click="handleRefund" v-permission="'order:refund'">退款</el-button>
          </div>
        </template>

        <el-empty v-else description="订单不存在" />
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
/**
 * 订单详情页
 * 展示订单的详细信息,包括订单信息、商品信息等
 */
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { ArrowLeft } from '@element-plus/icons-vue'
import request from '@/utils/request'

const route = useRoute()
const router = useRouter()

// 订单详情数据
const orderDetail = ref<any>(null)
const loading = ref(false)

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

// 加载订单详情
const loadOrderDetail = async () => {
  const orderId = route.params.id as string
  if (!orderId) {
    ElMessage.error('订单ID不存在')
    return
  }

  loading.value = true
  try {
    const res = await request.get(`/order/detail/${orderId}`)
    orderDetail.value = res.data
  } catch (error) {
    console.error(error)
    ElMessage.error('加载订单详情失败')
  } finally {
    loading.value = false
  }
}

// 返回订单列表
const goBack = () => {
  router.push('/module/order/list')
}

// 退款操作
const handleRefund = async () => {
  if (!orderDetail.value) return

  try {
    await ElMessageBox.confirm('确定要退款吗?退款后将原路返回用户支付金额', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    
    await request.post(`/order/refund/${orderDetail.value.id}`)
    ElMessage.success('退款成功')
    loadOrderDetail()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

onMounted(() => {
  loadOrderDetail()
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

.order-info-section {
  margin-bottom: 20px;
}

.price-text {
  color: #f56c6c;
  font-weight: 600;
}

.text-muted {
  color: #c0c4cc;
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

.action-buttons {
  margin-top: 20px;
  text-align: center;
}
</style>
