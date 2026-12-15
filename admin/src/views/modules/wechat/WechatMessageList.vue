<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">消息管理</span>
            <span class="card-desc">管理微信消息记录</span>
          </div>
        </div>
      </template>

      <el-form :inline="true" :model="searchForm" class="search-form">
        <el-form-item label="关键词">
          <el-input v-model="searchForm.keyword" placeholder="请输入关键词" clearable />
        </el-form-item>
        <el-form-item label="消息类型">
          <el-select v-model="searchForm.type" placeholder="请选择类型" clearable>
            <el-option label="文本消息" :value="'text'" />
            <el-option label="图片消息" :value="'image'" />
            <el-option label="语音消息" :value="'voice'" />
            <el-option label="视频消息" :value="'video'" />
            <el-option label="图文消息" :value="'news'" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="loadData">搜索</el-button>
        </el-form-item>
      </el-form>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="from_username" label="发送者" width="150" />
        <el-table-column prop="type" label="消息类型" width="120" align="center">
          <template #default="{ row }">
            <el-tag :type="getTypeTagType(row.type)">{{ getTypeName(row.type) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="content" label="消息内容" min-width="300" show-overflow-tooltip />
        <el-table-column prop="create_time" label="发送时间" width="180" />
        <el-table-column label="操作" width="120" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleReply(row)">回复</el-button>
          </template>
        </el-table-column>
      </el-table>

      <el-pagination
        v-model:current-page="pagination.page"
        v-model:page-size="pagination.limit"
        :total="pagination.total"
        :page-sizes="[10, 20, 50, 100]"
        layout="total, sizes, prev, pager, next, jumper"
        @size-change="loadData"
        @current-change="loadData"
      />
    </el-card>

    <el-dialog v-model="replyDialogVisible" title="回复消息" width="500px" destroy-on-close>
      <el-form :model="replyForm" :rules="replyRules" ref="replyFormRef" label-width="80px">
        <el-form-item label="回复内容" prop="content">
          <el-input v-model="replyForm.content" type="textarea" :rows="4" placeholder="请输入回复内容" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="replyDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSendReply" v-permission="'wechat-message:reply'">发送</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const replyDialogVisible = ref(false)
const replyFormRef = ref<FormInstance>()
const currentRow = ref<any>(null)

const searchForm = reactive({
  keyword: '',
  type: ''
})

const pagination = reactive({
  page: 1,
  limit: 10,
  total: 0
})

const replyForm = reactive({
  content: ''
})

const replyRules: FormRules = {
  content: [{ required: true, message: '请输入回复内容', trigger: 'blur' }]
}

const typeMap: Record<string, string> = {
  text: '文本消息',
  image: '图片消息',
  voice: '语音消息',
  video: '视频消息',
  news: '图文消息',
  event: '事件消息'
}

const getTypeName = (type: string) => typeMap[type] || type

const getTypeTagType = (type: string) => {
  if (type === 'text') return 'success'
  if (type === 'image') return 'warning'
  if (type === 'event') return 'info'
  return 'primary'
}

const loadData = async () => {
  try {
    const res = await request.get('/wechat/message/list', {
      params: {
        page: pagination.page,
        limit: pagination.limit,
        keyword: searchForm.keyword,
        type: searchForm.type
      }
    })
    tableData.value = res.data.list || res.data
    pagination.total = res.data.total || 0
  } catch (error) {
    console.error(error)
  }
}

const handleReply = (row: any) => {
  currentRow.value = row
  replyForm.content = ''
  replyDialogVisible.value = true
}

const handleSendReply = async () => {
  await replyFormRef.value?.validate(async (valid) => {
    if (valid && currentRow.value) {
      try {
        await request.post('/wechat/message/reply', {
          to_username: currentRow.value.from_username,
          content: replyForm.content
        })
        ElMessage.success('回复成功')
        replyDialogVisible.value = false
      } catch (error) {
        console.error(error)
      }
    }
  })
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
</style>