<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">菜单管理</span>
            <span class="card-desc">管理系统导航菜单，支持内链/外链、排序、无限子类</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'menu:add'">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <el-table :data="tableData" style="width: 100%" row-key="id" :tree-props="{ children: 'children' }" stripe>
        <el-table-column prop="name" label="菜单名称" min-width="180" />
        <el-table-column prop="icon" label="图标" width="80" align="center">
          <template #default="{ row }">
            <el-icon v-if="row.icon" :size="16"><component :is="row.icon" /></el-icon>
            <span v-else class="text-muted">-</span>
          </template>
        </el-table-column>
        <el-table-column prop="type" label="链接类型" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.type === 'outer' ? 'warning' : 'success'" effect="dark" round>
              {{ row.type === 'outer' ? '外链' : '内链' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="链接" min-width="160" show-overflow-tooltip>
          <template #default="{ row }">
            <span v-if="row.type === 'outer'">{{ row.url || '-' }}</span>
            <span v-else>{{ row.path || '-' }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '显示' : '隐藏' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'menu:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'menu:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="520px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="90px">
        <el-form-item label="菜单名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入菜单名称" />
        </el-form-item>
        <el-form-item label="链接类型" prop="type">
          <el-radio-group v-model="form.type">
            <el-radio value="inner">内链</el-radio>
            <el-radio value="outer">外链</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item v-if="form.type === 'inner'" label="路由路径" prop="path">
          <el-input v-model="form.path" placeholder="请输入路由路径，如 /admin/list" />
        </el-form-item>
        <el-form-item v-if="form.type === 'inner'" label="组件路径" prop="component">
          <el-input v-model="form.component" placeholder="请输入组件路径，如 AdminList" />
        </el-form-item>
        <el-form-item v-if="form.type === 'outer'" label="外链地址" prop="url">
          <el-input v-model="form.url" placeholder="请输入外链地址，如 https://example.com" />
        </el-form-item>
        <el-form-item label="图标" prop="icon">
          <el-input v-model="form.icon" placeholder="请输入图标名称，如 Setting" />
        </el-form-item>
        <el-form-item label="父级菜单" prop="parent_id">
          <el-select v-model="form.parent_id" placeholder="请选择父级菜单" style="width: 100%">
            <el-option label="无（顶级菜单）" :value="0" />
            <el-option v-for="item in menuList" :key="item.id" :label="item.name" :value="item.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="排序" prop="sort">
          <el-input-number v-model="form.sort" :min="0" style="width: 100%" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-radio-group v-model="form.status">
            <el-radio :value="1">显示</el-radio>
            <el-radio :value="0">隐藏</el-radio>
          </el-radio-group>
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
const menuList = ref<any[]>([])
const dialogVisible = ref(false)
const dialogTitle = ref('新增菜单')
const formRef = ref<FormInstance>()
const form = reactive({
  id: null as number | null,
  name: '',
  icon: '',
  path: '',
  component: '',
  url: '',
  type: 'inner',
  parent_id: 0,
  sort: 0,
  status: 1
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入菜单名称', trigger: 'blur' }],
  type: [{ required: true, message: '请选择链接类型', trigger: 'change' }]
}

const loadData = async () => {
  try {
    const res = await request.get('/menu/list')
    tableData.value = buildTree(res.data, 0)
    menuList.value = res.data.filter((item: any) => item.parent_id === 0)
  } catch (error) {
    console.error(error)
  }
}

const buildTree = (data: any[], parentId: number) => {
  const tree: any[] = []
  for (const item of data) {
    if (item.parent_id === parentId) {
      const children = buildTree(data, item.id)
      if (children.length) {
        item.children = children
      }
      tree.push(item)
    }
  }
  return tree.sort((a, b) => a.sort - b.sort)
}

const handleAdd = () => {
  dialogTitle.value = '新增菜单'
  Object.assign(form, {
    id: null,
    name: '',
    icon: '',
    path: '',
    component: '',
    url: '',
    type: 'inner',
    parent_id: 0,
    sort: 0,
    status: 1
  })
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑菜单'
  Object.assign(form, {
    id: row.id,
    name: row.name,
    icon: row.icon,
    path: row.path,
    component: row.component,
    url: row.url || '',
    type: row.type || 'inner',
    parent_id: row.parent_id,
    sort: row.sort,
    status: row.status
  })
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/menu/delete/${row.id}`)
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
        if (form.id) {
          await request.post(`/menu/edit/${form.id}`, form)
        } else {
          await request.post('/menu/add', form)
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

.text-muted {
  color: #c0c4cc;
}
</style>
