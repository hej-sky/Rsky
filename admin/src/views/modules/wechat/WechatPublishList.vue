<template>
  <div class="wechat-publish-container">
    <!-- 顶部操作栏 -->
    <el-card class="mb-4">
      <el-button type="primary" @click="handlePublish">发布草稿</el-button>
      <el-button @click="loadData">刷新列表</el-button>
    </el-card>

    <!-- 发布记录表格 -->
    <el-card>
      <el-table :data="tableData" v-loading="loading" stripe>
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column prop="title" label="标题" min-width="150" show-overflow-tooltip />
        <el-table-column prop="draft_id" label="草稿ID" width="100" />
        <el-table-column prop="article_id" label="文章ID" width="120" show-overflow-tooltip />
        <el-table-column prop="media_id" label="素材ID" width="120" show-overflow-tooltip />
        <el-table-column label="状态" width="100">
          <template #default="{ row }">
            <el-tag :type="getStatusType(row.status)">{{ getStatusText(row.status) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="publish_time" label="发布时间" width="180" />
        <el-table-column prop="create_time" label="创建时间" width="180" />
        <el-table-column label="操作" width="180" fixed="right">
          <template #default="{ row }">
            <el-button link type="primary" @click="handleViewStatus(row)">查看状态</el-button>
            <el-button v-if="row.article_id" link type="danger" @click="handleDelete(row)" v-permission="'wechat-publish:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-model:current-page="currentPage"
        :page-size="queryForm.count"
        :total="total"
        layout="total, prev, pager, next, jumper"
        @current-change="handlePageChange"
        class="mt-4"
        background
      />
    </el-card>

    <!-- 发布草稿对话框 -->
    <el-dialog v-model="publishVisible" title="发布草稿" width="500px">
      <el-form :model="publishForm" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="草稿ID" prop="draft_id">
          <el-input-number v-model="publishForm.draft_id" :min="1" placeholder="请输入草稿ID" />
        </el-form-item>
        <el-form-item label="或MediaID">
          <el-input v-model="publishForm.media_id" placeholder="或直接输入微信media_id" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="publishVisible = false">取消</el-button>
        <el-button type="primary" @click="submitPublish">确认发布</el-button>
      </template>
    </el-dialog>

    <!-- 查看状态对话框 -->
    <el-dialog v-model="statusVisible" title="发布状态" width="500px">
      <el-descriptions :column="1" border>
        <el-descriptions-item label="文章ID">{{ statusData.article_id }}</el-descriptions-item>
        <el-descriptions-item label="发布状态">{{ statusData.status }}</el-descriptions-item>
        <el-descriptions-item label="发布时间">{{ statusData.publish_time }}</el-descriptions-item>
        <el-descriptions-item label="详细信息">{{ statusData.detail }}</el-descriptions-item>
      </el-descriptions>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
/**
 * 微信发布管理页面
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

// 表格数据
const tableData = ref<any[]>([])
const loading = ref(false)
const currentPage = ref(1)
const total = ref(0)

// 查询参数
const queryForm = reactive({
  offset: 0,
  count: 10
})

// 发布表单
const publishVisible = ref(false)
const publishForm = reactive({
  draft_id: undefined as number | undefined,
  media_id: ''
})
const formRef = ref()
const rules = {
  draft_id: [{ required: true, message: '请输入草稿ID', trigger: 'blur' }]
}

// 状态查看
const statusVisible = ref(false)
const statusData = ref<any>({})

/** 加载发布列表 */
const loadData = async () => {
  requireWechatApi(async () => {
    loading.value = true
    try {
      queryForm.offset = (currentPage.value - 1) * queryForm.count
      const res: any = await wechatApi.publish.list(queryForm)
      tableData.value = res.data?.list || []
      total.value = res.data?.total || 0
    } catch (error: any) {
      ElMessage.error(error.message || '加载失败')
    } finally {
      loading.value = false
    }
  })
}

/** 分页切换 */
const handlePageChange = (page: number) => {
  currentPage.value = page
  loadData()
}

/** 发布草稿 */
const handlePublish = () => {
  publishForm.draft_id = undefined
  publishForm.media_id = ''
  publishVisible.value = true
}

/** 提交发布 */
const submitPublish = async () => {
  if (!formRef.value) return
  await formRef.value.validate(async (valid: boolean) => {
    if (!valid) return
    requireWechatApi(async () => {
      try {
        const data: any = {}
        if (publishForm.draft_id) data.draft_id = publishForm.draft_id
        if (publishForm.media_id) data.media_id = publishForm.media_id
        await wechatApi.publish.publish(data)
        ElMessage.success('发布成功')
        publishVisible.value = false
        loadData()
      } catch (error: any) {
        ElMessage.error(error.message || '发布失败')
      }
    })
  })
}

/** 查看状态 */
const handleViewStatus = async (row: any) => {
  requireWechatApi(async () => {
    try {
      const res: any = await wechatApi.publish.getStatus({ publish_id: row.id })
      statusData.value = res.data || {}
      statusVisible.value = true
    } catch (error: any) {
      ElMessage.error(error.message || '查询失败')
    }
  })
}

/** 删除已发布 */
const handleDelete = async (row: any) => {
  if (!row.article_id) {
    ElMessage.warning('该记录缺少 article_id，无法删除')
    return
  }
  requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm('确定要删除这篇已发布文章吗？', '提示', { type: 'warning' })
      await wechatApi.publish.delete({ article_id: row.article_id })
      ElMessage.success('删除成功')
      loadData()
    } catch (error: any) {
      if (error !== 'cancel') {
        ElMessage.error(error.message || '删除失败')
      }
    }
  })
}

/** 获取状态类型 */
const getStatusType = (status: number): 'success' | 'primary' | 'warning' | 'info' | 'danger' => {
  const map: Record<number, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = { 0: 'info', 1: 'success', 2: 'danger' }
  return map[status] || 'info'
}

/** 获取状态文本 */
const getStatusText = (status: number): string => {
  const map: Record<number, string> = { 0: '待发布', 1: '已发布', 2: '发布失败' }
  return map[status] || '未知'
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.wechat-publish-container { padding: 20px; }
.mb-4 { margin-bottom: 16px; }
.mt-4 { margin-top: 16px; }
</style>
