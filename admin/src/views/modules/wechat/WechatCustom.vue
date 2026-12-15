<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">客服消息管理</span>
            <span class="card-desc">向粉丝发送客服消息及查看会话记录</span>
          </div>
        </div>
      </template>

      <!-- 发送客服消息表单区域 -->
      <el-divider content-position="left">发送客服消息</el-divider>
      <el-form :model="sendForm" label-width="100px" style="max-width: 700px; margin-bottom: 24px">
        <el-form-item label="粉丝OpenID">
          <el-input v-model="sendForm.openid" placeholder="请输入粉丝openid" clearable />
        </el-form-item>
        <el-form-item label="消息类型">
          <el-select v-model="sendForm.msg_type" placeholder="请选择消息类型" style="width: 100%">
            <el-option label="文本消息" value="text" />
            <el-option label="图片消息" value="image" />
            <el-option label="语音消息" value="voice" />
            <el-option label="视频消息" value="video" />
            <el-option label="图文消息" value="news" />
          </el-select>
        </el-form-item>

        <!-- 文本消息：textarea 输入内容 -->
        <el-form-item v-if="sendForm.msg_type === 'text'" label="消息内容">
          <el-input v-model="sendForm.content" type="textarea" :rows="4" placeholder="请输入消息内容" />
        </el-form-item>

        <!-- 图片/语音/视频消息：输入 media_id -->
        <el-form-item v-if="['image', 'voice', 'video'].includes(sendForm.msg_type)" label="素材media_id">
          <el-input v-model="sendForm.media_id" placeholder="请输入素材的media_id" clearable />
        </el-form-item>

        <!-- 图文消息：标题、描述、图片URL、链接 -->
        <template v-if="sendForm.msg_type === 'news'">
          <el-form-item v-for="(article, index) in sendForm.articles" :key="index" :label="`图文 ${index + 1}`">
            <el-card shadow="never" class="news-article-card">
              <el-form :model="article" label-width="80px" label-position="top">
                <el-form-item label="标题">
                  <el-input v-model="article.title" placeholder="请输入标题" />
                </el-form-item>
                <el-form-item label="描述">
                  <el-input v-model="article.description" type="textarea" :rows="2" placeholder="请输入描述" />
                </el-form-item>
                <el-form-item label="图片URL">
                  <el-input v-model="article.picurl" placeholder="请输入图片URL" />
                </el-form-item>
                <el-form-item label="链接">
                  <el-input v-model="article.url" placeholder="请输入跳转链接" />
                </el-form-item>
              </el-form>
              <div class="article-actions">
                <el-button v-if="sendForm.articles.length > 1" type="danger" size="small" link
                  @click="removeArticle(index)">删除</el-button>
              </div>
            </el-card>
          </el-form-item>
          <el-form-item>
            <el-button type="primary" plain @click="addArticle">
              <el-icon><Plus /></el-icon>添加图文
            </el-button>
          </el-form-item>
        </template>

        <el-form-item>
          <el-button type="primary" @click="handleSendMessage">
            <el-icon><Promotion /></el-icon>发送消息
          </el-button>
          <el-button @click="resetSendForm">重置</el-button>
        </el-form-item>
      </el-form>

      <!-- 客服会话记录表格 -->
      <el-divider content-position="left">会话记录</el-divider>
      <el-form :inline="true" :model="queryForm" class="query-form">
        <el-form-item>
          <el-input v-model="queryForm.openid" placeholder="搜索OpenID" clearable style="width: 180px" />
        </el-form-item>
        <el-form-item>
          <el-select v-model="queryForm.msg_type" placeholder="消息类型" clearable style="width: 120px">
            <el-option label="全部" value="" />
            <el-option label="文本" value="text" />
            <el-option label="图片" value="image" />
            <el-option label="语音" value="voice" />
            <el-option label="视频" value="video" />
            <el-option label="图文" value="news" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-input v-model="queryForm.keyword" placeholder="关键词搜索" clearable style="width: 160px" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="loadMessages">搜索</el-button>
          <el-button @click="resetQuery">重置</el-button>
        </el-form-item>
      </el-form>

      <el-table :data="messageData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="openid" label="OpenID" min-width="180" show-overflow-tooltip />
        <el-table-column prop="msg_type" label="消息类型" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="getTypeTagType(row.msg_type)" effect="dark" round>
              {{ getTypeName(row.msg_type) }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="content" label="消息内容" min-width="300" show-overflow-tooltip />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round>
              {{ row.status === 1 ? '已发送' : '发送失败' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="发送时间" width="180" />
      </el-table>

      <div class="pagination-area">
        <el-pagination v-model:current-page="queryForm.page" v-model:page-size="queryForm.limit" :total="messageTotal"
          layout="total, sizes, prev, pager, next, jumper" :page-sizes="[10, 20, 50]" @current-change="loadMessages"
          @size-change="loadMessages" background />
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { Plus, Promotion } from '@element-plus/icons-vue'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

// ==================== 发送消息表单 ====================

const sendForm = reactive({
  openid: '',
  msg_type: 'text',
  content: '',
  media_id: '',
  articles: [
    { title: '', description: '', picurl: '', url: '' }
  ]
})

/**
 * 添加图文消息条目
 */
const addArticle = () => {
  sendForm.articles.push({ title: '', description: '', picurl: '', url: '' })
}

/**
 * 移除图文消息条目
 */
const removeArticle = (index: number) => {
  sendForm.articles.splice(index, 1)
}

/**
 * 发送客服消息
 */
const handleSendMessage = async () => {
  if (!sendForm.openid) {
    ElMessage.warning('请输入粉丝OpenID')
    return
  }

  // 根据消息类型校验必填项
  if (sendForm.msg_type === 'text' && !sendForm.content) {
    ElMessage.warning('请输入消息内容')
    return
  }
  if (['image', 'voice', 'video'].includes(sendForm.msg_type) && !sendForm.media_id) {
    ElMessage.warning('请输入素材media_id')
    return
  }
  if (sendForm.msg_type === 'news') {
    const validArticles = sendForm.articles.filter(a => a.title && a.url)
    if (validArticles.length === 0) {
      ElMessage.warning('请至少添加一条有效的图文（标题和链接必填）')
      return
    }
  }

  await requireWechatApi(async () => {
    try {
      let res
      switch (sendForm.msg_type) {
        case 'text':
          res = await wechatApi.custom.sendText({
            openid: sendForm.openid,
            content: sendForm.content
          })
          break
        case 'image':
          res = await wechatApi.custom.sendImage({
            openid: sendForm.openid,
            media_id: sendForm.media_id
          })
          break
        case 'voice':
          res = await wechatApi.custom.sendVoice({
            openid: sendForm.openid,
            media_id: sendForm.media_id
          })
          break
        case 'video':
          res = await wechatApi.custom.sendVideo({
            openid: sendForm.openid,
            media_id: sendForm.media_id
          })
          break
        case 'news':
          const articles = sendForm.articles
            .filter(a => a.title && a.url)
            .map(a => ({
              title: a.title,
              description: a.description,
              picurl: a.picurl,
              url: a.url
            }))
          res = await wechatApi.custom.sendNews({
            openid: sendForm.openid,
            articles
          })
          break
        default:
          res = await wechatApi.custom.sendMessage({
            openid: sendForm.openid,
            msg_type: sendForm.msg_type,
            content: sendForm.content,
            media_id: sendForm.media_id
          })
      }
      ElMessage.success(res.message || '发送成功')
      resetSendForm()
      loadMessages()
    } catch (error: any) {
      ElMessage.error(error?.message || '发送失败')
      console.error(error)
    }
  })
}

/**
 * 重置发送表单
 */
const resetSendForm = () => {
  sendForm.openid = ''
  sendForm.msg_type = 'text'
  sendForm.content = ''
  sendForm.media_id = ''
  sendForm.articles = [{ title: '', description: '', picurl: '', url: '' }]
}

// ==================== 会话记录 ====================

const messageData = ref<any[]>([])
const messageTotal = ref(0)

const queryForm = reactive({
  page: 1,
  limit: 20,
  openid: '',
  msg_type: '',
  keyword: ''
})

/**
 * 加载客服会话记录
 */
const loadMessages = async () => {
  try {
    const res = await wechatApi.custom.getMessages({
      page: queryForm.page,
      limit: queryForm.limit,
      openid: queryForm.openid,
      msg_type: queryForm.msg_type,
      keyword: queryForm.keyword
    })
    messageData.value = res.data?.list || []
    messageTotal.value = res.data?.total || 0
  } catch (error) {
    console.error(error)
  }
}

/**
 * 重置查询条件
 */
const resetQuery = () => {
  queryForm.openid = ''
  queryForm.msg_type = ''
  queryForm.keyword = ''
  queryForm.page = 1
  loadMessages()
}

// ==================== 工具方法 ====================

const typeMap: Record<string, string> = {
  text: '文本',
  image: '图片',
  voice: '语音',
  video: '视频',
  news: '图文'
}

const getTypeName = (type: string): string => typeMap[type] || type

// 修复 el-tag type 校验：未匹配的消息类型必须返回合法默认值
// （不能返回空字符串 ''，否则触发 Element Plus "Invalid prop: type" 警告）
const getTypeTagType = (type: string): 'success' | 'primary' | 'warning' | 'info' | 'danger' => {
  const map: Record<string, 'success' | 'primary' | 'warning' | 'info' | 'danger'> = {
    text: 'success',
    image: 'warning',
    voice: 'danger',
    video: 'primary',
    news: 'info'
  }
  return map[type] || 'info'
}

onMounted(() => {
  loadMessages()
})
</script>

<style scoped>
.page {
  width: 100%;
}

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

.query-form {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 16px;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.news-article-card {
  width: 100%;
}

.article-actions {
  display: flex;
  justify-content: flex-end;
  margin-top: 8px;
}
</style>
