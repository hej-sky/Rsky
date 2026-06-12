<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">栏目管理</span>
            <span class="card-desc">管理前端导航栏目结构</span>
          </div>
          <el-button type="primary" @click="handleAdd(null)" v-permission="'nav:add'">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <el-table
        :data="tableData"
        style="width: 100%"
        stripe
        row-key="catid"
        :tree-props="{ children: 'children', hasChildren: 'hasChildren' }"
        default-expand-all
      >
        <el-table-column prop="catname" label="栏目名称" min-width="200">
          <template #default="{ row }">
            <span v-if="row.parentid === 0">{{ row.catname }}</span>
            <span v-else>├─ {{ row.catname }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="catdir" label="栏目目录" width="120" show-overflow-tooltip />
        <el-table-column prop="subtitle" label="副标题" width="120" show-overflow-tooltip />
        <el-table-column prop="listorder" label="排序" width="80" align="center" />
        <el-table-column prop="display" label="显示" width="80" align="center">
          <template #default="{ row }">
            <el-tag :type="row.display === 1 ? 'success' : 'danger'" effect="dark" round>
              {{ row.display === 1 ? '是' : '否' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="target" label="打开方式" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.target === 1 ? 'warning' : 'info'" effect="dark" round size="small">
              {{ row.target === 1 ? '新窗口' : '当前' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="pclink" label="PC链接" min-width="150" show-overflow-tooltip />
        <el-table-column label="操作" width="240" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="success" size="small" link @click="handleAddChild(row)" :disabled="row.parentid !== 0" v-permission="'nav:add'">
              <el-icon><Plus /></el-icon>子类
            </el-button>
            <el-divider direction="vertical" />
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'nav:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'nav:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="750px" destroy-on-close>
      <el-alert
        title="字段使用规则"
        type="info"
        :closable="false"
        show-icon
        style="margin-bottom: 16px"
      >
        <template #default>
          <div style="font-size: 13px; line-height: 1.6">
            <strong>1. 类型决定行为：</strong><br>
            • <strong>列表 (0)</strong>：跳转至文章列表页（自动根据ID生成链接）。<br>
            • <strong>单页 (1)</strong>：跳转至静态单页（如关于我们）。<br>
            • <strong>外链 (2)</strong>：跳转至 <strong>PC链接</strong> 中填写的网址，此时 <strong>打开方式</strong> 字段生效。<br>
            <strong>2. 栏目目录：</strong>用于生成SEO友好的短链接（如 <code>/news</code>），建议使用英文字母。
          </div>
        </template>
      </el-alert>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="上级栏目" prop="parentid">
              <el-cascader
                v-model="form.parentid"
                :options="navOptions"
                :props="{ checkStrictly: true, emitPath: false, value: 'catid', label: 'catname' }"
                placeholder="请选择上级栏目（不选则为顶级）"
                clearable
                style="width: 100%"
              />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="栏目名称" prop="catname">
              <el-input v-model="form.catname" placeholder="请输入栏目名称" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="栏目目录" prop="catdir">
              <el-input v-model="form.catdir" placeholder="SEO路径，如 /about" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="副标题" prop="subtitle">
              <el-input v-model="form.subtitle" placeholder="可选" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="栏目图片" prop="catimg">
              <el-input v-model="form.catimg" placeholder="请输入栏目图片URL" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="SEO标题" prop="seo_title">
              <el-input v-model="form.seo_title" placeholder="请输入SEO标题" />
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="排序" prop="listorder">
              <el-input-number v-model="form.listorder" :min="0" style="width: 100%" />
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="显示" prop="display">
              <el-radio-group v-model="form.display">
                <el-radio :value="1">是</el-radio>
                <el-radio :value="0">否</el-radio>
              </el-radio-group>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="打开方式" prop="target">
              <el-radio-group v-model="form.target">
                <el-radio :value="0">当前窗口</el-radio>
                <el-radio :value="1">新窗口</el-radio>
              </el-radio-group>
            </el-form-item>
          </el-col>
          <el-col :span="12">
            <el-form-item label="类型" prop="type">
              <el-select v-model="form.type" style="width: 100%">
                <el-option :value="0" label="列表" />
                <el-option :value="1" label="单页" />
                <el-option :value="2" label="外链" />
              </el-select>
            </el-form-item>
          </el-col>
        </el-row>
        <el-row :gutter="20">
          <el-col :span="12">
            <el-form-item label="PC链接" prop="pclink">
              <el-input v-model="form.pclink" placeholder="请输入PC链接" />
            </el-form-item>
          </el-col>
          <el-col :span="12"></el-col>
        </el-row>
        <el-form-item label="SEO关键词" prop="seo_keywords">
          <el-input v-model="form.seo_keywords" placeholder="请输入SEO关键词" />
        </el-form-item>
        <el-form-item label="SEO描述" prop="seo_description">
          <el-input v-model="form.seo_description" type="textarea" :rows="2" placeholder="请输入SEO描述" />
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

interface NavItem {
  catid: number
  parentid: number
  catname: string
  catdir: string
  subtitle: string
  catimg: string
  type: number
  listorder: number
  display: number
  target: number
  pclink: string
  arrparentid: string
  arrchildid: string
  seo_title: string
  seo_keywords: string
  seo_description: string
  children?: NavItem[]
}

const tableData = ref<NavItem[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 100
})
const dialogVisible = ref(false)
const dialogTitle = ref('新增栏目')
const formRef = ref<FormInstance>()
const navOptions = ref<NavItem[]>([])

const form = reactive({
  catid: null as number | null,
  parentid: null as number | null,
  catname: '',
  catdir: '',
  subtitle: '',
  catimg: '',
  type: 0,
  listorder: 0,
  display: 1,
  target: 0,
  pclink: '',
  seo_title: '',
  seo_keywords: '',
  seo_description: ''
})

const rules: FormRules = {
  catname: [{ required: true, message: '请输入栏目名称', trigger: 'blur' }],
  catdir: [{ required: true, message: '请输入栏目目录', trigger: 'blur' }]
}

const loadData = async () => {
  try {
    const res = await request.get('/nav/tree')
    tableData.value = res.data || []
    
    const flatten = (items: NavItem[]): number => {
      let count = 0
      items.forEach(item => {
        count++
        if (item.children && item.children.length > 0) {
          count += flatten(item.children)
        }
      })
      return count
    }
    total.value = flatten(tableData.value)
  } catch (error) {
    console.error(error)
  }
}

const loadNavOptions = async () => {
  try {
    const res = await request.get('/nav/tree')
    navOptions.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const handleAdd = (parent: NavItem | null) => {
  dialogTitle.value = parent ? `新增子栏目（${parent.catname}）` : '新增栏目'
  Object.assign(form, {
    catid: null,
    parentid: parent?.catid || null,
    catname: '',
    catdir: '',
    subtitle: '',
    catimg: '',
    type: 0,
    listorder: 0,
    display: 1,
    target: 0,
    pclink: '',
    seo_title: '',
    seo_keywords: '',
    seo_description: ''
  })
  loadNavOptions()
  dialogVisible.value = true
}

const handleAddChild = (row: NavItem) => {
  handleAdd(row)
}

const handleEdit = (row: NavItem) => {
  dialogTitle.value = '编辑栏目'
  Object.assign(form, {
    catid: row.catid,
    parentid: row.parentid === 0 ? null : row.parentid,
    catname: row.catname || '',
    catdir: row.catdir || '',
    subtitle: row.subtitle || '',
    catimg: row.catimg || '',
    type: row.type ?? 0,
    listorder: row.listorder || 0,
    display: row.display ?? 1,
    target: row.target ?? 0,
    pclink: row.pclink || '',
    seo_title: row.seo_title || '',
    seo_keywords: row.seo_keywords || '',
    seo_description: row.seo_description || ''
  })
  loadNavOptions()
  dialogVisible.value = true
}

const handleDelete = async (row: NavItem) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？' + (row.children && row.children.length > 0 ? '该栏目下有子栏目，将一并删除。' : ''), '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/nav/delete/${row.catid}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        const submitData: any = { ...form }
        if (submitData.parentid === null) {
          submitData.parentid = 0
        }
        if (form.catid) {
          await request.post(`/nav/edit/${form.catid}`, submitData)
        } else {
          await request.post('/nav/add', submitData)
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

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>