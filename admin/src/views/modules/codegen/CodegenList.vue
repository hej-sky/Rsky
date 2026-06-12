<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">代码生成器</span>
            <span class="card-desc">管理代码生成配置，一键生成模块代码</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'codegen:add'">
            <el-icon><Plus /></el-icon>添加配置
          </el-button>
        </div>
      </template>

      <div class="search-area">
        <el-input
          v-model="keyword"
          placeholder="搜索中文名/英文名/表名"
          clearable
          style="width: 260px;"
          @keyup.enter="handleSearch"
        />
        <el-button type="primary" @click="handleSearch">搜索</el-button>
        <el-button @click="handleReset">重置</el-button>
      </div>

      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="name_zh" label="插件中文名" width="140" show-overflow-tooltip />
        <el-table-column prop="name_en" label="插件英文名" width="140" show-overflow-tooltip />
        <el-table-column prop="table_name" label="数据表名" width="160" show-overflow-tooltip />
        <el-table-column prop="table_comment" label="表注释" min-width="160" show-overflow-tooltip />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag v-if="row.status === 0" type="info" effect="dark" round>未生成</el-tag>
            <el-tag v-else-if="row.status === 1" type="success" effect="dark" round>已生成</el-tag>
            <el-tag v-else-if="row.status === 2" type="danger" effect="dark" round>已卸载</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="generate_time" label="生成时间" width="170" align="center" />
        <el-table-column label="操作" width="300" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'codegen:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handlePreview(row)">预览代码</el-button>
            <template v-if="row.status === 0">
              <el-divider direction="vertical" />
              <el-button type="warning" size="small" link @click="handleGenerate(row)" v-permission="'codegen:generate'">生成代码</el-button>
              <el-divider direction="vertical" />
              <el-button type="info" size="small" link @click="handleCleanup(row)">清理</el-button>
              <el-divider direction="vertical" />
              <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'codegen:delete'">删除</el-button>
            </template>
            <template v-if="row.status === 1">
              <el-divider direction="vertical" />
              <el-button type="danger" size="small" link @click="handleUninstall(row)" v-permission="'codegen:uninstall'">卸载</el-button>
            </template>
            <template v-if="row.status === 2">
              <el-divider direction="vertical" />
              <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'codegen:delete'">删除</el-button>
              <el-divider direction="vertical" />
              <el-button type="info" size="small" link @click="handleCleanup(row)">清理</el-button>
            </template>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination-container">
        <el-pagination
          v-model:current-page="page"
          v-model:page-size="limit"
          :page-sizes="[10, 20, 50, 100]"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          @size-change="loadData"
          @current-change="loadData"
        />
      </div>
    </el-card>

    <el-dialog v-model="previewVisible" title="代码预览" width="80%" top="5vh" destroy-on-close>
      <el-tabs v-model="previewActiveTab" type="border-card">
        <el-tab-pane
          v-for="file in previewFiles"
          :key="file.name"
          :label="file.name"
          :name="file.name"
        >
          <pre class="code-preview-block"><code>{{ file.content }}</code></pre>
        </el-tab-pane>
      </el-tabs>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

const router = useRouter()

const tableData = ref<any[]>([])
const loading = ref(false)
const keyword = ref('')
const page = ref(1)
const limit = ref(10)
const total = ref(0)

const previewVisible = ref(false)
const previewFiles = ref<{ name: string; content: string }[]>([])
const previewActiveTab = ref('')

