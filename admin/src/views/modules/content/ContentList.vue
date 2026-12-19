<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">内容管理</span>
            <span class="card-desc">管理文章、新闻等内容发布</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'content:add'">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <div class="query-area">
        <el-form :inline="true" :model="queryForm" class="query-form">
          <el-form-item>
            <el-select v-model="queryForm.catid" placeholder="选择分类" clearable style="width: 150px">
              <el-option v-for="item in categoryList" :key="item.id" :label="item.name" :value="item.id" />
            </el-select>
          </el-form-item>
          <el-form-item>
            <el-input v-model="queryForm.keyword" placeholder="搜索标题、SEO标题或关键词" clearable :prefix-icon="Search" style="width: 240px" />
          </el-form-item>
          <el-form-item>
            <el-select v-model="queryForm.status" placeholder="状态" clearable style="width: 110px">
              <el-option label="全部" :value="''" />
              <el-option label="发布" :value="1" />
              <el-option label="草稿" :value="0" />
            </el-select>
          </el-form-item>
          <el-form-item label="添加日期">
            <el-date-picker
              v-model="dateRange"
              type="daterange"
              range-separator="至"
              start-placeholder="开始日期"
              end-placeholder="结束日期"
              value-format="YYYY-MM-DD"
              style="width: 240px"
            />
          </el-form-item>
          <el-form-item>
            <el-button type="primary" @click="loadData">搜索</el-button>
            <el-button @click="resetQuery">重置</el-button>
          </el-form-item>
        </el-form>
      </div>
      <div v-if="selectedRows.length > 0" class="batch-action-bar">
        <span class="batch-tip">已选择 {{ selectedRows.length }} 项</span>
        <el-button type="danger" size="small" @click="handleBatchDelete" v-permission="'content:batchDelete'">批量删除</el-button>
        <el-button type="primary" size="small" @click="moveCategoryDialogVisible = true">移动分类</el-button>
        <el-button type="success" size="small" @click="addFlagDialogVisible = true">增加属性</el-button>
        <el-button type="warning" size="small" @click="removeFlagDialogVisible = true">删除属性</el-button>
        <el-button type="info" size="small" @click="accessDialogVisible = true">设置权限</el-button>
        <el-button size="small" @click="clearSelection">取消选择</el-button>
      </div>
      <el-table :data="tableData" style="width: 100%" stripe @selection-change="handleSelectionChange">
        <el-table-column type="selection" width="50" align="center" />
        <el-table-column prop="id" label="ID" width="70" align="center" />
        <el-table-column prop="thumb" label="缩略图" width="80" align="center">
          <template #default="{ row }">
            <el-image v-if="row.thumb" :src="row.thumb" fit="cover" class="thumb-thumb" :preview-src-list="[row.thumb]" preview-teleported />
            <span v-else class="text-muted">-</span>
          </template>
        </el-table-column>
        <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip>
          <template #default="{ row }">
            <span :style="{ color: row.color || '' }">{{ row.title }}</span>
          </template>
        </el-table-column>
        <el-table-column label="分类" width="120">
          <template #default="{ row }">
            <el-tag effect="plain" round>{{ getCategoryName(row.catid) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="click" label="点击" width="70" align="center" />
        <el-table-column label="标记" width="180" align="center">
          <template #default="{ row }">
            <el-tag v-if="hasFlag(row.flag, '1')" type="danger" effect="dark" size="small" round style="margin-right: 4px">置顶</el-tag>
            <el-tag v-if="hasFlag(row.flag, '2')" type="warning" effect="dark" size="small" round style="margin-right: 4px">头条</el-tag>
            <el-tag v-if="hasFlag(row.flag, '3')" type="primary" effect="dark" size="small" round style="margin-right: 4px">特荐</el-tag>
            <el-tag v-if="hasFlag(row.flag, '4')" type="success" effect="dark" size="small" round style="margin-right: 4px">推荐</el-tag>
            <el-tag v-if="hasFlag(row.flag, '5')" type="info" effect="dark" size="small" round style="margin-right: 4px">热点</el-tag>
            <el-tag v-if="hasFlag(row.flag, '6')" type="info" effect="plain" size="small" round style="margin-right: 4px">幻灯</el-tag>
            <el-tag v-if="hasFlag(row.flag, '7')" type="warning" effect="plain" size="small" round>跳转</el-tag>
            <span v-if="!row.flag" class="text-muted">-</span>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="90" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '发布' : '草稿' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="listorder" label="排序" width="80" align="center" />
        <el-table-column label="添加时间" width="170">
          <template #default="{ row }">
            {{ formatTimestamp(row.inputtime) }}
          </template>
        </el-table-column>
        <el-table-column label="操作" width="320" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'content:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handlePreview(row)">预览</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleCopyLink(row)">复制链接</el-button>
            <el-divider direction="vertical" />
            <el-button type="info" size="small" link @click="handleShare(row)">分享</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'content:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
      <div class="pagination-area">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          :page-sizes="[10, 20, 50]"
          @current-change="loadData"
          @size-change="loadData"
          background
        />
      </div>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="1000px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="标题" prop="title">
              <el-input v-model="form.title" placeholder="请输入标题" />
            </el-form-item>
          </el-col>
          <el-col :span="6">
            <el-form-item label="标题颜色" prop="color">
              <el-color-picker v-model="form.color" show-alpha />
            </el-form-item>
          </el-col>
          <el-col :span="6">
            <el-form-item label="分类" prop="catid">
              <el-select v-model="form.catid" placeholder="请选择分类" style="width: 100%">
                <el-option v-for="item in categoryList" :key="item.id" :label="item.name" :value="item.id" />
              </el-select>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="SEO标题" prop="seo_title">
              <el-input v-model="form.seo_title" placeholder="请输入SEO标题" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="关键词" prop="keywords">
              <el-input v-model="form.keywords" placeholder="请输入关键词" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="来源" prop="copyfrom">
              <el-input v-model="form.copyfrom" placeholder="请输入来源" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="24">
            <el-form-item label="描述" prop="description">
              <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入描述" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="状态" prop="status">
              <el-radio-group v-model="form.status">
                <el-radio :value="1">发布</el-radio>
                <el-radio :value="0">草稿</el-radio>
              </el-radio-group>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="排序" prop="listorder">
              <el-input-number v-model="form.listorder" :min="0" :max="255" style="width: 100%" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-form-item label="缩略图" prop="thumb">
          <div class="thumb-upload-container">
            <el-upload
              class="thumb-uploader"
              action="#"
              :auto-upload="false"
              :show-file-list="false"
              :on-change="handleThumbChange"
              :before-upload="beforeThumbUpload"
              drag
            >
              <div v-if="form.thumb" class="thumb-preview">
                <el-image :src="form.thumb" fit="cover" class="thumb-image" :preview-src-list="[form.thumb]" />
                <div class="thumb-actions">
                  <el-button type="primary" size="small" @click.stop="handleRemoveThumb">移除</el-button>
                </div>
              </div>
              <div v-else class="thumb-placeholder">
                <el-icon class="thumb-icon"><Plus /></el-icon>
                <div class="thumb-text">点击或拖拽上传缩略图</div>
                <div class="thumb-hint">支持 jpg, png, gif, webp 格式，最大 10MB</div>
              </div>
            </el-upload>
          </div>
          <div v-if="uploadProgress > 0 && uploadProgress < 100" class="upload-progress">
            <el-progress :percentage="uploadProgress" :stroke-width="6" />
          </div>
        </el-form-item>
        <el-form-item label="内容" prop="content">
          <div class="editor-container">
            <QuillEditor v-model:content="form.content" contentType="html" theme="snow" toolbar="full" placeholder="请输入内容" />
          </div>
        </el-form-item>
        <el-row :gutter="20">
          <el-col :span="24">
            <el-form-item label="属性标记" prop="flag">
              <el-checkbox-group v-model="flagChecks">
                <el-checkbox value="1">置顶</el-checkbox>
                <el-checkbox value="2">头条</el-checkbox>
                <el-checkbox value="3">特荐</el-checkbox>
                <el-checkbox value="4">推荐</el-checkbox>
                <el-checkbox value="5">热点</el-checkbox>
                <el-checkbox value="6">幻灯</el-checkbox>
                <el-checkbox value="7">跳转</el-checkbox>
              </el-checkbox-group>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row v-if="flagChecks.includes('7')" :gutter="20">
          <el-col :span="12">
            <el-form-item label="跳转链接" prop="url">
              <el-input v-model="form.url" placeholder="请输入跳转链接" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-divider>访问权限设置</el-divider>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="访问类型">
              <el-select v-model="form.access_type" placeholder="请选择访问类型" style="width: 100%" @change="handleFormAccessTypeChange">
                <el-option label="公开（所有人可访问）" value="free" />
                <el-option label="登录（需要登录）" value="member" />
                <el-option label="会员组（指定会员组）" value="group" />
                <el-option label="指定用户（指定用户ID）" value="user" />
              </el-select>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item v-if="form.access_type === 'group'" label="会员组">
              <el-select v-model="form.access_group_ids" multiple placeholder="请选择会员组" style="width: 100%">
                <el-option v-for="group in groupList" :key="group.id" :label="group.name" :value="group.id" />
              </el-select>
            </el-form-item>
            <el-form-item v-else-if="form.access_type === 'user'" label="用户ID">
              <el-input v-model="form.access_user_ids" placeholder="多个用逗号分隔" />
            </el-form-item>
            <el-form-item v-else label=" ">
              <span style="color: #909399">所有人可访问</span>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row v-if="form.access_type !== 'free'" :gutter="20">
          <el-col :span="12">
            <el-form-item label="允许预览">
              <el-switch v-model="form.allow_guest_preview" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item v-if="form.allow_guest_preview" label="预览长度">
              <el-input-number v-model="form.preview_length" :min="0" :max="1000" style="width: 100%" />
              <span style="margin-left: 10px; color: #909399; font-size: 12px">字符</span>
            </el-form-item>
          </el-col>
        </el-row>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" :loading="submitting">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="moveCategoryDialogVisible" title="移动分类" width="400px">
      <el-form :model="batchForm" label-width="80px">
        <el-form-item label="目标分类">
          <el-select v-model="batchForm.catid" placeholder="请选择分类" style="width: 100%">
            <el-option v-for="item in categoryList" :key="item.id" :label="item.name" :value="item.id" />
          </el-select>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="moveCategoryDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleBatchMoveCategory" :loading="batchLoading">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="addFlagDialogVisible" title="增加属性" width="400px">
      <el-form :model="batchForm" label-width="80px">
        <el-form-item label="属性">
          <el-checkbox-group v-model="batchForm.addFlags">
            <el-checkbox value="1">置顶</el-checkbox>
            <el-checkbox value="2">头条</el-checkbox>
            <el-checkbox value="3">特荐</el-checkbox>
            <el-checkbox value="4">推荐</el-checkbox>
            <el-checkbox value="5">热点</el-checkbox>
            <el-checkbox value="6">幻灯</el-checkbox>
            <el-checkbox value="7">跳转</el-checkbox>
          </el-checkbox-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="addFlagDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleBatchAddFlag" :loading="batchLoading">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="removeFlagDialogVisible" title="删除属性" width="400px">
      <el-form :model="batchForm" label-width="80px">
        <el-form-item label="属性">
          <el-checkbox-group v-model="batchForm.removeFlags">
            <el-checkbox value="1">置顶</el-checkbox>
            <el-checkbox value="2">头条</el-checkbox>
            <el-checkbox value="3">特荐</el-checkbox>
            <el-checkbox value="4">推荐</el-checkbox>
            <el-checkbox value="5">热点</el-checkbox>
            <el-checkbox value="6">幻灯</el-checkbox>
            <el-checkbox value="7">跳转</el-checkbox>
          </el-checkbox-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="removeFlagDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleBatchRemoveFlag" :loading="batchLoading">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="accessDialogVisible" title="设置访问权限" width="500px">
      <el-alert title="为选中的内容批量设置访问权限" type="info" :closable="false" style="margin-bottom: 20px" />
      <el-form :model="accessForm" label-width="120px">
        <el-form-item label="访问类型">
          <el-select v-model="accessForm.access_type" placeholder="请选择访问类型" style="width: 100%" @change="handleAccessTypeChange">
            <el-option label="公开（所有人可访问）" value="free" />
            <el-option label="登录（需要登录）" value="member" />
            <el-option label="会员组（指定会员组）" value="group" />
            <el-option label="指定用户（指定用户ID）" value="user" />
          </el-select>
        </el-form-item>
        <el-form-item v-if="accessForm.access_type === 'group'" label="会员组">
          <el-select v-model="accessForm.group_ids" multiple placeholder="请选择会员组" style="width: 100%">
            <el-option v-for="group in groupList" :key="group.id" :label="group.name" :value="group.id" />
          </el-select>
        </el-form-item>
        <el-form-item v-if="accessForm.access_type === 'user'" label="用户ID">
          <el-input v-model="accessForm.user_ids" placeholder="请输入用户ID，多个用逗号分隔" />
        </el-form-item>
        <el-form-item v-if="accessForm.access_type !== 'free'" label="允许预览">
          <el-switch v-model="accessForm.allow_preview" />
          <span style="margin-left: 10px; color: #909399; font-size: 12px">开启后未登录或无权限用户可看到部分内容</span>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="accessDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleBatchSetAccess" :loading="batchLoading">确定</el-button>
      </template>
    </el-dialog>

    <!-- 分享二维码弹窗：内容分享链接通过后端 /share-url/content/{id} 动态生成 -->
    <ShareQrcodeDialog
      v-model="shareDialogVisible"
      :url="shareInfo.url"
      :title="shareInfo.title"
      type="content"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, onUnmounted, watch } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, View, CopyDocument, Search } from '@element-plus/icons-vue'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import request from '@/utils/request'
