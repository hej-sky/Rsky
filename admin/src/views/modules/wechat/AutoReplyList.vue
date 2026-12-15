<template>
  <div>
    <!-- Tab 切换 + 搜索区 -->
    <el-card class="search-card">
      <el-tabs v-model="activeTab" @tab-change="handleTabChange" style="margin-bottom: 16px">
        <el-tab-pane label="关注回复" name="subscribe" />
        <el-tab-pane label="默认回复" name="default" />
        <el-tab-pane label="关键词回复" name="keyword" />
      </el-tabs>
      <el-form :model="searchForm" inline v-if="activeTab === 'keyword'">
        <el-form-item label="关键词">
          <el-input v-model="searchForm.keyword" placeholder="输入关键词搜索" clearable style="width: 180px" />
        </el-form-item>
        <el-form-item label="类型">
          <el-select v-model="searchForm.reply_type" placeholder="回复类型" clearable style="width: 120px">
            <el-option label="文本" value="text" />
            <el-option label="图片" value="image" />
            <el-option label="图文" value="news" />
          </el-select>
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSearch">搜索</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>

    <!-- 表格区 -->
    <el-card class="table-card">
      <template #header>
        <div style="display: flex; justify-content: space-between; align-items: center">
          <span style="font-weight: 600">{{ tabTitle }}</span>
          <el-button type="primary" size="small" @click="handleAdd" v-permission="'wechat-autoreply:add'">添加</el-button>
        </div>
      </template>

      <el-table :data="tableData" border style="width: 100%" v-loading="loading">
        <el-table-column prop="keyword" label="关键词" min-width="140">
          <template #default="{ row }">
            <span>{{ row.keyword === 'subscribe' ? '关注回复' : row.keyword === 'default' ? '默认回复' : row.keyword }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="reply_type_text" label="回复类型" width="80" />
        <el-table-column prop="reply_content" label="回复内容" min-width="200" show-overflow-tooltip />
        <el-table-column prop="status" label="状态" width="70">
          <template #default="{ row }">
            <el-tag :type="row.status == 1 ? 'success' : 'danger'" size="small">
              {{ row.status == 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" @click="handleEdit(row)" v-permission="'wechat-autoreply:edit'">编辑</el-button>
            <el-popconfirm title="确定要删除吗？" @confirm="handleDelete(row.id)">
              <template #reference>
                <el-button type="danger" size="small" v-permission="'wechat-autoreply:delete'">删除</el-button>
              </template>
            </el-popconfirm>
          </template>
        </el-table-column>
      </el-table>

      <!-- 分页 -->
      <el-pagination
        style="margin-top: 16px; text-align: right"
        v-model:current-page="searchForm.page"
        v-model:page-size="searchForm.limit"
        :page-sizes="[10, 20, 50, 100]"
        layout="total, sizes, prev, pager, next"
        :total="total"
        @current-change="fetchData"
        @size-change="handleSizeChange"
      />
    </el-card>

    <!-- 表单弹窗 -->
    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="680px" destroy-on-close>
      <el-form ref="formRef" :model="form" :rules="rules" label-width="100px" label-position="right">
        <!-- 关键词 -->
        <el-form-item label="关键词" prop="keyword">
          <el-input v-model="form.keyword" :disabled="isSpecialReply" placeholder="输入关键词，如：hello" />
        </el-form-item>

        <!-- 回复类型 -->
        <el-form-item label="回复类型" prop="reply_type">
          <el-radio-group v-model="form.reply_type" @change="onReplyTypeChange">
            <el-radio value="text">文本</el-radio>
            <el-radio value="image">图片</el-radio>
            <el-radio value="news">图文</el-radio>
          </el-radio-group>
        </el-form-item>

        <!-- 文本回复内容 -->
        <el-form-item v-if="form.reply_type === 'text'" label="回复内容" prop="reply_content">
          <el-input v-model="form.reply_content" type="textarea" :rows="4" placeholder="请输入回复文本" />
        </el-form-item>

        <!-- 图片回复：素材选择器 -->
        <el-form-item v-if="form.reply_type === 'image'" label="选择图片" prop="media_id">
          <div style="width: 100%">
            <el-button size="small" @click="showMaterialDialog" :disabled="materialListLoading">
              从素材库选择
            </el-button>
            <el-button size="small" type="primary" @click="triggerUpload" :loading="uploading">
              上传图片
            </el-button>
            <input ref="fileInput" type="file" accept="image/*" style="display: none" @change="handleFileUpload" />
            <div v-if="form.media_id" style="margin-top: 12px; display: flex; align-items: center; gap: 8px">
              <el-image
                :src="selectedMaterial?.url || selectedMaterial?.thumb_url"
                style="width: 80px; height: 80px; border-radius: 4px"
                fit="cover"
                referrerpolicy="no-referrer"
              />
              <div>
                <div style="font-size: 13px">{{ selectedMaterial?.title || '已选图片' }}</div>
                <el-button type="danger" size="small" text @click="clearMaterial">移除</el-button>
              </div>
            </div>
          </div>
        </el-form-item>

        <!-- 图文回复：关联内容 或 自定义图文 -->
        <template v-if="form.reply_type === 'news'">
          <el-form-item label="关联内容">
            <el-select v-model="form.link_type" placeholder="选择关联类型" clearable style="width: 100%" @change="onLinkTypeChange">
              <el-option label="关联内容" value="content" />
              <el-option label="关联单页" value="page" />
              <el-option label="关联导航" value="nav" />
              <el-option label="自定义图文" value="" />
            </el-select>
          </el-form-item>

          <!-- 关联内容选择 -->
          <el-form-item v-if="form.link_type" :label="linkLabel" prop="link_id">
            <el-select
              v-model="form.link_id"
              filterable
              placeholder="请选择"
              style="width: 100%"
              :loading="linkLoading"
              @visible-change="onLinkSelectVisibleChange"
            >
              <el-option v-for="item in linkOptions" :key="item.id" :label="item.title" :value="item.id" />
            </el-select>
          </el-form-item>

          <!-- 自定义图文编辑器 -->
          <div v-if="!form.link_type" style="border: 1px solid var(--el-border-color); border-radius: 6px; padding: 16px; margin-bottom: 16px">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px">
              <span style="font-weight: 600">自定义图文</span>
              <el-button size="small" @click="addCustomNewsItem">添加</el-button>
            </div>
            <div v-for="(item, index) in customNewsItems" :key="index" style="border: 1px solid var(--el-border-color-light); border-radius: 4px; padding: 12px; margin-bottom: 8px">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px">
                <span style="font-size: 13px; color: var(--el-text-color-secondary)">图文 {{ index + 1 }}</span>
                <el-button type="danger" size="small" text @click="removeCustomNewsItem(index)">删除</el-button>
              </div>
              <el-form-item label="标题" :prop="`customNewsItems.${index}.title`" label-width="50px" style="margin-bottom: 8px">
                <el-input v-model="item.title" placeholder="请输入标题" />
              </el-form-item>
              <el-form-item label="描述" :prop="`customNewsItems.${index}.description`" label-width="50px" style="margin-bottom: 8px">
                <el-input v-model="item.description" type="textarea" :rows="2" placeholder="请输入描述" />
              </el-form-item>
              <el-form-item label="封面" :prop="`customNewsItems.${index}.thumb`" label-width="50px" style="margin-bottom: 8px">
                <el-input v-model="item.thumb" placeholder="请输入封面图片URL" />
              </el-form-item>
              <el-form-item label="链接" :prop="`customNewsItems.${index}.url`" label-width="50px">
                <el-input v-model="item.url" placeholder="请输入跳转链接" />
              </el-form-item>
            </div>
          </div>
        </template>

        <!-- 匹配方式 -->
        <el-form-item label="匹配方式">
          <el-radio-group v-model="form.match_type">
            <el-radio :value="0">精确匹配</el-radio>
            <el-radio :value="1">模糊匹配</el-radio>
          </el-radio-group>
        </el-form-item>

        <!-- 状态 -->
        <el-form-item label="状态">
          <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
        </el-form-item>
      </el-form>

      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" :loading="submitLoading" v-permission="'wechat-autoreply:edit'">保存</el-button>
      </template>
    </el-dialog>

    <!-- 素材选择弹窗 -->
    <el-dialog v-model="materialDialogVisible" title="选择图片素材" width="700px" destroy-on-close>
      <div v-loading="materialListLoading" style="min-height: 200px">
        <div v-if="materialList.length === 0 && !materialListLoading" style="text-align: center; padding: 40px; color: var(--el-text-color-secondary)">
          暂无图片素材，请先上传或从微信同步
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px">
          <div
            v-for="item in materialList"
            :key="item.id"
            :class="['material-item', { 'material-selected': form.media_id === item.media_id }]"
            @click="selectMaterial(item)"
            style="cursor: pointer; border: 2px solid transparent; border-radius: 6px; overflow: hidden; transition: border-color 0.2s"
          >
            <el-image
              :src="item.url || item.thumb_url"
              style="width: 100%; height: 120px"
              fit="cover"
              referrerpolicy="no-referrer"
            />
            <div style="padding: 6px; font-size: 12px; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis">
              {{ item.title || '未命名' }}
            </div>
          </div>
        </div>
      </div>
      <template #footer>
        <el-button @click="materialDialogVisible = false">取消</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, nextTick, onMounted } from 'vue'
import { ElMessage, type FormInstance } from 'element-plus'
import request from '@/utils/request'

interface ListItem {
  id: number
  keyword: string
  reply_type: string
  reply_type_text?: string
  reply_content: string
  media_id?: string
  link_type?: string
  link_id?: number
  match_type: number
  status: number
}

const activeTab = ref('subscribe')
const tableData = ref<ListItem[]>([])
const total = ref(0)
const loading = ref(false)
const dialogVisible = ref(false)
const dialogTitle = ref('')
const formRef = ref<FormInstance>()
const submitLoading = ref(false)

const searchForm = reactive({
  keyword: '',
  reply_type: '',
  page: 1,
  limit: 10
})

const form = reactive({
  id: 0,
  keyword: '',
  reply_type: 'text',
  reply_content: '',
  media_id: '',
  link_type: '',
  link_id: 0,
  match_type: 0,
  status: 1
})

const rules = {
  keyword: [{ required: true, message: '请输入关键词', trigger: 'blur' }],
  reply_type: [{ required: true, message: '请选择回复类型', trigger: 'change' }],
  reply_content: [{ required: true, message: '请输入回复内容', trigger: 'blur' }],
  link_id: [{ required: true, message: '请选择关联内容', trigger: 'change' }],
  media_id: [{ required: true, message: '请选择或上传图片', trigger: 'change' }]
}

// 是否为关注回复或默认回复
const isSpecialReply = computed(() => form.keyword === 'subscribe' || form.keyword === 'default')

const tabTitle = computed(() => {
  const titles: Record<string, string> = {
    subscribe: '关注回复',
    default: '默认回复',
    keyword: '关键词回复'
  }
  return titles[activeTab.value] || '自动回复'
})

// 关联内容
const linkOptions = ref<any[]>([])
const linkLoading = ref(false)

// 素材相关
const materialDialogVisible = ref(false)
const materialList = ref<any[]>([])
const materialListLoading = ref(false)
const uploading = ref(false)
const fileInput = ref<HTMLInputElement>()
const selectedMaterial = ref<any>(null)

// 自定义图文
interface CustomNewsItem {
  title: string
  description: string
  thumb: string
  url: string
}
const customNewsItems = ref<CustomNewsItem[]>([])

const linkLabel = computed(() => {
  const labels: Record<string, string> = { content: '选择内容', page: '选择单页', nav: '选择导航' }
  return labels[form.link_type] || '选择'
})

const handleTabChange = () => {
  searchForm.page = 1
  searchForm.keyword = ''
  searchForm.reply_type = ''
  fetchData()
}

const fetchData = async () => {
  loading.value = true
  try {
    const params: any = { ...searchForm }
    // 关注回复和默认回复按 keyword 过滤
    if (activeTab.value === 'subscribe') {
      params.keyword = 'subscribe'
    } else if (activeTab.value === 'default') {
      params.keyword = 'default'
    }
    const res = await request.get('/wechatautoreply/list', { params })
    if (res.code === 200) {
      tableData.value = res.data.list || []
      total.value = res.data.total || 0
    }
  } catch (error) {
    ElMessage.error('获取数据失败')
  } finally {
    loading.value = false
  }
}

const handleSearch = () => {
  searchForm.page = 1
  fetchData()
}

const handleReset = () => {
  searchForm.keyword = ''
  searchForm.reply_type = ''
  searchForm.page = 1
  fetchData()
}

const handleSizeChange = () => {
  searchForm.page = 1
  fetchData()
}

const resetForm = () => {
  form.id = 0
  form.keyword = ''
  form.reply_type = 'text'
  form.reply_content = ''
  form.media_id = ''
  form.link_type = ''
  form.link_id = 0
  form.match_type = 0
  form.status = 1
  customNewsItems.value = []
  selectedMaterial.value = null
  nextTick(() => formRef.value?.clearValidate())
}

const handleAdd = () => {
  resetForm()
  // 关注回复和默认回复自动设置关键词
  if (activeTab.value === 'subscribe') {
    form.keyword = 'subscribe'
  } else if (activeTab.value === 'default') {
    form.keyword = 'default'
  }
  dialogTitle.value = '添加自动回复'
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  resetForm()
  Object.assign(form, {
    id: row.id,
    keyword: row.keyword,
    reply_type: row.reply_type,
    reply_content: row.reply_content,
    media_id: row.media_id || '',
    link_type: row.link_type || '',
    link_id: row.link_id || 0,
    match_type: row.match_type,
    status: row.status
  })

  // 加载自定义图文
  if (row.reply_type === 'news' && !row.link_type && row.reply_content) {
    try {
      const parsed = JSON.parse(row.reply_content)
      if (Array.isArray(parsed)) {
        customNewsItems.value = parsed.map((item: any) => ({
          title: item.title || '',
          description: item.description || '',
          thumb: item.thumb || '',
          url: item.url || ''
        }))
      } else if (parsed.title) {
        customNewsItems.value = [{
          title: parsed.title || '',
          description: parsed.description || '',
          thumb: parsed.thumb || '',
          url: parsed.url || ''
        }]
      }
    } catch {
      // 非 JSON 格式忽略
    }
  }

  // 如果有 media_id，尝试加载素材信息
  if (row.media_id && row.reply_type === 'image') {
    loadMaterialInfo(row.media_id)
  }

  dialogTitle.value = '编辑自动回复'
  dialogVisible.value = true
}

const loadMaterialInfo = async (mediaId: string) => {
  try {
    const res = await request.get('/wechat/material/getMaterialList', { params: { type: 'image' } })
    if (res.code === 200) {
      selectedMaterial.value = res.data?.find((m: any) => m.media_id === mediaId) || null
    }
  } catch {
    // 忽略错误
  }
}

const handleDelete = async (id: number) => {
  try {
    const res = await request.post(`/wechatautoreply/delete/${id}`)
    if (res.code === 200) {
      ElMessage.success('删除成功')
      fetchData()
    } else {
      ElMessage.error(res.message || '删除失败')
    }
  } catch (error) {
    ElMessage.error('删除失败')
  }
}

const onReplyTypeChange = () => {
  form.reply_content = ''
  form.media_id = ''
  form.link_type = ''
  form.link_id = 0
  customNewsItems.value = []
  selectedMaterial.value = null
}

const onLinkTypeChange = () => {
  form.link_id = 0
  linkOptions.value = []
  if (form.link_type) {
    loadLinkOptions()
  }
}

const onLinkSelectVisibleChange = async (visible: boolean) => {
  if (visible && form.link_type && linkOptions.value.length === 0) {
    await loadLinkOptions()
  }
}

const loadLinkOptions = async () => {
  if (!form.link_type) return
  linkLoading.value = true
  try {
    let apiUrl = ''
    switch (form.link_type) {
      case 'content':
        apiUrl = '/content/content/list'
        break
      case 'page':
        apiUrl = '/page/page/list'
        break
      case 'nav':
        apiUrl = '/nav/list'
        break
    }
    const res = await request.get(apiUrl, { params: { page: 1, limit: 100 } })
    if (res.code === 200) {
      const data = res.data.list || res.data || []
      linkOptions.value = data.map((item: any) => {
        if (form.link_type === 'nav') {
          return { id: item.id, title: item.name }
        }
        return { id: item.id, title: item.title }
      })
    }
  } catch (error) {
    ElMessage.error('加载选项失败')
  } finally {
    linkLoading.value = false
  }
}

// 素材相关方法
const showMaterialDialog = async () => {
  materialDialogVisible.value = true
  await loadMaterials()
}

const loadMaterials = async () => {
  materialListLoading.value = true
  try {
    const res = await request.get('/wechat/material/getMaterialList', { params: { type: 'image' } })
    if (res.code === 200) {
      materialList.value = res.data || []
    }
  } catch {
    ElMessage.error('加载素材失败')
  } finally {
    materialListLoading.value = false
  }
}

const selectMaterial = (item: any) => {
  form.media_id = item.media_id
  selectedMaterial.value = item
  materialDialogVisible.value = false
}

const clearMaterial = () => {
  form.media_id = ''
  selectedMaterial.value = null
}

const triggerUpload = () => {
  fileInput.value?.click()
}

const handleFileUpload = async (event: Event) => {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return

  const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/bmp']
  if (!allowedTypes.includes(file.type)) {
    ElMessage.error('仅支持 JPG/PNG/GIF/BMP 格式')
    return
  }

  if (file.size > 10 * 1024 * 1024) {
    ElMessage.error('文件大小不能超过 10MB')
    return
  }

  uploading.value = true
  try {
    const formData = new FormData()
    formData.append('file', file)

    const res = await request.post('/wechat/material/upload', formData, {
      headers: { 'Content-Type': 'multipart/form-data' }
    })

    if (res.code === 200) {
      ElMessage.success('上传成功')
      form.media_id = res.data.media_id
      selectedMaterial.value = {
        title: file.name,
        url: res.data.url,
        thumb_url: res.data.url,
        media_id: res.data.media_id
      }
    } else {
      ElMessage.error(res.message || '上传失败')
    }
  } catch {
    ElMessage.error('上传失败')
  } finally {
    uploading.value = false
    input.value = ''
  }
}

// 自定义图文
const addCustomNewsItem = () => {
  customNewsItems.value.push({ title: '', description: '', thumb: '', url: '' })
}

const removeCustomNewsItem = (index: number) => {
  customNewsItems.value.splice(index, 1)
}

const handleSubmit = async () => {
  if (!formRef.value) return

  if (form.reply_type === 'image' && !form.media_id) {
    ElMessage.warning('请选择或上传图片')
    return
  }

  if (form.reply_type === 'news') {
    if (!form.link_type && customNewsItems.value.length === 0) {
      ElMessage.warning('请添加自定义图文或选择关联内容')
      return
    }
  }

  await formRef.value.validate(async (valid) => {
    if (!valid) return

    if (form.reply_type === 'news' && !form.link_type) {
      form.reply_content = JSON.stringify(customNewsItems.value.filter(item => item.title))
    }

    if (form.reply_type === 'image') {
      form.reply_content = ''
    }

    submitLoading.value = true
    try {
      const api = form.id ? `/wechatautoreply/edit/${form.id}` : '/wechatautoreply/add'
      const res = await request.post(api, form)
      if (res.code === 200) {
        ElMessage.success(form.id ? '编辑成功' : '添加成功')
        dialogVisible.value = false
        fetchData()
      } else {
        ElMessage.error(res.message || '保存失败')
      }
    } catch (error) {
      ElMessage.error('保存失败')
    } finally {
      submitLoading.value = false
    }
  })
}

onMounted(() => {
  fetchData()
})
</script>

<style scoped>
.search-card {
  margin-bottom: 16px;
}
.material-item:hover {
  border-color: var(--el-color-primary);
}
.material-selected {
  border-color: var(--el-color-primary) !important;
}
</style>
