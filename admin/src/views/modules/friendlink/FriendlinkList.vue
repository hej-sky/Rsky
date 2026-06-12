<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">链接管理</span>
            <span class="card-desc">管理友情链接</span>
          </div>
          <div class="card-actions">
            <el-button type="default" @click="handleCategoryManage">
              <el-icon><Setting /></el-icon>分类管理
            </el-button>
            <el-button type="primary" @click="handleAdd" v-permission="'friendlink:add'">
              <el-icon><Plus /></el-icon>新增链接
            </el-button>
          </div>
        </div>
      </template>

      <div class="search-area">
        <el-select v-model="queryForm.searchCategoryId" placeholder="分类" clearable>
          <el-option
            v-for="item in categoryList"
            :key="item.id"
            :label="item.name"
            :value="String(item.id)"
          />
        </el-select>
        <el-input v-model="queryForm.keyword" placeholder="关键词" clearable style="width: 200px;" />
        <el-select v-model="queryForm.searchStatus" placeholder="状态" clearable>
          <el-option label="启用" value="1" />
          <el-option label="禁用" value="0" />
        </el-select>
        <el-button type="primary" @click="onSearch">搜索</el-button>
        <el-button @click="resetFilter">重置</el-button>
      </div>

      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="name" label="链接名称" width="150" />
        <el-table-column prop="url" label="链接地址" min-width="250" show-overflow-tooltip />
        <el-table-column label="分类" width="120" align="center">
          <template #default="{ row }">
            {{ row.category?.name || '-' }}
          </template>
        </el-table-column>
        <el-table-column prop="target" label="打开方式" width="100" align="center">
          <template #default="{ row }">
            {{ row.target === '_blank' ? '新窗口' : '当前窗口' }}
          </template>
        </el-table-column>
        <el-table-column prop="sort" label="排序" width="80" align="center" />
        <el-table-column prop="status" label="状态" width="100" align="center">
          <template #default="{ row }">
            <el-tag :type="row.status === 1 ? 'success' : 'info'" effect="dark" round>
              {{ row.status === 1 ? '启用' : '禁用' }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" width="160" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'friendlink:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'friendlink:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination-container">
        <el-pagination
          v-model:current-page="queryForm.page"
          v-model:page-size="queryForm.limit"
          :page-sizes="[10, 20, 50, 100]"
          :total="total"
          layout="total, sizes, prev, pager, next, jumper"
        />
      </div>
    </el-card>

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="600px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="分类" prop="category_id">
          <el-select v-model="form.category_id" placeholder="请选择分类">
            <el-option v-for="item in categoryList" :key="item.id" :label="item.name" :value="item.id" />
          </el-select>
        </el-form-item>
        <el-form-item label="链接名称" prop="name">
          <el-input v-model="form.name" placeholder="请输入链接名称" />
        </el-form-item>
        <el-form-item label="链接地址" prop="url">
          <el-input v-model="form.url" placeholder="请输入链接地址，如 https://example.com" />
        </el-form-item>
        <el-form-item label="链接LOGO" prop="logo">
          <el-input v-model="form.logo" placeholder="请输入LOGO图片地址" />
        </el-form-item>
        <el-form-item label="打开方式" prop="target">
          <el-radio-group v-model="form.target">
            <el-radio value="_blank">新窗口</el-radio>
            <el-radio value="_self">当前窗口</el-radio>
          </el-radio-group>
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
 * 友情链接管理列表页
 *
 * 已使用 useListPage 组合式函数抽取：
 * - 列表加载、loading 状态、分页（loadData / queryForm.page / queryForm.limit）
 * - 重置筛选（resetFilter）
 *
 * 暂未抽取：
 * - 删除：当前控制器 delete 接口路径为 /friendlink/delete/{id}（id 放路径），
 *   与 useListPage 默认的 /delete + body 形式不兼容，保留独立实现
 * - 表单弹窗：useFormPage 适合简单表单，复杂字段（分类下拉联动等）暂保留
 */
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Setting } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { useListPage } from '@/composables/useListPage'

// 路由实例，用于跳转到分类管理页
const router = useRouter()

// 分类下拉数据
const categoryList = ref<any[]>([])
// 弹窗与表单状态
const dialogVisible = ref(false)
const dialogTitle = ref('新增链接')
const formRef = ref<FormInstance>()

/**
 * 列表页通用逻辑
 *
 * 显式声明的 searchCategoryId / searchStatus 会通过 useListPage 的
 * queryForm 自动作为额外参数随请求发送
 */
const {
  tableData,
  total,
  loading,
  queryForm,
  loadData,
  resetFilter
} = useListPage({
  apiUrl: '/friendlink/list'
})

// 顶部额外筛选条件（会被 useListPage 拼装进请求参数）
queryForm.searchCategoryId = ''
queryForm.searchStatus = ''

// 表单数据：默认值集中在此，新增/编辑时通过 Object.assign 整体替换
const form = reactive({
  id: null as number | null,
  category_id: null as number | null,
  name: '',
  url: '',
  logo: '',
  target: '_blank',
  sort: 0,
  status: 1
})

// 表单校验规则
const rules: FormRules = {
  category_id: [{ required: true, message: '请选择分类', trigger: 'change' }],
  name: [{ required: true, message: '请输入链接名称', trigger: 'blur' }],
  url: [{ required: true, message: '请输入链接地址', trigger: 'blur' }]
}

/**
 * 加载分类下拉
 *
 * 端点对应后端 FriendlinkCategoryController::all()，
 * 仅在页面挂载时调用一次
 */
const loadCategoryList = async () => {
  try {
    const res = await request.get('/friendlinkcategory/all')
    categoryList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

/**
 * 跳转到分类管理页
 */
const handleCategoryManage = () => {
  router.push('/module/friendlink/category/list')
}

/**
 * 搜索按钮
 *
 * 重置到第 1 页再加载，避免停留在已过期的页码
 */
const onSearch = () => {
  queryForm.page = 1
  loadData()
}

/**
 * 打开新增弹窗
 *
 * 重置表单到初始默认值，确保每次打开都是空白表单
 */
const handleAdd = () => {
  dialogTitle.value = '新增链接'
  Object.assign(form, {
    id: null,
    category_id: null,
    name: '',
    url: '',
    logo: '',
    target: '_blank',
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
  dialogTitle.value = '编辑链接'
  Object.assign(form, {
    id: row.id,
    category_id: row.category_id,
    name: row.name,
    url: row.url,
    logo: row.logo,
    target: row.target || '_blank',
    sort: row.sort,
    status: row.status
  })
  dialogVisible.value = true
}

/**
 * 删除单条友情链接
 *
 * 路径参数式删除（与 useListPage 默认 body 式不兼容），
 * 保留独立实现
 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该链接吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/friendlink/delete/${row.id}`)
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
          await request.post(`/friendlink/edit/${form.id}`, form)
        } else {
          await request.post('/friendlink/add', form)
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

// 页面挂载后先加载分类，加载完成后再加载列表
onMounted(() => {
  loadCategoryList().then(() => {
    loadData()
  })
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

.search-area {
  display: flex;
  flex-wrap: nowrap;
  gap: 12px;
  margin-bottom: 20px;
  align-items: center;
}

.search-area .el-select {
  width: 140px;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>