import { appUrl } from '@/utils/publicUrl'
import ShareQrcodeDialog from '@/components/ShareQrcodeDialog.vue'

const tableData = ref<any[]>([])
const total = ref(0)
const categoryList = ref<any[]>([])
const queryForm = reactive({
  page: 1,
  limit: 10,
  catid: '',
  keyword: '',
  status: '',
  start_date: '',
  end_date: ''
})
const dateRange = ref<[string, string] | null>(null)
const dialogVisible = ref(false)
const dialogTitle = ref('新增内容')
const formRef = ref<FormInstance>()
const submitLoading = ref(false)
const uploadProgress = ref(0)

// 批量操作相关弹窗显示状态
const selectedRows = ref<any[]>([])
const batchLoading = ref(false)
const moveCategoryDialogVisible = ref(false)
const addFlagDialogVisible = ref(false)
const removeFlagDialogVisible = ref(false)
// 设置访问权限弹窗显示状态
const accessDialogVisible = ref(false)
const submitting = ref(false)

// 分享弹窗相关状态
const shareDialogVisible = ref(false)
const shareInfo = reactive({
  url: '',
  title: ''
})

const batchForm = reactive({
  ids: [] as number[],
  catid: '',
  addFlags: [] as string[],
  removeFlags: [] as string[]
})