const loadData = async () => {
  loading.value = true
  try {
    const res = await request.get('/codegen/list', {
      params: {
        page: page.value,
        limit: limit.value,
        keyword: keyword.value || undefined
      }
    })
    tableData.value = res.data?.list || []
    total.value = res.data?.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

const handleSearch = () => {
  page.value = 1
  loadData()
}

const handleReset = () => {
  keyword.value = ''
  page.value = 1
  loadData()
}

const handleAdd = () => {
  router.push('/module/codegen/add')
}

const handleEdit = (row: any) => {
  router.push(`/module/codegen/add?id=${row.id}`)
}

const handleGenerate = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要生成代码吗？生成后将创建对应的模块文件。', '生成确认', {
      confirmButtonText: '确定生成',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/codegen/generate/${row.id}`)
    ElMessage.success('代码生成成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleUninstall = (row: any) => {
  ElMessageBox.confirm('卸载后模块代码将被移除，是否保留数据表数据？', '卸载确认', {
    confirmButtonText: '保留数据',
    cancelButtonText: '删除数据',
    distinguishCancelAndClose: true,
    type: 'warning'
  }).then(async () => {
    await request.post(`/codegen/uninstall/${row.id}`, { keepData: true })
    ElMessage.success('卸载成功（已保留数据）')
    loadData()
  }).catch(async (action: string) => {
    if (action === 'cancel') {
      await request.post(`/codegen/uninstall/${row.id}`, { keepData: false })
      ElMessage.success('卸载成功（已删除数据）')
      loadData()
    }
  })
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该配置吗？删除后不可恢复。', '删除确认', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/codegen/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handlePreview = async (row: any) => {
  try {
    const res = await request.get(`/codegen/preview/${row.id}`)
    
    if (res.data) {
      // 将后端返回的数据转换成前端需要的格式
      previewFiles.value = []
      
      // SQL 文件
      if (res.data.sql) {
        if (res.data.sql.install_sql) {
          previewFiles.value.push({
            name: 'install.sql',
            content: res.data.sql.install_sql
          })
        }
        if (res.data.sql.uninstall_sql) {
          previewFiles.value.push({
            name: 'uninstall.sql',
            content: res.data.sql.uninstall_sql
          })
        }
      }
      
      // 后端文件
      if (res.data.backend) {
        if (res.data.backend.controller) {
          previewFiles.value.push({
            name: 'Controller.php',
            content: res.data.backend.controller
          })
        }
        if (res.data.backend.model) {
          previewFiles.value.push({
            name: 'Model.php',
            content: res.data.backend.model
          })
        }
        if (res.data.backend.module_json) {
          previewFiles.value.push({
            name: 'module.json',
            content: res.data.backend.module_json
          })
        }
      }
      
      // 前端文件
      if (res.data.frontend) {
        if (res.data.frontend.list_vue) {
          previewFiles.value.push({
            name: 'List.vue',
            content: res.data.frontend.list_vue
          })
        }
        if (res.data.frontend.add_vue) {
          previewFiles.value.push({
            name: 'Add.vue',
            content: res.data.frontend.add_vue
          })
        }
      }
      
      if (previewFiles.value.length > 0) {
        previewActiveTab.value = previewFiles.value[0].name
      }
      previewVisible.value = true
    }
  } catch (error) {
    console.error(error)
    ElMessage.error('获取预览失败')
  }
}

const handleCleanup = async (row: any) => {
  // 已生成状态需要先卸载
  if (row.status === 1) {
    ElMessage.warning('请先执行卸载操作后再清理')
    return
  }
  
  // 已卸载状态的清理提示
  if (row.status === 2) {
    try {
      await ElMessageBox.confirm('确定要清理该已卸载配置的数据库记录吗？此操作将彻底删除该配置。', '清理确认', {
        confirmButtonText: '确定清理',
        cancelButtonText: '取消',
        type: 'warning',
      })
      
      await request.post(`/codegen/cleanup/${row.id}`)
      ElMessage.success('清理成功！数据库记录已删除')
      loadData()
    } catch (error) {
      if (error !== 'cancel') {
        console.error(error)
      }
    }
    return
  }
  
  // 未生成状态的清理
  try {
    await ElMessageBox.confirm('确定要清理该配置吗？此操作将删除配置数据。', '清理确认', {
      confirmButtonText: '确定清理',
      cancelButtonText: '取消',
      type: 'warning',
    })
    
    await request.post(`/codegen/cleanup/${row.id}`)
    ElMessage.success('清理成功！')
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

.search-area {
  display: flex;
  flex-wrap: nowrap;
  gap: 12px;
  margin-bottom: 20px;
  align-items: center;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.code-preview-block {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 16px;
  border-radius: 4px;
  overflow-x: auto;
  font-size: 13px;
  line-height: 1.6;
  max-height: 60vh;
  overflow-y: auto;
  margin: 0;
}

.code-preview-block code {
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
}
</style>
