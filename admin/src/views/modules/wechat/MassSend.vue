<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">群发消息</span>
            <span class="card-desc">向所有已关注粉丝推送消息</span>
          </div>
        </div>
      </template>
      <el-form :model="form" label-width="100px" class="send-form">
        <el-form-item label="消息类型">
          <el-radio-group v-model="form.msg_type">
            <el-radio value="text">文本消息</el-radio>
            <el-radio value="image">图片消息</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="发送内容" v-if="form.msg_type === 'text'">
          <el-input v-model="form.content" type="textarea" :rows="6" placeholder="请输入要发送的文本内容" />
        </el-form-item>
        <el-form-item label="MediaID" v-if="form.msg_type === 'image'">
          <el-input v-model="form.media_id" placeholder="请输入素材MediaID" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSend" :loading="sending" size="large">
            <el-icon><Promotion /></el-icon>立即发送
          </el-button>
        </el-form-item>
      </el-form>
      <div class="tips-area">
        <el-alert title="发送提示" type="info" :closable="false" show-icon>
          <p>群发消息将发送给所有已关注的粉丝</p>
          <p>文本消息直接输入内容即可</p>
          <p>图片消息需要先上传到微信素材库，获取MediaID后再发送</p>
        </el-alert>
      </div>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive } from 'vue'
import { ElMessage } from 'element-plus'
import { Promotion } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

const sending = ref(false)

const form = reactive({
  msg_type: 'text',
  content: '',
  media_id: ''
})

const handleSend = async () => {
  if (form.msg_type === 'text' && !form.content) {
    ElMessage.warning('请输入发送内容')
    return
  }

  if (form.msg_type === 'image' && !form.media_id) {
    ElMessage.warning('请输入MediaID')
    return
  }

  await requireWechatApi(async () => {
    sending.value = true
    try {
      await request.post('/masssend/send', {
        msg_type: form.msg_type,
        content: form.content,
        media_id: form.media_id
      })
      ElMessage.success('发送成功')
      form.content = ''
      form.media_id = ''
    } catch (error: any) {
      ElMessage.error(error.message || '发送失败')
    } finally {
      sending.value = false
    }
  })
}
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

.send-form {
  max-width: 600px;
  padding: 20px 0;
}

.tips-area {
  max-width: 600px;
  margin-top: 20px;
}

.tips-area p {
  margin: 4px 0;
  font-size: 13px;
}
</style>