const accessForm = reactive({
  access_type: 'free',
  group_ids: [] as number[],
  user_ids: '',
  allow_preview: true
})

const groupList = ref<any[]>([])

const form = reactive({
  id: null as number | null,
  catid: 0,
  title: '',
  seo_title: '',
  color: '',
  inputtime: 0,
  updatetime: 0,
  keywords: '',
  description: '',
  click: 0,
  content: '',
  copyfrom: '',
  thumb: '',
  url: '',
  flag: '',
  status: 1,
  system: 0,
  listorder: 1,
  access_type: 'free',
  access_group_ids: [] as number[],
  access_user_ids: '',
  allow_guest_preview: true,
  preview_length: 200
})

const flagChecks = ref<string[]>([])

watch(flagChecks, (newVal) => {
  form.flag = newVal.join(',')
})

const rules: FormRules = {
  title: [{ required: true, message: '请输入标题', trigger: 'blur' }],
  content: [{ required: true, message: '请输入内容', trigger: 'blur' }]
}

const hasFlag = (flagStr: string, flag: string) => {
  if (!flagStr) return false
  return flagStr.split(',').includes(flag)
}

const getCategoryName = (catid: number) => {
  if (!catid) return '-'
  const category = categoryList.value.find(item => item.id === catid)
  return category?.name || '-'
}

