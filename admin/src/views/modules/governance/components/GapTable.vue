<template>
  <div class="gap-table">
    <el-table :data="gaps" v-loading="loading" style="width: 100%">
      <el-table-column prop="description" label="差距描述" show-overflow-tooltip />
      <el-table-column prop="location" label="代码位置" width="200" />
      <el-table-column prop="evidence" label="证据" width="300" show-overflow-tooltip />
      <el-table-column prop="related_standard" label="相关规范" width="120" />
      <el-table-column prop="create_time" label="发现时间" width="160" />
      <el-table-column label="操作" width="120">
        <template #default="scope">
          <el-button size="small" @click="handleMarkProcessed(scope.row)">标记处理</el-button>
        </template>
      </el-table-column>
    </el-table>
  </div>
</template>

<script lang="ts" setup>
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

withDefaults(defineProps<{
  /** 差距条目列表（结构由后端 GovernanceStandardGaps 决定） */
  gaps?: Array<Record<string, any>>
}>(), {
  gaps: () => []
})

const loading = ref(false)

function handleMarkProcessed(_row: any) {
  ElMessage.success('已标记为已处理')
}
</script>

<style scoped>
.gap-table {
  margin-top: 10px;
}
</style>