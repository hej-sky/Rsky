<!--
  留言模块 Demo - 演示留言提交、列表、详情等所有 API

  包含以下演示场景：
  1. 提交留言（含表单校验）
  2. 已审核留言列表
  3. 留言详情
  4. 完整业务：表单 + 列表 + 分页 + 防刷
  5. 错误处理：模块未安装/重复提交
-->
<template>
  <AppLayout>
  <div class="guestbook-demo">
    <h2>💬 留言模块 Demo</h2>
    <p class="desc">展示留言提交、列表、详情等完整业务流程</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：提交表单 -->
      <el-tab-pane label="① 提交留言" name="submit">
        <p class="api-info">POST /guestbook/add</p>
        <p class="desc">提交后需等待管理员审核才会展示在前台</p>

        <el-form
          ref="formRef"
          :model="form"
          :rules="rules"
          label-width="80px"
          style="max-width: 600px"
        >
          <el-form-item label="姓名" prop="name">
            <el-input v-model="form.name" placeholder="请输入您的姓名" maxlength="30" show-word-limit />
          </el-form-item>
          <el-form-item label="主题" prop="title">
            <el-input v-model="form.title" placeholder="留言主题（可选）" maxlength="100" />
          </el-form-item>
          <el-form-item label="内容" prop="bookmsg">
            <el-input
              v-model="form.bookmsg"
              type="textarea"
              :rows="5"
              placeholder="请输入留言内容"
              maxlength="500"
              show-word-limit
            />
          </el-form-item>
          <el-form-item label="联系方式" prop="contact">
            <el-input v-model="form.contact" placeholder="邮箱/手机/QQ（可选）" />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" :loading="submitting" @click="handleSubmit">提交留言</el-button>
            <el-button @click="resetForm">重置</el-button>
          </el-form-item>
        </el-form>

        <pre class="code">{{ codeSubmit }}</pre>
      </el-tab-pane>

      <!-- 场景2：留言列表 -->
      <el-tab-pane label="② 留言列表" name="list">
        <p class="api-info">GET /guestbook/frontList?page=&limit=</p>
        <el-button type="primary" :loading="loading2" @click="loadList">刷新列表</el-button>
        <pre class="code">{{ codeList }}</pre>
        <div v-if="guestbookList.length" class="result">
          <h4>已审核留言（{{ guestbookList.length }} / {{ totalCount }}）</h4>
          <div class="message-list">
            <div v-for="item in guestbookList" :key="item.id" class="message-item">
              <div class="msg-header">
                <span class="msg-name">{{ item.name || '匿名' }}</span>
                <span v-if="item.title" class="msg-subject">【{{ item.title }}】</span>
                <span class="msg-time">{{ formatTime(item.booktime) }}</span>
              </div>
              <div class="msg-body">{{ item.bookmsg }}</div>
              <div v-if="item.contact" class="msg-contact">📧 {{ item.contact }}</div>
              <div v-if="item.reply" class="msg-reply">
                <span class="reply-label">💬 管理员回复：</span>{{ item.reply }}
              </div>
            </div>
          </div>
          <el-pagination
            v-model:current-page="page"
            v-model:page-size="limit"
            :total="totalCount"
            :page-sizes="[5, 10, 20]"
            layout="total, sizes, prev, pager, next"
            @current-change="loadList"
            @size-change="loadList"
            background
            style="margin-top: 16px"
          />
        </div>
        <el-empty v-else description="暂无留言" :image-size="60" />
      </el-tab-pane>

      <!-- 场景3：留言详情 -->
      <el-tab-pane label="③ 留言详情" name="detail">
        <p class="api-info">GET /guestbook/detail/{id}</p>
        <el-input-number v-model="detailId" :min="1" style="width: 160px" />
        <el-button type="primary" @click="loadDetail" :loading="loading3">获取详情</el-button>
        <pre class="code">{{ codeDetail }}</pre>
        <div v-if="detailData" class="result">
          <el-descriptions :column="1" border size="small">
            <el-descriptions-item label="ID">{{ detailData.id }}</el-descriptions-item>
            <el-descriptions-item label="姓名">{{ detailData.name }}</el-descriptions-item>
            <el-descriptions-item label="主题">{{ detailData.title || '-' }}</el-descriptions-item>
            <el-descriptions-item label="内容">{{ detailData.bookmsg }}</el-descriptions-item>
            <el-descriptions-item label="联系方式">{{ detailData.contact || '-' }}</el-descriptions-item>
            <el-descriptions-item label="提交时间">{{ formatTime(detailData.booktime) }}</el-descriptions-item>
            <el-descriptions-item label="IP">{{ detailData.ip || '-' }}</el-descriptions-item>
            <el-descriptions-item label="状态">
              <el-tag :type="detailData.ischeck ? 'success' : 'warning'">
                {{ detailData.ischeck ? '已审核' : '未审核' }}
              </el-tag>
            </el-descriptions-item>
            <el-descriptions-item label="管理员回复" v-if="detailData.reply">
              {{ detailData.reply }}
            </el-descriptions-item>
          </el-descriptions>
        </div>
      </el-tab-pane>

      <!-- 场景4：完整业务（含防刷） -->
      <el-tab-pane label="④ 完整业务" name="complete">
        <p class="desc">真实业务场景：表单 + 列表，提交成功后自动刷新列表</p>
        <el-button type="primary" @click="loadList">加载留言</el-button>
        <el-button @click="fillDemoData">填充示例数据</el-button>
        <pre class="code">{{ codeComplete }}</pre>
        <el-alert
          v-if="lastSubmitResult"
          :title="lastSubmitResult"
          :type="lastSubmitSuccess ? 'success' : 'error'"
          :closable="false"
          style="margin: 12px 0"
        />
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 留言 Demo 主组件
 *
 * 演示留言模块所有 API 调用方式。
 * 重点演示：表单提交（含校验）、列表分页、详情查询、完整业务流程。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref, reactive } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import {
  submitGuestbook,
  getGuestbookList,
  getGuestbookDetail,
} from './api'
import type { Guestbook, GuestbookSubmitParams } from './types'

