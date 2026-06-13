<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">角色管理</span>
            <span class="card-desc">管理系统角色及权限配置</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'role:add'">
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
        <el-table-column label="操作" width="280" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'role:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handlePermission(row)" v-permission="'role:setPermission'">权限</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handleModulePermission(row)" v-permission="'role:setModulePermission'">模块权限</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'role:delete'">删除</el-button>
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

    <el-dialog v-model="permissionDialogVisible" title="权限设置" width="700px" destroy-on-close>
      <div class="permission-tip">
        <el-icon><InfoFilled /></el-icon>
        <span>勾选菜单权限可访问对应模块，勾选操作权限可使用添加、编辑、删除等功能</span>
      </div>
      <el-tree
        ref="permissionTreeRef"
        :data="permissionTree"
        :props="treeProps"
        show-checkbox
        node-key="id"
        :default-expanded-keys="expandedKeys"
        :default-checked-keys="checkedKeys"
        class="permission-tree"
      >
        <template #default="{ node, data }">
          <div class="permission-node">
            <div class="permission-node-label">
              <el-icon v-if="data.type === 'menu'" class="permission-node-icon menu-icon">
                <Folder />
              </el-icon>
              <el-icon v-else class="permission-node-icon button-icon">
                <Operation />
              </el-icon>
              <span>{{ node.label }}</span>
            </div>
            <el-tag v-if="data.type === 'menu'" size="small" type="primary" effect="plain" class="permission-node-tag">菜单</el-tag>
            <el-tag v-else size="small" type="warning" effect="plain" class="permission-node-tag">操作</el-tag>
          </div>
        </template>
      </el-tree>
      <template #footer>
        <el-button @click="permissionDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSavePermission">确定</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="modulePermDialogVisible" title="模块权限设置" width="700px" destroy-on-close>
      <p class="module-perm-tip">设置该角色对各模块的安装和卸载权限。超级管理员和全权限角色不受此限制。</p>
      <el-table :data="modulePermList" style="width: 100%" size="small" v-loading="modulePermLoading">
        <el-table-column prop="module_name" label="模块名称" min-width="120" />
        <el-table-column prop="module_code" label="模块代码" min-width="100" />
        <el-table-column label="允许安装" width="100" align="center">
          <template #default="{ row }">
            <el-checkbox v-model="row.can_install" :disabled="row.is_system === 1" />
          </template>
        </el-table-column>
        <el-table-column label="允许卸载" width="100" align="center">
          <template #default="{ row }">
            <el-checkbox v-model="row.can_uninstall" :disabled="row.is_system === 1" />
          </template>
        </el-table-column>
        <el-table-column label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag v-if="row.is_system === 1" type="warning" size="small">系统</el-tag>
            <el-tag v-else-if="row.is_installed === 1" type="success" size="small">已安装</el-tag>
            <el-tag v-else type="info" size="small">未安装</el-tag>
          </template>
        </el-table-column>
      </el-table>
      <template #footer>
        <el-button @click="modulePermDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="handleSaveModulePermission" :loading="modulePermSaving">确定</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, InfoFilled, Folder, Operation } from '@element-plus/icons-vue'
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

// 模块权限相关
const modulePermDialogVisible = ref(false)
const modulePermList = ref<any[]>([])
const modulePermLoading = ref(false)
const modulePermSaving = ref(false)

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
    // 调用新的权限树接口，包含菜单权限和操作权限
    const res = await request.get('/role/permissionTree')
    if (res.code === 0 || res.code === 200) {
      permissionTree.value = res.data || []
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

// 模块权限管理
const handleModulePermission = async (row: any) => {
  if (row.id === 1) {
    ElMessage.info('超级管理员拥有所有模块权限，无需设置')
    return
  }

  currentRoleId.value = row.id
  modulePermDialogVisible.value = true
  modulePermLoading.value = true

  try {
    const res = await request.get(`/role/modulePermission/${row.id}`)
    if (res.code === 0 || res.code === 200) {
      modulePermList.value = (res.data || []).map((item: any) => ({
        ...item,
        can_install: !!item.can_install,
        can_uninstall: !!item.can_uninstall,
      }))
    }
  } catch (error) {
    console.error(error)
    modulePermList.value = []
  } finally {
    modulePermLoading.value = false
  }
}

const handleSaveModulePermission = async () => {
  modulePermSaving.value = true
  try {
    const permissions = modulePermList.value.map(item => ({
      module_code: item.module_code,
      can_install: item.can_install ? 1 : 0,
      can_uninstall: item.can_uninstall ? 1 : 0,
    }))
    await request.post(`/role/modulePermission/${currentRoleId.value}`, { permissions })
    ElMessage.success('模块权限设置成功')
    modulePermDialogVisible.value = false
  } catch (error) {
    console.error(error)
  } finally {
    modulePermSaving.value = false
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
  max-height: 500px;
  overflow-y: auto;
}

.permission-tip {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px;
  margin-bottom: 16px;
  background-color: #ecf5ff;
  border-radius: 4px;
  font-size: 13px;
  color: #409eff;
}

.permission-tip .el-icon {
  font-size: 16px;
}

.permission-node {
  display: flex;
  align-items: center;
  justify-content: space-between;
  width: 100%;
  padding-right: 8px;
}

.permission-node-label {
  display: flex;
  align-items: center;
  gap: 6px;
}

.permission-node-icon {
  font-size: 14px;
}

.permission-node-icon.menu-icon {
  color: #409eff;
}

.permission-node-icon.button-icon {
  color: #e6a23c;
}

.permission-node-tag {
  margin-left: 8px;
}

.module-perm-tip {
  margin: 0 0 12px 0;
  font-size: 13px;
  color: #909399;
}
</style>
