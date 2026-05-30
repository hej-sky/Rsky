<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">自动回复管理</span>
            <span class="card-desc">管理微信公众号自动回复规则</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增规则
          </el-button>
        </div>
      </template>
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="keyword" label="关键词" width="150" />
        <el-table-column prop="match_type_text" label="匹配类型" width="120" align="center">
          <template #default="{ row }">
            <el-tag :type="row.match_type == 0 ? 'primary' : 'warning'" effect="plain" round>
              {{ row.match_type_text }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="reply_type_text" label="回复类型" width="120" align="center" />
        <el-table-column prop="reply_content" label="回复内容" min-width="200" show-overflow-tooltip />
        <el-table-column prop="link_type_text" label="关联内容" width="150" align="center">
          <template #default="{ row }">
            <el-tag v-if="row.link_type_text && row.link_type_text !== '未关联'" type="success" effect="plain" round>
              {{ row.link_type_text }}
            </el-tag>
            <span v-else class="text-muted">未关联</span>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="700px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="关键词" prop="keyword">
          <el-input v-model="form.keyword" placeholder="请输入关键词，default表示默认回复" />
        </el-form-item>
        <el-form-item label="匹配类型" prop="match_type">
          <el-radio-group v-model="form.match_type">
            <el-radio :value="0">精确匹配</el-radio>
            <el-radio :value="1">模糊匹配</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="回复类型" prop="reply_type">
          <el-radio-group v-model="form.reply_type">
            <el-radio value="text">文本</el-radio>
            <el-radio value="image">图片</el-radio>
            <el-radio value="news">图文</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="回复内容" prop="reply_content">
          <el-input v-model="form.reply_content" type="textarea" :rows="4" placeholder="请输入回复内容" />
        </el-form-item>
        
        <el-divider content-position="left">关联内容设置</el-divider>
        
        <el-form-item label="关联类型" prop="link_type">
          <el-select v-model="form.link_type" placeholder="请选择关联类型" clearable style="width: 100%" @change="handleLinkTypeChange">
            <el-option label="内容详情" value="content" :disabled="!modules.content?.installed" />
            <el-option label="单页内容" value="page" :disabled="!modules.page?.installed" />
            <el-option label="导航路径" value="nav" />
          </el-select>
          <div v-if="form.link_type === 'content' && !modules.content?.installed" class="form-tip">
            <el-alert type="warning" :closable="false" show-icon>
              内容管理插件未安装，请先安装该插件
            </el-alert>
          </div>
          <div v-if="form.link_type === 'page' && !modules.page?.installed" class="form-tip">
            <el-alert type="warning" :closable="false" show-icon>
              单页管理插件未安装，请先安装该插件
            </el-alert>
          </div>
        </el-form-item>

        <el-form-item v-if="form.link_type === 'content'" label="选择内容" prop="link_id">
          <el-select 
            v-model="form.link_id" 
            placeholder="请选择内容" 
            filterable 
            remote 
            :remote-method="searchContent" 
            :loading="contentLoading"
            style="width: 100%"
            clearable
          >
            <el-option 
              v-for="item in contentOptions" 
              :key="item.id" 
              :label="item.title" 
              :value="item.id" 
            />
          </el-select>
        </el-form-item>

        <el-form-item v-if="form.link_type === 'page'" label="选择单页" prop="link_id">
          <el-select 
            v-model="form.link_id" 
            placeholder="请选择单页" 
            filterable 
            remote 
            :remote-method="searchPage" 
            :loading="pageLoading"
            style="width: 100%"
            clearable
          >
            <el-option 
              v-for="item in pageOptions" 
              :key="item.id" 
              :label="item.title" 
              :value="item.id" 
            />
          </el-select>
        </el-form-item>

        <el-form-item v-if="form.link_type === 'nav'" label="选择导航" prop="link_id">
          <el-select 
            v-model="form.link_id" 
            placeholder="请选择导航" 
            filterable 
            style="width: 100%"
            clearable
          >
            <el-option 
              v-for="item in navOptions" 
              :key="item.catid" 
              :label="item.catname" 
              :value="item.catid" 
            />
          </el-select>
        </el-form-item>

        <el-form-item label="状态" prop="status">
          <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

const tableData = ref<any[]>([])
const dialogVisible = ref(false)
const dialogTitle = ref('新增规则')
const formRef = ref<FormInstance>()

const modules = ref<any>({
  content: { installed: false },
  page: { installed: false },
  nav: { installed: true }
})

const contentOptions = ref<any[]>([])
const pageOptions = ref<any[]>([])
const navOptions = ref<any[]>([])
const contentLoading = ref(false)
const pageLoading = ref(false)

const form = reactive({
  id: null as number | null,
  keyword: '',
  match_type: 0,
  reply_type: 'text',
  reply_content: '',
  link_type: '',
  link_id: 0,
  status: 1
})

const rules: FormRules = {
  keyword: [{ required: true, message: '请输入关键词', trigger: 'blur' }],
  reply_type: [{ required: true, message: '请选择回复类型', trigger: 'change' }],
  reply_content: [{ required: true, message: '请输入回复内容', trigger: 'blur' }]
}

const loadModules = async () => {
  try {
    const res = await request.get('/wechatautoreply/getAvailableModules')
    modules.value = res.data
  } catch (error) {
    console.error(error)
  }
}

const loadData = async () => {
  try {
    const res = await request.get('/wechatautoreply/list')
    tableData.value = res.data.list
  } catch (error) {
    console.error(error)
  }
}

const handleAdd = () => {
  dialogTitle.value = '新增规则'
  Object.assign(form, {
    id: null,
    keyword: '',
    match_type: 0,
    reply_type: 'text',
    reply_content: '',
    link_type: '',
    link_id: 0,
    status: 1
  })
  contentOptions.value = []
  pageOptions.value = []
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑规则'
  Object.assign(form, row)
  if (row.link_type === 'content' && row.link_id) {
    loadContentOptions(row.link_id)
  } else if (row.link_type === 'page' && row.link_id) {
    loadPageOptions(row.link_id)
  } else if (row.link_type === 'nav') {
    loadNavOptions()
  }
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/wechatautoreply/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleLinkTypeChange = (type: string) => {
  form.link_id = 0
  if (type === 'content') {
    searchContent('')
  } else if (type === 'page') {
    searchPage('')
  } else if (type === 'nav') {
    loadNavOptions()
  }
}

const searchContent = async (keyword: string) => {
  contentLoading.value = true
  try {
    const res = await request.get('/wechatautoreply/getContentList', {
      params: { keyword, limit: 50 }
    })
    contentOptions.value = res.data.list
  } catch (error) {
    console.error(error)
  } finally {
    contentLoading.value = false
  }
}

const loadContentOptions = async (selectedId: number) => {
  try {
    const res = await request.get('/wechatautoreply/getContentList', {
      params: { limit: 100 }
    })
    contentOptions.value = res.data.list
  } catch (error) {
    console.error(error)
  }
}

const searchPage = async (keyword: string) => {
  pageLoading.value = true
  try {
    const res = await request.get('/wechatautoreply/getPageList', {
      params: { keyword, limit: 50 }
    })
    pageOptions.value = res.data.list
  } catch (error) {
    console.error(error)
  } finally {
    pageLoading.value = false
  }
}

const loadPageOptions = async (selectedId: number) => {
  try {
    const res = await request.get('/wechatautoreply/getPageList', {
      params: { limit: 100 }
    })
    pageOptions.value = res.data.list
  } catch (error) {
    console.error(error)
  }
}

const loadNavOptions = async () => {
  try {
    const res = await request.get('/wechatautoreply/getNavList')
    navOptions.value = res.data
  } catch (error) {
    console.error(error)
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/wechatautoreply/edit/${form.id}`, form)
        } else {
          await request.post('/wechatautoreply/add', form)
        }
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      }
    }
  })
}

onMounted(() => {
  loadModules()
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

.text-muted {
  color: #909399;
}

.form-tip {
  margin-top: 8px;
}
</style>