const activeTab = ref('submit')

/* ---------- 场景1：提交 ---------- */
const formRef = ref<FormInstance>()
const submitting = ref(false)
const form = reactive<GuestbookSubmitParams>({
  name: '',
  title: '',
  bookmsg: '',
  contact: '',
})
const lastSubmitResult = ref('')
const lastSubmitSuccess = ref(false)

const rules: FormRules = {
  name: [{ required: true, message: '请输入姓名', trigger: 'blur' }],
  bookmsg: [
    { required: true, message: '请输入留言内容', trigger: 'blur' },
    { min: 5, message: '留言内容至少 5 个字符', trigger: 'blur' },
  ],
  contact: [
    {
      validator: (_rule, value, callback) => {
        if (!value) return callback()  // 选填
        // 简单的邮箱/手机号校验
        if (/^[\w.-]+@[\w.-]+\.\w+$/.test(value)) return callback()
        if (/^1\d{10}$/.test(value)) return callback()
        if (/^\d{5,12}$/.test(value)) return callback()  // QQ
        callback(new Error('请输入正确的邮箱/手机/QQ'))
      },
      trigger: 'blur',
    },
  ],
}

const handleSubmit = async () => {
  if (!formRef.value) return
  await formRef.value.validate(async (valid) => {
    if (!valid) return

    submitting.value = true
    lastSubmitResult.value = ''
    try {
      const res = await submitGuestbook({ ...form })
      lastSubmitResult.value = `提交成功！ID: ${res.data.id}，等待管理员审核`
      lastSubmitSuccess.value = true
      ElMessage.success('留言提交成功')
      resetForm()
      // 自动刷新列表
      if (activeTab.value !== 'submit') loadList()
    } catch (e: any) {
      lastSubmitResult.value = `提交失败：${e?.response?.data?.message || e?.message || '未知错误'}`
      lastSubmitSuccess.value = false
    } finally {
      submitting.value = false
    }
  })
}

const resetForm = () => {
  formRef.value?.resetFields()
}

/* ---------- 场景2：列表 ---------- */
const guestbookList = ref<Guestbook[]>([])
const totalCount = ref(0)
const page = ref(1)
const limit = ref(10)
const loading2 = ref(false)

const loadList = async () => {
  loading2.value = true
  try {
    const res = await getGuestbookList({
      page: page.value,
      limit: limit.value,
    })
    guestbookList.value = res.data.list
    totalCount.value = res.data.total
  } catch (e) {
    guestbookList.value = []
    totalCount.value = 0
  } finally {
    loading2.value = false
  }
}