const formatTimestamp = (timestamp: any) => {
  if (!timestamp) return '-'
  
  let ts: number
  if (typeof timestamp === 'string') {
    const trimmed = timestamp.trim()
    if (/^\d+$/.test(trimmed)) {
      ts = parseInt(trimmed, 10)
    } else {
      const parsed = Date.parse(timestamp)
      if (!isNaN(parsed)) {
        return new Date(parsed).toLocaleString('zh-CN')
      }
      return '-'
    }
  } else if (typeof timestamp === 'number') {
    ts = timestamp
  } else {
    return '-'
  }
  
  if (isNaN(ts)) return '-'
  
  let date: Date
  const tsStr = ts.toString()
  
  if (tsStr.length === 10) {
    date = new Date(ts * 1000)
  } else if (tsStr.length === 13) {
    date = new Date(ts)
  } else if (ts >= 1000000000000) {
    date = new Date(ts)
  } else {
    date = new Date(ts * 1000)
  }
  
  if (isNaN(date.getTime())) return '-'
  
  const pad = (n: number) => n.toString().padStart(2, '0')
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`
}

const loadData = async () => {
  if (dateRange.value && dateRange.value.length === 2) {
    queryForm.start_date = dateRange.value[0]
    queryForm.end_date = dateRange.value[1]
  } else {
    queryForm.start_date = ''
    queryForm.end_date = ''
  }
  try {
    const res = await request.get('/content/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

const loadCategories = async () => {
  try {
    const res = await request.get('/category/all')
    categoryList.value = res.data
  } catch (error) {
    console.error(error)
  }
}

const resetQuery = () => {
  queryForm.catid = ''
  queryForm.keyword = ''
  queryForm.status = ''
  queryForm.start_date = ''
  queryForm.end_date = ''
  dateRange.value = null
  queryForm.page = 1
  loadData()
}

const resetForm = () => {
  Object.assign(form, {
    id: null,
    catid: 0,
    title: '',
    seo_title: '',
    color: '',
    inputtime: 0,
    updatetime: 0,
    keywords: '',
    description: '',
    click: 0,
    content: '',
    copyfrom: '',
    thumb: '',
    url: '',
    flag: '',
    status: 1,
    system: 0,
    listorder: 1,
    access_type: 'free',
    access_group_ids: [],
    access_user_ids: '',
    allow_guest_preview: true,
    preview_length: 200
  })
  flagChecks.value = []
}

const handleAdd = () => {
  dialogTitle.value = '新增内容'
  resetForm()
  dialogVisible.value = true
}

const handleEdit = async (row: any) => {
  dialogTitle.value = '编辑内容'
  Object.assign(form, row)
  flagChecks.value = row.flag ? row.flag.split(',') : []
  
  try {
    const res = await request.get(`/content-access/get/content/${row.id}/content`)
    if (res.data && res.data.access_type) {
      form.access_type = res.data.access_type || 'free'
      const accessValue = res.data.access_value || []
      if (res.data.access_type === 'group') {
        form.access_group_ids = Array.isArray(accessValue) ? accessValue : (typeof accessValue === 'string' ? accessValue.split(',').map((id: string) => parseInt(id.trim())).filter((id: number) => !isNaN(id)) : [])
      } else if (res.data.access_type === 'user') {
        form.access_user_ids = Array.isArray(accessValue) ? accessValue.join(',') : (accessValue || '')
      }
      form.allow_guest_preview = Boolean(res.data.allow_guest_preview ?? true)
      form.preview_length = Number(res.data.preview_length) || 200
    }
  } catch (error) {
    console.log('加载权限配置失败，使用默认值', error)
  }
  
  dialogVisible.value = true
}

const handleFormAccessTypeChange = () => {
  if (form.access_type === 'group') {
    form.access_group_ids = []
  } else if (form.access_type === 'user') {
    form.access_user_ids = ''
  }
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/content/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const beforeThumbUpload = (file: File) => {
  const isImage = file.type.startsWith('image/')
  const isLt10M = file.size / 1024 / 1024 < 10

  if (!isImage) {
    ElMessage.error('只能上传图片文件！')
    return false
  }
  if (!isLt10M) {
    ElMessage.error('图片大小不能超过 10MB！')
    return false
  }
  return true
}

const handleThumbChange = async (file: any) => {
  const rawFile = file.raw
  if (!beforeThumbUpload(rawFile)) {
    return
  }

  uploadProgress.value = 0

  try {
    const formData = new FormData()
    formData.append('file', rawFile)

    const res = await request.post('/upload/image', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      },
      onUploadProgress: (progressEvent: any) => {
        if (progressEvent.total) {
          uploadProgress.value = Math.round((progressEvent.loaded * 100) / progressEvent.total)
        }
      }
    })

    if (res.code === 200 || res.code === 0) {
      form.thumb = res.data.url
      ElMessage.success('缩略图上传成功')
    } else {
      ElMessage.error(res.message || '上传失败')
    }
  } catch (error: any) {
    ElMessage.error(error.message || '上传失败，请重试')
  } finally {
    uploadProgress.value = 0
  }
}

const handleRemoveThumb = () => {
  form.thumb = ''
}

const handleSelectionChange = (rows: any[]) => {
  selectedRows.value = rows
}

const clearSelection = () => {
  selectedRows.value = []
}

const handleBatchDelete = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除的内容')
    return
  }
  try {
    await ElMessageBox.confirm(`确定要删除选中的 ${selectedRows.value.length} 项内容吗？`, '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/content/batchDelete', { ids })
    ElMessage.success('批量删除成功')
    clearSelection()
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleBatchMoveCategory = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要移动的内容')
    return
  }
  if (!batchForm.catid) {
    ElMessage.warning('请选择目标分类')
    return
  }
  batchLoading.value = true
  try {
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/content/batchMoveCategory', { ids, catid: batchForm.catid })
    ElMessage.success('移动分类成功')
    moveCategoryDialogVisible.value = false
    batchForm.catid = ''
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    batchLoading.value = false
  }
}

const handleBatchAddFlag = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要增加属性的内容')
    return
  }
  if (batchForm.addFlags.length === 0) {
    ElMessage.warning('请选择要增加的属性')
    return
  }
  batchLoading.value = true
  try {
    const ids = selectedRows.value.map(row => row.id)
    for (const flag of batchForm.addFlags) {
      await request.post('/content/batchAddFlag', { ids, flag })
    }
    ElMessage.success('增加属性成功')
    addFlagDialogVisible.value = false
    batchForm.addFlags = []
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    batchLoading.value = false
  }
}

const handleBatchRemoveFlag = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要删除属性的内容')
    return
  }
  if (batchForm.removeFlags.length === 0) {
    ElMessage.warning('请选择要删除的属性')
    return
  }
  batchLoading.value = true
  try {
    const ids = selectedRows.value.map(row => row.id)
    for (const flag of batchForm.removeFlags) {
      await request.post('/content/batchRemoveFlag', { ids, flag })
    }
    ElMessage.success('删除属性成功')
    removeFlagDialogVisible.value = false
    batchForm.removeFlags = []
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    batchLoading.value = false
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      submitting.value = true
      try {
        if (form.id) {
          await request.post(`/content/edit/${form.id}`, form)
        } else {
          await request.post('/content/add', form)
        }
        
        // 无论 access_type 是什么，都要保存/更新权限配置
        // free 类型也要写入数据库，确保明确标记为公开
        if (form.id) {
          await request.post('/content-access/save', {
            content_type: 'content',
            target_id: form.id,
            target_type: 'content',
            access_type: form.access_type || 'free',
            access_value: form.access_type === 'group' ? form.access_group_ids : (form.access_type === 'user' ? (form.access_user_ids || '').split(',').map((id: string) => parseInt(id.trim())).filter((id: number) => !isNaN(id)) : []),
            allow_guest_preview: form.access_type !== 'free' ? form.allow_guest_preview : false,
            preview_length: form.access_type !== 'free' ? form.preview_length : 0
          })
        }
        
        ElMessage.success('操作成功')
        dialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      } finally {
        submitting.value = false
      }
    }
  })
}

const handleAccessTypeChange = () => {
  if (accessForm.access_type === 'group') {
    accessForm.group_ids = []
  } else if (accessForm.access_type === 'user') {
    accessForm.user_ids = ''
  }
}

const loadGroups = async () => {
  try {
    const res = await request.get('/user-group/list', { params: { page: 1, limit: 100 } })
    groupList.value = res.data.list || []
  } catch (error) {
    console.error('加载会员组失败', error)
  }
}

const handleBatchSetAccess = async () => {
  if (selectedRows.value.length === 0) {
    ElMessage.warning('请先选择要设置权限的内容')
    return
  }
  if (accessForm.access_type === 'group' && accessForm.group_ids.length === 0) {
    ElMessage.warning('请选择至少一个会员组')
    return
  }
  if (accessForm.access_type === 'user' && !accessForm.user_ids.trim()) {
    ElMessage.warning('请输入用户ID')
    return
  }
  
  batchLoading.value = true
  try {
    const ids = selectedRows.value.map(row => row.id)
    await request.post('/content-access/batch-set', {
      content_type: 'content',
      target_ids: ids,
      target_type: 'content',
      access_type: accessForm.access_type,
      access_value: accessForm.access_type === 'group' ? accessForm.group_ids : (accessForm.access_type === 'user' ? accessForm.user_ids.split(',').map((id: string) => parseInt(id.trim())).filter((id: number) => !isNaN(id)) : []),
      allow_guest_preview: accessForm.allow_preview,
      preview_length: 200
    })
    ElMessage.success('权限设置成功')
    accessDialogVisible.value = false
    accessForm.access_type = 'free'
    accessForm.group_ids = []
    accessForm.user_ids = ''
    accessForm.allow_preview = true
    clearSelection()
    loadData()
  } catch (error) {
    console.error(error)
  } finally {
    batchLoading.value = false
  }
}

const getContentPreviewUrl = (row: any) => {
  // 前台地址来自环境变量（VITE_PUBLIC_ORIGIN / VITE_FRONTEND_BASE_PATH），代码内不写死域名端口
  return appUrl(`module/content/content-detail/${row.slug}`)
}

const handlePreview = (row: any) => {
  const url = getContentPreviewUrl(row)
  window.open(url, '_blank')
}

const handleCopyLink = async (row: any) => {
  const url = getContentPreviewUrl(row)
  try {
    await navigator.clipboard.writeText(url)
    ElMessage.success('链接已复制到剪贴板')
  } catch (error) {
    const textarea = document.createElement('textarea')
    textarea.value = url
    textarea.style.position = 'fixed'
    textarea.style.opacity = '0'
    document.body.appendChild(textarea)
    textarea.select()
    document.execCommand('copy')
    document.body.removeChild(textarea)
    ElMessage.success('链接已复制到剪贴板')
  }
}

/**
 * 打开分享二维码弹窗
 *
 * 调用后端 /share-url/content/{id} 获取完整的前台访问链接（域名从模块配置读取），
 * 拿到 URL 后传递给 ShareQrcodeDialog 渲染二维码。
 */
const handleShare = async (row: any) => {
  try {
    const res = await request.get(`/share-url/content/${row.id}`)
    const url = res.data?.url
    if (!url) {
      ElMessage.error('未获取到分享链接，请稍后重试')
      return
    }
    shareInfo.url = url
    shareInfo.title = row.title || '未命名内容'
    shareDialogVisible.value = true
  } catch (error) {
    console.error('[ContentList] 获取分享链接失败:', error)
    ElMessage.error('生成分享链接失败，请重试')
  }
}

onMounted(() => {
  loadData()
  loadCategories()
  loadGroups()
})

onUnmounted(() => {
  dialogVisible.value = false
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

.query-area {
  margin-bottom: 16px;
  padding: 16px;
  background: #f8f9fb;
  border-radius: 8px;
}

.query-form {
  margin-bottom: 0;
}

.query-form :deep(.el-form-item) {
  margin-bottom: 0;
}

.batch-action-bar {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  margin-bottom: 16px;
  background: #ecf5ff;
  border: 1px solid #d9ecff;
  border-radius: 6px;
}

.batch-tip {
  color: #409eff;
  font-weight: 500;
  margin-right: 8px;
}

.thumb-thumb {
  width: 48px;
  height: 32px;
  border-radius: 4px;
}

.text-muted {
  color: #c0c4cc;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.thumb-upload-container {
  width: 100%;
}

.thumb-uploader {
  width: 100%;
}

.thumb-uploader :deep(.el-upload) {
  width: 100%;
  border: 1px dashed #d9d9d9;
  border-radius: 8px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: border-color 0.3s;
}

.thumb-uploader :deep(.el-upload:hover) {
  border-color: #667eea;
}

.thumb-preview {
  width: 100%;
  min-height: 150px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  position: relative;
}

.thumb-image {
  width: 100%;
  max-height: 200px;
  display: block;
}

.thumb-actions {
  margin-top: 10px;
}

.thumb-placeholder {
  padding: 40px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

.thumb-icon {
  font-size: 40px;
  color: #c0c4cc;
  margin-bottom: 10px;
}

.thumb-text {
  color: #606266;
  font-size: 14px;
}

.thumb-hint {
  color: #909399;
  font-size: 12px;
  margin-top: 5px;
}

.upload-progress {
  margin-top: 10px;
}

.editor-container {
  width: 100%;
  border: 1px solid #dcdfe6;
  border-radius: 4px;
}

.editor-container :deep(.ql-container) {
  height: 300px;
  font-size: 14px;
}

.editor-container :deep(.ql-toolbar) {
  border-top: none;
  border-left: none;
  border-right: none;
  border-bottom: 1px solid #dcdfe6;
  border-radius: 4px 4px 0 0;
}

.editor-container :deep(.ql-container.ql-snow) {
  border: none;
}

.editor-container :deep(.ql-editor) {
  min-height: 280px;
}
</style>
