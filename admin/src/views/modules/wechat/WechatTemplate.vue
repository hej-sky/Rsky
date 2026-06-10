<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">模板消息管理</span>
            <span class="card-desc">管理微信模板消息及发送记录</span>
          </div>
        </div>
      </template>

      <!-- Tab切换 -->
      <el-tabs v-model="activeTab" class="template-tabs">
        <!-- 模板列表 -->
        <el-tab-pane label="模板列表" name="list">
          <div class="tab-actions">
            <el-button type="primary" @click="handleAddTemplate">
              <el-icon><Plus /></el-icon>添加模板
            </el-button>
            <el-button @click="loadTemplates">
              <el-icon><Refresh /></el-icon>刷新列表
            </el-button>
          </div>
          <el-table :data="templateData" style="width: 100%" stripe>
            <el-table-column prop="id" label="ID" width="80" align="center" />
            <el-table-column prop="template_id" label="模板ID" min-width="180" show-overflow-tooltip />
            <el-table-column prop="title" label="标题" min-width="150" show-overflow-tooltip />
            <el-table-column prop="status" label="状态" width="100" align="center">
              <template #default="{ row }">
                <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
                  {{ row.status === 1 ? '启用' : '禁用' }}
                </el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="create_time" label="创建时间" width="180" />
            <el-table-column label="操作" width="200" align="center" fixed="right">
              <template #default="{ row }">
                <el-button type="primary" size="small" link @click="handleEditTemplate(row)">编辑</el-button>
                <el-divider direction="vertical" />
                <el-button type="success" size="small" link @click="handleUseTemplate(row)">使用</el-button>
                <el-divider direction="vertical" />
                <el-button type="danger" size="small" link @click="handleDeleteTemplate(row)">删除</el-button>
              </template>
            </el-table-column>
          </el-table>
          <div class="pagination-area">
            <el-pagination v-model:current-page="templateQuery.page" v-model:page-size="templateQuery.limit"
              :total="templateTotal" layout="total, sizes, prev, pager, next, jumper" :page-sizes="[10, 20, 50]"
              @current-change="loadTemplates" @size-change="loadTemplates" background />
          </div>
        </el-tab-pane>

        <!-- 发送记录 -->
        <el-tab-pane label="发送记录" name="log">
          <el-form :inline="true" :model="logQueryForm" class="query-form">
            <el-form-item>
              <el-input v-model="logQueryForm.openid" placeholder="搜索OpenID" clearable style="width: 180px" />
            </el-form-item>
            <el-form-item>
              <el-input v-model="logQueryForm.template_id" placeholder="搜索模板ID" clearable style="width: 180px" />
            </el-form-item>
            <el-form-item>
              <el-button type="primary" @click="loadSendLog">搜索</el-button>
              <el-button @click="resetLogQuery">重置</el-button>
            </el-form-item>
          </el-form>
          <el-table :data="logData" style="width: 100%" stripe>
            <el-table-column prop="id" label="ID" width="80" align="center" />
            <el-table-column prop="openid" label="OpenID" min-width="180" show-overflow-tooltip />
            <el-table-column prop="template_id" label="模板ID" min-width="180" show-overflow-tooltip />
            <el-table-column prop="url" label="跳转链接" min-width="200" show-overflow-tooltip />
            <el-table-column prop="status" label="状态" width="100" align="center">
              <template #default="{ row }">
                <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round>
                  {{ row.status === 1 ? '成功' : '失败' }}
                </el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="send_time" label="发送时间" width="180" />
          </el-table>
          <div class="pagination-area">
            <el-pagination v-model:current-page="logQueryForm.page" v-model:page-size="logQueryForm.limit"
              :total="logTotal" layout="total, sizes, prev, pager, next, jumper" :page-sizes="[10, 20, 50]"
              @current-change="loadSendLog" @size-change="loadSendLog" background />
          </div>
        </el-tab-pane>

        <!-- 发送模板 -->
        <el-tab-pane label="发送模板" name="send">
          <el-form :model="sendForm" label-width="120px" style="max-width: 700px">
            <el-form-item label="粉丝OpenID">
              <el-input v-model="sendForm.openid" placeholder="请输入粉丝openid" clearable />
            </el-form-item>
            <el-form-item label="模板ID">
              <el-select v-model="sendForm.template_id" placeholder="请选择模板" clearable style="width: 100%" filterable>
                <el-option v-for="tpl in templateOptions" :key="tpl.id" :label="`${tpl.title} (${tpl.template_id})`"
                  :value="tpl.template_id" />
              </el-select>
            </el-form-item>
            <el-form-item label="模板数据">
              <el-input v-model="sendForm.data_json" type="textarea" :rows="6"
                placeholder='请输入JSON格式数据，如：{"keyword1":{"value":"测试"},"keyword2":{"value":"进行中"}}' />
              <div class="form-tip">JSON格式：每个字段的value为必填，color可选</div>
            </el-form-item>
            <el-form-item label="跳转链接">
              <el-input v-model="sendForm.url" placeholder="请输入跳转链接（可选）" clearable />
            </el-form-item>
            <el-form-item>
              <el-button type="primary" @click="handleSendTemplate">
                <el-icon><Promotion /></el-icon>发送
              </el-button>
              <el-button @click="resetSendForm">重置</el-button>
            </el-form-item>
          </el-form>
        </el-tab-pane>
      </el-tabs>
    </el-card>

    <!-- 添加/编辑模板对话框 -->
    <el-dialog v-model="templateDialogVisible" :title="templateDialogTitle" width="600px" destroy-on-close>
      <el-form :model="templateForm" :rules="templateRules" ref="templateFormRef" label-width="100px">
        <el-form-item label="模板ID" prop="template_id">
          <el-input v-model="templateForm.template_id" placeholder="请输入微信模板ID" />
        </el-form-item>
        <el-form-item label="标题" prop="title">
          <el-input v-model="templateForm.title" placeholder="请输入模板标题" />
        </el-form-item>
        <el-form-item label="内容" prop="content">
          <el-input v-model="templateForm.content" type="textarea" :rows="4" placeholder="请输入模板内容说明" />
        </el-form-item>
        <el-form-item label="示例" prop="example">
          <el-input v-model="templateForm.example" type="textarea" :rows="3" placeholder="请输入使用示例" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="templateDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleTemplateSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Refresh, Promotion } from '@element-plus/icons-vue'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

