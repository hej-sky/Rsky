<template>
  <div class="governance-quality-gate">
    <el-card class="box-card">
      <template #header>
        <div class="card-header">
          <span>质量门禁</span>
          <el-button type="primary" @click="handleExecute" :loading="executing" size="small">执行检查</el-button>
        </div>
      </template>

      <!-- 检查进度 -->
      <el-progress v-if="executing" :percentage="progress" status="success" />

      <!-- 检查结果 -->
      <div v-if="checkResult" class="result-container">
        <el-alert :title="getResultTitle" :type="getResultType" :closable="false" show-icon>
          <template #default>
            <div>检查时间：{{ checkResult.check_time }}</div>
            <div>检查范围：{{ checkResult.scope }}</div>
          </template>
        </el-alert>

        <!-- 检查项 -->
        <div class="check-items">
          <div v-for="(item, key) in checkResult.results" :key="key" class="check-item">
            <div class="item-header">
              <span class="item-name">{{ item.name }}</span>
              <el-tag :type="item.result === 0 ? 'success' : 'danger'">
                {{ item.result === 0 ? '通过' : '不通过' }}
              </el-tag>
            </div>
            <div class="item-details">
              <div v-if="item.compliant !== undefined">
                规范符合率：{{ item.compliant }}/{{ item.total }} ({{ item.pass_rate }}%)
              </div>
              <div v-if="item.high_risk_count !== undefined">
                高危漏洞：{{ item.high_risk_count }} 个
              </div>
              <div v-if="item.total_issues !== undefined">
                问题数量：{{ item.total_issues }} 个
              </div>
            </div>
          </div>
        </div>

        <!-- 操作按钮 -->
        <div class="actions">
          <el-button type="success" @click="handleSaveReport" size="small">保存报告</el-button>
          <el-button type="primary" @click="handleViewReports" size="small">查看历史报告</el-button>
        </div>
      </div>
    </el-card>
  </div>
</template>

<script lang="ts" setup>
import { ref, computed } from 'vue'
import { ElMessage } from 'element-plus'
import { executeQualityGate, saveQualityGateReport } from '@/api/governance/delivery'
import { useRouter } from 'vue-router'

const router = useRouter()

/** 单个门禁检查项 */
interface QualityGateCheckItem {
  name?: string
  result?: number
  compliant?: number
  total?: number
  pass_rate?: number
  high_risk_count?: number
  total_issues?: number
}

/** 门禁检查结果（与后端 QualityGateService::execute 返回一致） */
interface QualityGateResult {
  check_time: string
  scope: string
  results: Record<string, QualityGateCheckItem>
  overall_result: number
  overall_result_text?: string
}

const executing = ref(false)
const progress = ref(0)
const checkResult = ref<QualityGateResult | null>(null)

const RESULT_TITLES: Record<number, string> = {
  0: '检查通过',
  1: '有条件通过',
  2: '检查失败'
}

const RESULT_TYPES: Record<number, 'success' | 'warning' | 'error'> = {
  0: 'success',
  1: 'warning',
  2: 'error'
}

const getResultTitle = computed(() => {
  if (!checkResult.value) return ''
  return RESULT_TITLES[checkResult.value.overall_result] || '未知'
})

const getResultType = computed<'success' | 'warning' | 'error' | 'info'>(() => {
  if (!checkResult.value) return 'info'
  return RESULT_TYPES[checkResult.value.overall_result] || 'info'
})

async function handleExecute() {
  executing.value = true
  progress.value = 0

  // 进度条定时器：必须在 finally 中清理，否则请求失败后定时器会一直跑
  const interval = setInterval(() => {
    if (progress.value < 90) progress.value += 10
  }, 500)

  try {
    const res = await executeQualityGate({
      scope: 'all'
    })

    progress.value = 100
    checkResult.value = res.data as QualityGateResult

    ElMessage.success('检查完成')
  } catch (error) {
    console.error(error)
    ElMessage.error('检查失败')
  } finally {
    clearInterval(interval)
    executing.value = false
  }
}

async function handleSaveReport() {
  try {
    await saveQualityGateReport({
      scope: 'all'
    })
    ElMessage.success('报告已保存')
  } catch (error) {
    console.error(error)
    ElMessage.error('保存失败')
  }
}

function handleViewReports() {
  // 治理页面已归入后台模块，路由由 admin 自动路由生成：/module/governance/report-list
  router.push('/module/governance/report-list')
}
</script>

<style scoped>
.governance-quality-gate {
  padding: 20px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.result-container {
  margin-top: 20px;
}

.check-items {
  margin-top: 20px;
}

.check-item {
  margin-bottom: 15px;
  padding: 15px;
  border: 1px solid #e4e7ed;
  border-radius: 4px;
}

.item-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
}

.item-name {
  font-weight: bold;
}

.item-details {
  color: #606266;
  font-size: 14px;
}

.actions {
  margin-top: 20px;
  text-align: right;
}
</style>