<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">角色管理</span>
            <span class="card-desc">管理系统角色及权限配置</span>
          </div>
          <el-button type="primary" @click="handleAdd">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="name" label="角色名称" min-width="150" />
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" min-width="180" />
        <el-table-column label="操作" width="220" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handlePermission(row)">权限</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)">删除</el-button>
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

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="500px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="80px">
        <el-form-item label="角色名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入角色名称" />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入描述" />
        </el-form-item>
        <el-form-item label="状态" prop="status">
          <el-radio-group v-model="form.status">
            <el-radio :value="1">启用</el-radio>
            <el-radio :value="0">禁用</el-radio>
          </el-radio-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSubmit">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="permissionDialogVisible" title="权限设置" width="600px" destroy-on-close>
      <el-tree
        ref="permissionTreeRef"
        :data="permissionTree"
        :props="treeProps"
        show-checkbox
        node-key="id"
        :default-expanded-keys="expandedKeys"
        :default-checked-keys="checkedKeys"
        class="permission-tree"
      />
      <template #footer>
        <el-button @click="permissionDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSavePermission">确定</el-button>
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
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 10
})
const dialogVisible = ref(false)
const dialogTitle = ref('新增角色')
const formRef = ref<FormInstance>()
const form = reactive({
  id: null as number | null,
  name: '',
  description: '',
  status: 1
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入角色名称', trigger: 'blur' }]
}

const permissionDialogVisible = ref(false)
const permissionTreeRef = ref<any>()
const permissionTree = ref<any[]>([])
const expandedKeys = ref<number[]>([])
const checkedKeys = ref<number[]>([])
const currentRoleId = ref<number>(0)

const treeProps = {
  label: 'name',
  children: 'children'
}

const loadData = async () => {
  try {
    const res = await request.get('/role/list', { params: queryForm })
    tableData.value = res.data.list
    total.value = res.data.total
  } catch (error) {
    console.error(error)
  }
}

const loadPermissionTree = async () => {
  try {
    const res = await request.get('/menu/tree')
    if (res.code === 0 || res.code === 200) {
      permissionTree.value = res.data || []
      // 展开所有节点
      expandedKeys.value = getAllKeys(res.data || [])
    }
  } catch (error) {
    console.error(error)
  }
}

const getAllKeys = (nodes: any[]): number[] => {
  const keys: number[] = []
  nodes.forEach(node => {
    keys.push(node.id)
    if (node.children && node.children.length > 0) {
      keys.push(...getAllKeys(node.children))
    }
  })
  return keys
}

const handleAdd = () => {
  dialogTitle.value = '新增角色'
  Object.assign(form, {
    id: null,
    name: '',
    description: '',
    status: 1
  })
  dialogVisible.value = true
}

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑角色'
  Object.assign(form, {
    id: row.id,
    name: row.name,
    description: row.description,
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
    await request.post(`/role/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handlePermission = async (row: any) => {
  if (row.id === 1) {
    ElMessage.info('超级管理员拥有所有权限，无需设置')
    return
  }
  
  currentRoleId.value = row.id
  permissionDialogVisible.value = true
  
  await loadPermissionTree()
  
  try {
    const res = await request.get(`/role/permission/${row.id}`)
    if (res.code === 0 || res.code === 200) {
      const ids = res.data.permission_ids || []
      if (ids.includes('*')) {
        const allLeafKeys = getAllLeafKeys(permissionTree.value)
        checkedKeys.value = allLeafKeys
      } else {
        checkedKeys.value = ids
      }
    }
  } catch (error) {
    console.error(error)
    checkedKeys.value = []
  }
}

const getAllLeafKeys = (nodes: any[]): number[] => {
  const keys: number[] = []
  nodes.forEach(node => {
    if (!node.children || node.children.length === 0) {
      keys.push(node.id)
    } else {
      keys.push(...getAllLeafKeys(node.children))
    }
  })
  return keys
}

const handleSavePermission = async () => {
  const checkedNodes = permissionTreeRef.value?.getCheckedNodes(true) || []
  const permissionIds = checkedNodes.map((node: any) => node.id).join(',')
  
  try {
    await request.post(`/role/permission/${currentRoleId.value}`, { permission_ids: permissionIds })
    ElMessage.success('权限设置成功')
    permissionDialogVisible.value = false
  } catch (error) {
    console.error(error)
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/role/edit/${form.id}`, form)
        } else {
          await request.post('/role/add', form)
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

.permission-tree {
  max-height: 400px;
  overflow-y: auto;
}
</style>
