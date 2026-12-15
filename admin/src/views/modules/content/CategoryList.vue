<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">分类管理</span>
            <span class="card-desc">管理内容分类及排序，支持多级分类</span>
          </div>
          <el-button type="primary" @click="handleAdd(null)" v-permission="'category:add'">
            <el-icon><Plus /></el-icon>新增
          </el-button>
        </div>
      </template>
      <el-table
        :data="tableData"
        style="width: 100%"
        stripe
        row-key="id"
        :tree-props="{ children: 'children', hasChildren: 'hasChildren' }"
        :expand-row-keys="expandRowKeys"
        @expand-change="handleExpandChange"
      >
        <el-table-column prop="name" label="分类名称" min-width="200">
          <template #default="{ row }">
            <span v-if="row.parent_id === 0">{{ row.name }}</span>
            <span v-else>├─ {{ row.name }}</span>
          </template>
        </el-table-column>
        <el-table-column prop="description" label="描述" min-width="200" show-overflow-tooltip />
        <el-table-column label="排序" width="120" align="center">
          <template #default="{ row }">
            <div class="sort-editor" v-if="editingRow?.id === row.id">
              <el-input-number 
                v-model="editSortValue" 
                :min="0" 
                style="width: 80px" 
                @blur="saveSort(row)"
                @keyup.enter="saveSort(row)"
              />
              <el-button size="small" type="primary" @click="saveSort(row)">保存</el-button>
              <el-button size="small" @click="cancelEdit">取消</el-button>
            </div>
            <div v-else class="sort-display">
              <span>{{ row.sort }}</span>
              <el-button size="small" link @click="startEdit(row)">编辑</el-button>
            </div>
          </template>
        </el-table-column>
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'danger'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="create_time" label="创建时间" min-width="180" />
        <el-table-column label="操作" width="240" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="success" size="small" link @click="handleAddChild(row)" :disabled="row.parent_id !== 0" v-permission="'category:add'">
              <el-icon><Plus /></el-icon>子类
            </el-button>
            <el-divider direction="vertical" />
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'category:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'category:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="500px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="80px">
        <el-form-item label="上级分类" prop="parent_id">
          <el-cascader
            v-model="form.parent_id"
            :options="categoryOptions"
            :props="{ checkStrictly: true, emitPath: false, value: 'id', label: 'name' }"
            placeholder="请选择上级分类（不选则为顶级）"
            clearable
            style="width: 100%"
          />
        </el-form-item>
        <el-form-item label="分类名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入分类名称" />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入描述" />
        </el-form-item>
        <el-form-item label="排序" prop="sort">
          <el-input-number v-model="form.sort" :min="0" style="width: 100%" />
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
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, computed } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

interface CategoryItem {
  id: number
  parent_id: number
  name: string
  description: string
  sort: number
  status: number
  create_time: string
  children?: CategoryItem[]
}

const tableData = ref<CategoryItem[]>([])
const total = ref(0)
const queryForm = reactive({
  page: 1,
  limit: 100
})
const dialogVisible = ref(false)
const dialogTitle = ref('新增分类')
const formRef = ref<FormInstance>()
// el-table 的 expand-row-keys 只接受 string[]，这里统一按字符串存储行键
const expandRowKeys = ref<string[]>([])
const categoryOptions = ref<CategoryItem[]>([])

const form = reactive({
  id: null as number | null,
  parent_id: null as number | null,
  name: '',
  description: '',
  sort: 0,
  status: 1
})

const editingRow = ref<CategoryItem | null>(null)
const editSortValue = ref(0)

const rules: FormRules = {
  name: [{ required: true, message: '请输入分类名称', trigger: 'blur' }]
}

const flatCategories = computed(() => {
  const result: CategoryItem[] = []
  const flatten = (items: CategoryItem[]) => {
    items.forEach(item => {
      result.push(item)
      if (item.children && item.children.length > 0) {
        flatten(item.children)
      }
    })
  }
  flatten(tableData.value)
  return result
})

const loadData = async () => {
  try {
    const res = await request.get('/category/tree')
    tableData.value = res.data || []
    total.value = flatCategories.value.length
    expandRowKeys.value = tableData.value.map(item => String(item.id))
  } catch (error) {
    console.error(error)
  }
}

const loadCategoryOptions = async () => {
  try {
    const res = await request.get('/category/tree')
    categoryOptions.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const handleExpandChange = (row: any) => {
  if (expandRowKeys.value.includes(String(row.id))) {
    expandRowKeys.value = expandRowKeys.value.filter(id => id !== String(row.id))
  } else {
    expandRowKeys.value.push(String(row.id))
  }
}

const handleAdd = (parent: CategoryItem | null) => {
  dialogTitle.value = parent ? `新增子分类（${parent.name}）` : '新增分类'
  Object.assign(form, {
    id: null,
    parent_id: parent?.id || null,
    name: '',
    description: '',
    sort: 0,
    status: 1
  })
  loadCategoryOptions()
  dialogVisible.value = true
}

const handleAddChild = (row: any) => {
  handleAdd(row)
}

const handleEdit = (row: any) => {
  dialogTitle.value = '编辑分类'
  Object.assign(form, {
    id: row.id,
    parent_id: row.parent_id === 0 ? null : row.parent_id,
    name: row.name,
    description: row.description,
    sort: row.sort,
    status: row.status
  })
  loadCategoryOptions()
  dialogVisible.value = true
}

const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除吗？' + (row.children && row.children.length > 0 ? '该分类下有子分类，将一并删除。' : ''), '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/category/delete/${row.id}`)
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
        const submitData = { ...form }
        if (submitData.parent_id === null) {
          submitData.parent_id = 0
        }
        if (form.id) {
          await request.post(`/category/edit/${form.id}`, submitData)
        } else {
          await request.post('/category/add', submitData)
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

const startEdit = (row: any) => {
  editingRow.value = row
  editSortValue.value = row.sort
}

const saveSort = async (row: any) => {
  if (editSortValue.value === row.sort) {
    cancelEdit()
    return
  }
  try {
    await request.post(`/category/edit/${row.id}`, { sort: editSortValue.value })
    row.sort = editSortValue.value
    ElMessage.success('排序修改成功')
    cancelEdit()
  } catch (error) {
    console.error(error)
    ElMessage.error('修改失败')
  }
}

const cancelEdit = () => {
  editingRow.value = null
  editSortValue.value = 0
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

.sort-display {
  display: flex;
  align-items: center;
  gap: 8px;
}

.sort-editor {
  display: flex;
  align-items: center;
  gap: 8px;
}
</style>
