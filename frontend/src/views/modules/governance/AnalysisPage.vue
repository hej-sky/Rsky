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
import { ref, computed } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { analyzeStandards, getGaps, syncSkills, validateDocs } from '@/api/governance/analysis'
import GapTable from './components/GapTable.vue'

const analyzing = ref(false)
const progress = ref(0)
const analysisResult = ref(null)
const activeTab = ref('existing_conventions')

const gaps = ref([])

const filteredGaps = computed(() => {
  const typeMap: Record<string, number> = {
    existing_conventions: 0,
    existing_documents: 1,
    missing_items: 2,
    conflicts: 3
  }
  const type = typeMap[activeTab.value] ?? 0
  return gaps.value.filter((gap: any) => gap.type === type)
})

async function handleAnalyze() {
  analyzing.value = true
  progress.value = 0

  try {
    // 模拟进度
    const interval = setInterval(() => {
      progress.value += 10
    }, 500)

    const res = await analyzeStandards({
      scope: 'all',
      incremental: false
    })

    clearInterval(interval)
    progress.value = 100
    analysisResult.value = res.data

    // 获取差距清单
    const gapsRes = await getGaps()
    gaps.value = gapsRes.data.items || []

    ElMessage.success('分析完成')
  } catch (error) {
    console.error(error)
    ElMessage.error('分析失败')
  } finally {
    analyzing.value = false
  }
}

async function handleSyncSkills() {
  try {
    await ElMessageBox.confirm('确定要同步技能文件吗？', '提示', { type: 'warning' })
    const res = await syncSkills({ dry_run: false })
    ElMessage.success('同步完成')
  } catch {
    // 取消同步
  }
}

async function handleValidateDocs() {
  try {
    const res = await validateDocs()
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