const activeTab = ref('list')

// ==================== 模板列表 ====================

const templateData = ref<any[]>([])
const templateTotal = ref(0)
const templateOptions = ref<any[]>([])

const templateQuery = reactive({
  page: 1,
  limit: 20
})

/**
 * 加载模板列表
 */
const loadTemplates = async () => {
  try {
    const res = await wechatApi.template.list({
      page: templateQuery.page,
      limit: templateQuery.limit
    })
    templateData.value = res.data?.list || []
    templateTotal.value = res.data?.total || 0
    // 同时更新发送表单的模板下拉选项
    templateOptions.value = templateData.value
  } catch (error) {
    console.error(error)
  }
}

/**
 * 打开添加模板对话框
 */
const handleAddTemplate = () => {
  isEditTemplate.value = false
  Object.assign(templateForm, {
    id: null,
    template_id: '',
    title: '',
    content: '',
    example: ''
  })
  templateDialogVisible.value = true
}

/**
 * 打开编辑模板对话框
 */
const handleEditTemplate = (row: any) => {
  isEditTemplate.value = true
  Object.assign(templateForm, row)
  templateDialogVisible.value = true
}

/**
 * 删除模板
 */
const handleDeleteTemplate = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该模板吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await wechatApi.template.delete(row.id)
    ElMessage.success('删除成功')
    loadTemplates()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 使用模板（跳转到发送Tab）
 */
