<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">微信菜单</span>
            <span class="card-desc">管理微信公众号菜单</span>
          </div>
          <div class="card-actions">
            <el-button type="primary" @click="handleAdd" v-permission="'wechat-menu:add'">
              <el-icon><Plus /></el-icon>新增菜单
            </el-button>
            <el-button type="default" @click="handleSync">
              <el-icon><Refresh /></el-icon>同步菜单
            </el-button>
          </div>
        </div>
      </template>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="name" label="菜单名称" min-width="120" />
        <el-table-column prop="parent_name" label="上级菜单" min-width="120" />
        <el-table-column prop="type" label="菜单类型" width="120" align="center">
          <template #default="{ row }">
            <el-tag :type="getTypeTagType(row.type)">{{ getTypeName(row.type) }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="key" label="菜单KEY" min-width="150" show-overflow-tooltip />
        <el-table-column prop="url" label="跳转链接" min-width="200" show-overflow-tooltip />
        <el-table-column prop="sort" label="排序" width="100" align="center" />
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'wechat-menu:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'wechat-menu:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="上级菜单" prop="parent_id">
          <el-select v-model="form.parent_id" placeholder="请选择上级菜单" clearable>
            <el-option label="顶级菜单" :value="0" />
            <el-option v-for="item in parentMenuList" :key="item.id" :label="item.name" :value="item.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="菜单名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入菜单名称" />
        </el-form-item>
        <el-form-item label="菜单类型" prop="type">
          <el-select v-model="form.type" placeholder="请选择菜单类型" @change="handleTypeChange">
            <el-option label="点击事件" :value="'click'" />
            <el-option label="跳转URL" :value="'view'" />
            <el-option label="扫码推事件" :value="'scancode_push'" />
            <el-option label="扫码推事件且弹出消息" :value="'scancode_waitmsg'" />
            <el-option label="弹出系统拍照发图" :value="'pic_sysphoto'" />
            <el-option label="弹出拍照或者相册发图" :value="'pic_photo_or_album'" />
            <el-option label="弹出微信相册发图器" :value="'pic_weixin'" />
            <el-option label="弹出地理位置选择器" :value="'location_select'" />
            <el-option label="跳转小程序" :value="'miniprogram'" />
            <el-option label="跳转图文消息URL" :value="'view_limited'" />
          </el-select>
        </el-form-item>
        <el-form-item v-if="needField('key')" label="菜单KEY" prop="key">
          <el-input v-model="form.key" placeholder="请输入菜单KEY" />
        </el-form-item>
        <el-form-item v-if="needField('url')" label="跳转链接" prop="url">
          <el-input v-model="form.url" placeholder="请输入跳转链接" />
        </el-form-item>
        <el-form-item v-if="needField('media_id')" label="素材ID" prop="media_id">
          <el-input v-model="form.media_id" placeholder="请输入永久素材media_id" />
        </el-form-item>
        <el-form-item v-if="needField('appid')" label="小程序AppID" prop="appid">
          <el-input v-model="form.appid" placeholder="请输入小程序AppID" />
        </el-form-item>
        <el-form-item v-if="needField('pagepath')" label="小程序页面路径" prop="pagepath">
          <el-input v-model="form.pagepath" placeholder="请输入小程序页面路径" />
        </el-form-item>
        <el-form-item label="排序" prop="sort">
          <el-input-number v-model="form.sort" :min="0" :max="99" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit" v-permission="'wechat-menu:edit'">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted, onActivated } from 'vue'
import { Plus, Refresh } from '@element-plus/icons-vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

const tableData = ref<any[]>([])
const parentMenuList = ref<any[]>([])
const dialogVisible = ref(false)
const isEdit = ref(false)
const formRef = ref<FormInstance>()

const form = reactive({
  id: null as number | null,
  parent_id: 0,
  name: '',
  type: 'click',
  key: '',
  url: '',
  media_id: '',
  appid: '',
  pagepath: '',
  sort: 0
})

// 各菜单类型需要的字段映射
const typeFieldMap: Record<string, string[]> = {
  click: ['key'],
  view: ['url'],
  scancode_push: ['key'],
  scancode_waitmsg: ['key'],
  pic_sysphoto: ['key'],
  pic_photo_or_album: ['key'],
  pic_weixin: ['key'],
  location_select: ['key'],
  miniprogram: ['url', 'appid', 'pagepath'],
  view_limited: ['media_id']
}

const needField = (field: string) => {
  const fields = typeFieldMap[form.type] || []
  return fields.includes(field)
}

const handleTypeChange = () => {
  const keepFields = typeFieldMap[form.type] || []
  if (!keepFields.includes('key')) form.key = ''
  if (!keepFields.includes('url')) form.url = ''
  if (!keepFields.includes('media_id')) form.media_id = ''
  if (!keepFields.includes('appid')) form.appid = ''
  if (!keepFields.includes('pagepath')) form.pagepath = ''
}

const rules: FormRules = {
  name: [{ required: true, message: '请输入菜单名称', trigger: 'blur' }],
  type: [{ required: true, message: '请选择菜单类型', trigger: 'change' }]
}

const dialogTitle = computed(() => (isEdit.value ? '编辑菜单' : '新增菜单'))

const typeMap: Record<string, string> = {
  click: '点击事件',
  view: '跳转URL',
  scancode_push: '扫码推事件',
  scancode_waitmsg: '扫码推事件且弹出消息',
  pic_sysphoto: '弹出系统拍照发图',
  pic_photo_or_album: '弹出拍照或者相册发图',
  pic_weixin: '弹出微信相册发图器',
  location_select: '弹出地理位置选择器',
  miniprogram: '跳转小程序',
  view_limited: '跳转图文消息URL'
}

const getTypeName = (type: string) => typeMap[type] || type

const getTypeTagType = (type: string) => {
  if (type === 'view') return 'success'
  if (type === 'click') return 'warning'
  return 'info'
}

const loadData = async () => {
  try {
    const res = await request.get('/wechat/menu/list')
    // 修复：优先使用 list 字段，确保是数组格式
    const list = res.data?.list ?? res.data ?? []
    tableData.value = Array.isArray(list) ? list : []
    parentMenuList.value = tableData.value.filter(item => !item.parent_id)
  } catch (error) {
    console.error('加载微信菜单失败:', error)
    tableData.value = []
    parentMenuList.value = []
  }
}

const handleAdd = () => {
  isEdit.value = false
  Object.assign(form, { id: null, parent_id: 0, name: '', type: 'click', key: '', url: '', media_id: '', appid: '', pagepath: '', sort: 0 })
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  isEdit.value = true
  Object.assign(form, row)
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该菜单吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/wechat/menu/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleSync = async () => {
  await requireWechatApi(async () => {
    try {
      await request.post('/wechat/menu/sync')
      ElMessage.success('同步成功')
      loadData()
    } catch (error) {
      console.error(error)
    }
  })
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/wechat/menu/edit/${form.id}`, form)
        } else {
          await request.post('/wechat/menu/add', form)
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
  loadData()
})

// KeepAlive 缓存恢复时刷新数据
onActivated(() => {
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

.card-actions {
  display: flex;
  gap: 8px;
}
</style>