<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">广告管理</span>
            <span class="card-desc">管理广告内容，支持图片、文字、代码广告</span>
          </div>
          <div class="card-actions">
            <el-button type="default" @click="handlePositionManage" v-permission="'advert-position:list'">
              <el-icon><Setting /></el-icon>广告位管理
            </el-button>
            <el-button type="primary" @click="handleAdd" v-permission="'advert:add'">
              <el-icon><Plus /></el-icon>新增广告
            </el-button>
          </div>
        </div>
      </template>

      <!-- 搜索区域 -->
      <div class="search-area">
        <el-select v-model="searchPositionId" placeholder="广告位" clearable>
          <el-option
            v-for="item in positionList"
            :key="item.id"
            :label="item.name"
            :value="String(item.id)"
          />
        </el-select>

        <el-select v-model="searchType" placeholder="广告类型" clearable>
          <el-option label="图片" value="image" />
          <el-option label="文字" value="text" />
          <el-option label="代码" value="code" />
        </el-select>

        <el-input v-model="searchKeyword" placeholder="关键词" clearable style="width: 200px;" />

        <el-select v-model="searchStatus" placeholder="状态" clearable>
          <el-option label="启用" value="1" />
          <el-option label="禁用" value="0" />
        </el-select>

        <el-button type="primary" @click="handleSearch">搜索</el-button>
        <el-button @click="handleReset">重置</el-button>
      </div>

      <el-table :data="tableData" style="width: 100%" stripe v-loading="loading">
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="广告标题" min-width="150" show-overflow-tooltip />
        <el-table-column label="广告位" width="120" align="center">
          <template #default="{ row }">
            {{ row.position?.name || '-' }}
          </template>
        </el-table-column>
        <el-table-column prop="type" label="类型" width="100" align="center">
          <template #default="{ row }">
            <el-tag v-if="row.type === 'image'" type="success" effect="plain">图片</el-tag>
            <el-tag v-else-if="row.type === 'text'" type="warning" effect="plain">文字</el-tag>
            <el-tag v-else-if="row.type === 'code'" type="info" effect="plain">代码</el-tag>
            <el-tag v-else type="info" effect="plain">{{ row.type }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="content" label="内容预览" min-width="150">
          <template #default="{ row }">
            <span v-if="row.type === 'image'">
              <el-image
                v-if="row.content"
                :src="row.content"
                style="width: 60px; height: 30px;"
                fit="cover"
                :preview-src-list="[row.content]"
              />
              <span v-else>-</span>
            </span>
            <span v-else-if="row.type === 'text'" class="text-preview">{{ row.content || '-' }}</span>
            <span v-else class="code-preview">代码内容</span>
          </template>
        </el-table-column>
        <el-table-column prop="link" label="跳转链接" min-width="150" show-overflow-tooltip />
        <el-table-column prop="clicks" label="点击" width="80" align="center" />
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
            <el-button type="primary" size="small" link @click="handleEdit(row)" v-permission="'advert:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'advert:delete'">删除</el-button>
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

    <el-dialog v-model="dialogVisible" :title="dialogTitle" width="700px" destroy-on-close>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
        <el-form-item label="广告位" prop="position_id">
          <el-select v-model="form.position_id" placeholder="请选择广告位">
            <el-option
              v-for="item in positionList"
              :key="item.id"
              :label="item.name"
              :value="item.id"
            />
          </el-select>
        </el-form-item>
        <el-form-item label="广告标题" prop="title">
          <el-input v-model="form.title" placeholder="请输入广告标题" />
        </el-form-item>
        <el-form-item label="广告类型" prop="type">
          <el-radio-group v-model="form.type" @change="handleTypeChange">
            <el-radio value="image">图片</el-radio>
            <el-radio value="text">文字</el-radio>
            <el-radio value="code">代码</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item v-if="form.type === 'image'" label="图片URL" prop="content">
          <el-input v-model="form.content" placeholder="请输入图片URL或上传图片">
            <template #append>
              <el-button @click="handleImageUpload">上传</el-button>
            </template>
          </el-input>
          <div v-if="form.content" class="image-preview">
            <el-image
              :src="form.content"
              style="width: 100px; height: 60px;"
              fit="cover"
              :preview-src-list="[form.content]"
            />
          </div>
        </el-form-item>
        <el-form-item v-else-if="form.type === 'text'" label="文字内容" prop="content">
          <el-input v-model="form.content" type="textarea" :rows="3" placeholder="请输入文字内容" />
        </el-form-item>
        <el-form-item v-else label="代码内容" prop="content">
          <el-input v-model="form.content" type="textarea" :rows="6" placeholder="请输入HTML或JS代码" />
        </el-form-item>
        <el-form-item label="跳转链接" prop="link">
          <el-input v-model="form.link" placeholder="请输入跳转链接，如 https://example.com" />
        </el-form-item>
        <el-form-item label="打开方式" prop="target">
          <el-radio-group v-model="form.target">
            <el-radio value="_blank">新窗口</el-radio>
            <el-radio value="_self">当前窗口</el-radio>
          </el-radio-group>
        </el-form-item>
        <el-form-item label="投放时间">
          <el-date-picker
            v-model="timeRange"
            type="datetimerange"
            range-separator="至"
            start-placeholder="开始时间"
            end-placeholder="结束时间"
            format="YYYY-MM-DD HH:mm"
            value-format="YYYY-MM-DD HH:mm:ss"
          />
        </el-form-item>
        <el-form-item label="描述">
          <el-input v-model="form.description" type="textarea" :rows="2" placeholder="请输入广告描述" />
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
 * 广告管理列表页
 *
 * 功能：
 * - 广告列表展示（带分页、加载状态）
 * - 多条件筛选：广告位、类型、状态、关键词
 * - 新增/编辑广告弹窗（支持图片/文字/代码三种类型，投放时间范围）
 * - 单条删除
 * - 跳转到广告位管理页
 */
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { ElMessage, ElMessageBox, type FormInstance, type FormRules } from 'element-plus'
import { Plus, Setting } from '@element-plus/icons-vue'
import request from '@/utils/request'

// 路由实例，用于跳转到广告位管理页
const router = useRouter()

// 表格数据
const tableData = ref<any[]>([])
// 表格 loading 状态
const loading = ref(false)
// 广告位下拉数据
const positionList = ref<any[]>([])
// 弹窗与表单状态
const dialogVisible = ref(false)
const dialogTitle = ref('新增广告')
const formRef = ref<FormInstance>()
// 时间范围选择器（v-model 双向绑定）
const timeRange = ref<string[]>([])

// 搜索表单 - 使用 ref 而非 reactive，避免类型问题
const searchPositionId = ref('')
const searchKeyword = ref('')
const searchType = ref('')
const searchStatus = ref('')

// 分页参数
const page = ref(1)
const limit = ref(10)
const total = ref(0)

// 表单数据：默认值集中在此，新增/编辑时通过 Object.assign 整体替换
const form = reactive({
  id: null as number | null,
  position_id: null as number | null,
  title: '',
  type: 'image',
  content: '',
  link: '',
  target: '_blank',
  sort: 0,
  status: 1,
  description: '',
  start_time: 0,
  end_time: 0
})

// 表单校验规则
const rules: FormRules = {
  position_id: [{ required: true, message: '请选择广告位', trigger: 'change' }],
  title: [{ required: true, message: '请输入广告标题', trigger: 'blur' }],
  type: [{ required: true, message: '请选择广告类型', trigger: 'change' }]
}

/**
 * 加载广告位下拉
 *
 * 端点对应后端 AdvertPositionController::all()，
 * 仅在页面挂载时调用一次，结果缓存在前端
 */
const loadPositionList = async () => {
  try {
    const res = await request.get('/advertposition/all')
    positionList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

/**
 * 加载广告列表
 *
 * 根据搜索条件构建 query，支持广告位、关键词、类型、状态组合筛选
 * 通过 query 参数传递分页与筛选条件。
 */
const loadData = async () => {
  loading.value = true
  try {
    const params: any = {
      page: page.value,
      limit: limit.value
    }
    if (searchPositionId.value) {
      params.position_id = searchPositionId.value
    }
    if (searchKeyword.value) {
      params.keyword = searchKeyword.value
    }
    if (searchStatus.value) {
      params.status = searchStatus.value
    }
    if (searchType.value) {
      params.type = searchType.value
    }

    const res = await request.get('/advert/list', { params })
    tableData.value = res.data.list || []
    total.value = res.data.total || 0
  } catch (error) {
    console.error(error)
  } finally {
    loading.value = false
  }
}

/**
 * 触发搜索
 *
 * 重置分页到第 1 页，避免停留在已经过期的页码
 */
const handleSearch = () => {
  page.value = 1
  loadData()
}

/**
 * 重置搜索条件
 *
 * 清空所有搜索字段并重新加载第一页
 */
const handleReset = () => {
  searchPositionId.value = ''
  searchKeyword.value = ''
  searchType.value = ''
  searchStatus.value = ''
  page.value = 1
  loadData()
}

/**
 * 跳转到广告位管理页
 */
const handlePositionManage = () => {
  router.push('/module/advert/position/list')
}

/**
 * 切换广告类型时清空内容字段
 *
 * 避免图片 URL 误显示在文字广告中，或 HTML 代码误显示在图片广告中
 */
const handleTypeChange = () => {
  form.content = ''
}

/**
 * 图片上传按钮（占位）
 *
 * 当前版本仅提示信息，图片 URL 仍需手动输入，
 * 后续可接入真实的上传服务
 */
const handleImageUpload = () => {
  ElMessage.info('图片上传功能开发中，请手动输入图片URL')
}

/**
 * 打开新增弹窗
 *
 * 重置表单到初始默认值，确保每次打开都是空白表单
 */
const handleAdd = () => {
  dialogTitle.value = '新增广告'
  timeRange.value = []
  Object.assign(form, {
    id: null,
    position_id: null,
    title: '',
    type: 'image',
    content: '',
    link: '',
    target: '_blank',
    sort: 0,
    status: 1,
    description: '',
    start_time: 0,
    end_time: 0
  })
  dialogVisible.value = true
}

/**
 * 打开编辑弹窗
 *
 * 将表格行数据回填到表单对象中，
 * 同时处理时间范围（数据库 0 或 '0000-00-00 00:00:00' 视为不限制）
 */
const handleEdit = (row: any) => {
  dialogTitle.value = '编辑广告'
  timeRange.value = []
  if (row.start_time && row.start_time !== '0000-00-00 00:00:00') {
    timeRange.value[0] = row.start_time
  }
  if (row.end_time && row.end_time !== '0000-00-00 00:00:00') {
    timeRange.value[1] = row.end_time
  }
  Object.assign(form, {
    id: row.id,
    position_id: row.position_id,
    title: row.title,
    type: row.type,
    content: row.content,
    link: row.link,
    target: row.target || '_blank',
    sort: row.sort,
    status: row.status,
    description: row.description || ''
  })
  dialogVisible.value = true
}

/**
 * 删除单条广告
 *
 * 删除前弹出确认框，避免误操作
 */
const handleDelete = async (row: any) => {
  try {
    await ElMessageBox.confirm('确定要删除该广告吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/advert/delete/${row.id}`)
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
 * 根据 form.id 是否存在决定走新增接口还是编辑接口；
 * 时间范围选择器中的值会被转换为 Unix 时间戳（秒）传给后端。
 */
const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      try {
        const submitData: any = { ...form }

        if (timeRange.value && timeRange.value.length === 2) {
          submitData.start_time = new Date(timeRange.value[0]).getTime() / 1000
          submitData.end_time = new Date(timeRange.value[1]).getTime() / 1000
        } else {
          submitData.start_time = 0
          submitData.end_time = 0
        }

        // description 字段需要保留并发送给后端
        if (!submitData.description) {
          submitData.description = ''
        }

        if (form.id) {
          await request.post(`/advert/edit/${form.id}`, submitData)
        } else {
          await request.post('/advert/add', submitData)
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

// 页面挂载后先加载广告位，加载完成后再加载列表（避免下拉数据晚于列表渲染）
onMounted(() => {
  loadPositionList().then(() => {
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

.image-preview {
  margin-top: 10px;
}

.text-preview {
  display: inline-block;
  max-width: 200px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.code-preview {
  color: #909399;
  font-style: italic;
}

.pagination-container {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}
</style>