const handleUseTemplate = (row: any) => {
  activeTab.value = 'send'
  sendForm.template_id = row.template_id
}

// 模板对话框相关
const templateDialogVisible = ref(false)
const isEditTemplate = ref(false)
const templateFormRef = ref<FormInstance>()

const templateForm = reactive({
  id: null as number | null,
  template_id: '',
  title: '',
  content: '',
  example: ''
})

const templateRules: FormRules = {
  template_id: [{ required: true, message: '请输入模板ID', trigger: 'blur' }],
  title: [{ required: true, message: '请输入模板标题', trigger: 'blur' }]
}

const templateDialogTitle = computed(() => (isEditTemplate.value ? '编辑模板' : '添加模板'))

/**
 * 提交模板表单
 */
const handleTemplateSubmit = async () => {
  await templateFormRef.value?.validate(async (valid) => {
    if (!valid) return
    try {
      if (isEditTemplate.value && templateForm.id) {
        await wechatApi.template.edit(templateForm.id, {
          template_id: templateForm.template_id,
          title: templateForm.title,
          content: templateForm.content,
          example: templateForm.example
        })
      } else {
        await wechatApi.template.add({
          template_id: templateForm.template_id,
          title: templateForm.title,
          content: templateForm.content,
          example: templateForm.example
        })
      }
      ElMessage.success('操作成功')
      templateDialogVisible.value = false
      loadTemplates()
    } catch (error) {
      console.error(error)
    }
  })
}

// ==================== 发送记录 ====================

const logData = ref<any[]>([])
const logTotal = ref(0)

const logQueryForm = reactive({
  page: 1,
  limit: 20,
  openid: '',
  template_id: ''
})

/**
 * 加载发送记录
 */
const loadSendLog = async () => {
  try {
    const res = await wechatApi.template.sendLog({
      page: logQueryForm.page,
      limit: logQueryForm.limit,
      openid: logQueryForm.openid,
      template_id: logQueryForm.template_id
    })
    logData.value = res.data?.list || []
    logTotal.value = res.data?.total || 0
  } catch (error) {
    console.error(error)
  }
}

/**
 * 重置发送记录查询
 */
const resetLogQuery = () => {
  logQueryForm.openid = ''
  logQueryForm.template_id = ''
  logQueryForm.page = 1
  loadSendLog()
}

// ==================== 发送模板 ====================

const sendForm = reactive({
  openid: '',
  template_id: '',
  data_json: '',
  url: ''
})

/**
 * 发送模板消息
 */
const handleSendTemplate = async () => {
  if (!sendForm.openid) {
    ElMessage.warning('请输入粉丝OpenID')
    return
  }
  if (!sendForm.template_id) {
    ElMessage.warning('请选择或输入模板ID')
    return
  }

  // 解析JSON格式的data
  let templateData: Record<string, any>
  try {
    templateData = sendForm.data_json ? JSON.parse(sendForm.data_json) : {}
  } catch {
    ElMessage.error('模板数据JSON格式错误')
    return
  }

  await requireWechatApi(async () => {
    try {
      const res = await wechatApi.template.send({
        openid: sendForm.openid,
        template_id: sendForm.template_id,
        data: templateData,
        url: sendForm.url || undefined
      })
      ElMessage.success(res.message || '发送成功')
      resetSendForm()
      loadSendLog()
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
  sendForm.template_id = ''
  sendForm.data_json = ''
  sendForm.url = ''
}

onMounted(() => {
  loadTemplates()
  loadSendLog()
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

.template-tabs {
  margin-top: 8px;
}

.tab-actions {
  display: flex;
  gap: 8px;
  margin-bottom: 16px;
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

.form-tip {
  color: #909399;
  font-size: 12px;
  margin-top: 4px;
  line-height: 1.4;
}
</style>
