<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">标签管理</span>
            <span class="card-desc">管理全局自定义标签，在内容中使用 {标签别名} 格式，前端渲染时自动替换为对应的值</span>
          </div>
          <el-button type="primary" @click="handleAdd" v-permission="'tag:add'">
            <el-icon><Plus /></el-icon>新增标签
          </el-button>
        </div>
      </template>
      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="name" label="标签名称" width="150" />
        <el-table-column prop="slug" label="标签别名" width="150">
          <template #default="{ row }">
            <el-tag type="info">{ {{ row.slug }} }</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="value" label="标签值" min-width="200" show-overflow-tooltip />
        <el-table-column prop="description" label="描述" width="150" show-overflow-tooltip />
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="status" label="状态" width="80" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'tag:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'tag:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>
      <div class="pagination-container">
        <el-pagination
          v-model:current-page="page"
          v-model:page-size="limit"
          :page-sizes="[10, 20, 50, 100]"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
          @size-change="loadData"
          @current-change="loadData"
        />
      </div>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="标签名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入标签名称，如：网站名称" />
        </el-form-item>
        <el-form-item label="标签别名" prop="slug">
          <el-input v-model="form.slug" placeholder="请输入标签别名，如：site_name" />
          <div class="form-tip">在内容中使用 <el-tag type="info" size="small">{ {{ form.slug || 'site_name' }} }</el-tag> 格式引用</div>
        </el-form-item>
        <el-form-item label="标签值" prop="value">
          <el-input 
            v-model="form.value" 
            type="textarea" 
            :rows="3" 
            placeholder="请输入标签对应的值，如：RskyCMS官网" 
          />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="2" placeholder="请输入描述" />
        </el-form-item>
        <el-form-item label="排序" prop="sort">
          <el-input-number v-model="form.sort" :min="0" :max="9999" />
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
/**
 * 标签管理列表页
 *
 * 功能：
 * - 标签列表展示（带分页、加载状态）
 * - 新增/编辑标签弹窗
 * - 单条删除
 *
 * 注：列表的"加载数据/重置/分页/删除"等通用逻辑本应抽到 useListPage 组合式函数中，
 * 但当前为保留历史交互（与既有 el-pagination 直接绑定 page/limit），
 * 暂未替换，后续如需统一可平滑迁移到 useListPage。
 */
import { ref, reactive, onMounted } from 'vue'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

// 表格与分页数据
const tableData = ref<any[]>([])
// 弹窗与表单状态
const dialogVisible = ref(false)
const dialogTitle = ref('新增标签')
const formRef = ref<FormInstance>()
// 表格 loading 状态
const loading = ref(false)

// 分页参数：使用 ref 而非 reactive，便于在 el-pagination 上直接 v-model
const page = ref(1)
const limit = ref(10)
const total = ref(0)

// 表单数据：默认值集中在此，新增/编辑时通过 Object.assign 整体替换
const form = reactive({
  id: null as number | null,
  name: '',
  slug: '',
  value: '',
  description: '',
  sort: 0,
  status: 1
})

// 表单校验规则
const rules: FormRules = {
  name: [{ required: true, message: '请输入标签名称', trigger: 'blur' }],
  slug: [{ required: true, message: '请输入标签别名', trigger: 'blur' }]
}

/**
 * 加载标签列表
 *
 * 通过 query 参数传递分页信息，
 * 后端使用 listQuery 自动处理排序与分页
 */
const loadData = async () => {
  loading.value = true
  try {
    const res = await request.get('/tag/list', {
      params: {
        page: page.value,
        limit: limit.value
      }
    })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

/**
 * 打开新增弹窗
 *
 * 重置表单到初始默认值，确保每次打开都是空白表单
 */
const handleAdd = () => {
  dialogTitle.value = '新增标签'
  Object.assign(form, {
    id: null,
    name: '',
    slug: '',
    value: '',
    description: '',
    sort: 0,
    status: 1
  })
  dialogVisible.value = true
}

/**
 * 打开编辑弹窗
 *
 * 将表格行数据回填到表单对象中
 */
const handleEdit = (row: any) => {
  dialogTitle.value = '编辑标签'
  Object.assign(form, {
    id: row.id,
    name: row.name,
    slug: row.slug,
    value: row.value,
    description: row.description,
    sort: row.sort,
    status: row.status
  })
  dialogVisible.value = true
}

/**
 * 删除单条标签
 *
 * 删除前弹出确认框，避免误操作
 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该标签吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/tag/delete/${row.id}`)
    ElMessage.success('删除成功')
    loadData()
  } catch (error) {
    // 用户取消时 ElMessageBox 会抛出 'cancel' 字符串，属于正常分支不打印日志
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 提交表单（新增或更新）
 *
 * 根据 form.id 是否存在决定走新增接口还是编辑接口
 */
const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        if (form.id) {
          await request.post(`/tag/edit/${form.id}`, form)
        } else {
          await request.post('/tag/add', form)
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

// 页面挂载后自动加载第一页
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

.form-tip {
  margin-top: 8px;
  font-size: 12px;
  color: #909399;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>
