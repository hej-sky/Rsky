<template>
  <div class="governance-analysis">
    <el-card class="box-card">
      <template #header>
        <div class="card-header">
          <span>规范分析</span>
          <div>
            <el-button type="primary" @click="handleAnalyze" :loading="analyzing" size="small">开始分析</el-button>
            <el-button type="success" @click="handleSyncSkills" size="small">同步技能文件</el-button>
            <el-button type="warning" @click="handleValidateDocs" size="small">校验文档</el-button>
          </div>
        </div>
      </template>

      <!-- 分析进度 -->
      <el-progress v-if="analyzing" :percentage="progress" status="success" />

      <!-- 分析结果 -->
      <div v-if="analysisResult" class="analysis-result">
        <el-alert title="分析完成" type="success" :closable="false" show-icon>
          <template #default>
            <div>分析批次：{{ analysisResult.analysis_id }}</div>
            <div>分析范围：{{ analysisResult.scope }}</div>
            <div>发现差距：{{ analysisResult.total_gaps }} 项</div>
            <div>耗时：{{ analysisResult.duration }} 秒</div>
          </template>
        </el-alert>
      </div>

      <!-- 差距清单 -->
      <el-tabs v-model="activeTab" type="border-card">
        <el-tab-pane label="现有惯例" name="existing_conventions">
          <GapTable :gaps="filteredGaps(0)" />
        </el-tab-pane>
        <el-tab-pane label="现有成文" name="existing_documents">
          <GapTable :gaps="filteredGaps(1)" />
        </el-tab-pane>
        <el-tab-pane label="缺失项" name="missing_items">
          <GapTable :gaps="filteredGaps(2)" />
        </el-tab-pane>
        <el-tab-pane label="冲突项" name="conflicts">
          <GapTable :gaps="filteredGaps(3)" />
        </el-tab-pane>
      </el-tabs>
    </el-card>
  </div>
</template>

<script lang="ts" setup>
import { ref } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { analyzeStandards, getGaps, syncSkills, validateDocs } from '@/api/governance/analysis'
import GapTable from './components/GapTable.vue'

/** 分析结果结构（与后端 GovernanceAnalyzerService::analyze 返回一致） */
interface AnalysisResult {
  analysis_id: number
  scope: string
  total_gaps: number
  duration: number
  gaps?: Array<Record<string, any>>
}

const analyzing = ref(false)
const progress = ref(0)
const analysisResult = ref<AnalysisResult | null>(null)
const activeTab = ref('existing_conventions')

const gaps = ref<Array<Record<string, any>>>([])

/**
 * 按差距类型过滤
 *
 * 注意：这里必须是普通函数，模板里是 filteredGaps(0) 调用；
 * 之前写成 computed 返回数组，模板再当函数调用会直接抛 TypeError 导致页面白屏。
 */
function filteredGaps(type: number): Array<Record<string, any>> {
  return gaps.value.filter((gap) => gap.type === type)
}

async function handleAnalyze() {
  analyzing.value = true
  progress.value = 0

  // 进度条定时器：必须在 finally 中清理，否则请求失败后定时器会一直跑
  const interval = setInterval(() => {
    if (progress.value < 90) progress.value += 10
  }, 500)

  try {
    const res = await analyzeStandards({
      scope: 'all',
      incremental: false
    })

    progress.value = 100
    analysisResult.value = res.data as AnalysisResult

    // 获取差距清单
    const gapsRes = await getGaps({ analysis_id: res.data?.analysis_id })
    gaps.value = gapsRes.data?.items || []

    ElMessage.success('分析完成')
  } catch (error) {
    console.error(error)
    ElMessage.error('分析失败')
  } finally {
    clearInterval(interval)
    analyzing.value = false
  }
}

async function handleSyncSkills() {
  try {
    await ElMessageBox.confirm('确定要同步技能文件吗？', '提示', { type: 'warning' })
    await syncSkills({ dry_run: false })
    ElMessage.success('同步完成')
  } catch {
    // 取消同步
  }
}

async function handleValidateDocs() {
  try {
    await validateDocs()
    ElMessage.success('校验完成')
  } catch (error) {
    console.error(error)
    ElMessage.error('校验失败')
  }
}
</script>

<style scoped>
.governance-analysis {
  padding: 20px;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.analysis-result {
  margin: 20px 0;
}
</style>