/* ---------- 场景3：详情 ---------- */
const detailId = ref(1)
const detailData = ref<Guestbook | null>(null)
const loading3 = ref(false)

const loadDetail = async () => {
  loading3.value = true
  try {
    const res = await getGuestbookDetail(detailId.value)
    detailData.value = res.data
  } catch (e) {
    detailData.value = null
  } finally {
    loading3.value = false
  }
}

/* ---------- 场景4：完整业务 ---------- */
const fillDemoData = () => {
  form.name = '测试用户'
  form.title = '关于产品的咨询'
  form.bookmsg = '这是一条测试留言，用于演示提交功能。'
  form.contact = 'test@example.com'
}

/* ---------- 工具 ---------- */
const formatTime = (time?: number | string) => {
  if (!time) return '-'
  return new Date(typeof time === 'string' ? time : time * 1000).toLocaleString('zh-CN')
}

/* ---------- 代码片段 ---------- */
const codeSubmit = `// 1. 提交留言（含表单校验）
import { ref, reactive } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { submitGuestbook } from '@/views/modules/guestbook/demo/api'

const formRef = ref<FormInstance>()
const form = reactive({
  name: '',
  title: '',
  bookmsg: '',
  contact: '',
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入姓名' }],
  bookmsg: [{ required: true, message: '请输入留言内容' }],
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return
    try {
      const res = await submitGuestbook({ ...form })
      ElMessage.success('提交成功，等待审核')
      formRef.value?.resetFields()
    } catch (err) {
      // request 拦截器已自动提示
    }
  })
}`

const codeList = `// 2. 获取已审核留言列表
import { getGuestbookList } from '@/views/modules/guestbook/demo/api'

const list = ref([])
const total = ref(0)
const page = ref(1)
const limit = ref(10)

const load = async () => {
  const res = await getGuestbookList({ page: page.value, limit: limit.value })
  list.value = res.data.list
  total.value = res.data.total
}`

const codeDetail = `// 3. 获取留言详情
import { getGuestbookDetail } from '@/views/modules/guestbook/demo/api'
const res = await getGuestbookDetail(1)
console.log(res.data)`

const codeComplete = `// 4. 完整业务：提交 + 列表 + 详情
import {
  submitGuestbook,
  getGuestbookList,
  getGuestbookDetail,
} from '@/views/modules/guestbook/demo/api'

// 提交成功后立即刷新列表
const handleSubmit = async (form) => {
  await submitGuestbook(form)
  // 重新加载
  const res = await getGuestbookList({ page: 1, limit: 10 })
  list.value = res.data.list
}

// 防止重复提交：使用 submitting 标志位
const submitting = ref(false)
const handleClick = async () => {
  if (submitting.value) return
  submitting.value = true
  try {
    await submitGuestbook(form)
  } finally {
    submitting.value = false
  }
}`
</script>

<style scoped>
.guestbook-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.guestbook-demo h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}
.desc {
  color: #909399;
  margin-bottom: 16px;
}
.api-info {
  background: #ecf5ff;
  color: #409eff;
  padding: 8px 12px;
  border-left: 3px solid #409eff;
  font-family: 'Consolas', monospace;
  font-size: 13px;
  margin-bottom: 12px;
}
.code {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 14px;
  border-radius: 6px;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  overflow-x: auto;
  margin: 12px 0;
}
.result {
  margin-top: 16px;
  padding: 12px;
  background: #f8f9fb;
  border-radius: 6px;
}
.result h4 {
  margin: 0 0 12px;
  font-size: 14px;
  color: #303133;
}
.message-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}
.message-item {
  background: #fff;
  padding: 14px;
  border-radius: 6px;
  border: 1px solid #ebeef5;
}
.msg-header {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 8px;
  font-size: 13px;
}
.msg-name {
  font-weight: 600;
  color: #303133;
}
.msg-subject {
  color: #606266;
}
.msg-time {
  color: #909399;
  margin-left: auto;
}
.msg-body {
  color: #303133;
  line-height: 1.6;
  white-space: pre-wrap;
  word-break: break-word;
}
.msg-contact {
  margin-top: 8px;
  font-size: 12px;
  color: #909399;
}
.msg-reply {
  margin-top: 10px;
  padding: 10px 12px;
  background: #f0f9eb;
  border-radius: 4px;
  font-size: 13px;
  color: #67c23a;
}
.reply-label {
  font-weight: 600;
}
</style>
