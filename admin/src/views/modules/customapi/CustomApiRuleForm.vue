<template>
  <el-dialog
    :model-value="visible"
    :title="ruleId ? '编辑接口' : '新增接口'"
    width="900px"
    destroy-on-close
    @close="handleClose"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="formRef"
      label-width="130px"
      v-loading="detailLoading"
    >
      <el-divider content-position="left">基本信息</el-divider>

      <el-form-item label="接口名称" prop="name">
        <el-input v-model="form.name" placeholder="请输入接口名称" />
      </el-form-item>

      <el-form-item label="接口标识" prop="rule_key">
        <el-input
          v-model="form.rule_key"
          placeholder="请输入接口标识，如：hot_articles"
          :disabled="!!ruleId"
        />
        <div v-if="ruleId" class="form-tip">编辑时接口标识不可修改</div>
      </el-form-item>

      <el-form-item label="接口描述" prop="description">
        <el-input
          v-model="form.description"
          type="textarea"
          :rows="2"
          placeholder="请输入接口描述"
        />
      </el-form-item>

      <el-divider content-position="left">SQL配置</el-divider>

      <el-form-item label="SQL模板" prop="sql_template">
        <div class="sql-editor-wrapper">
          <el-input
            v-model="form.sql_template"
            type="textarea"
            :rows="8"
            placeholder="请输入SQL查询语句，支持 {{param}} 动态参数&#10;&#10;示例：&#10;SELECT id, title, thumb FROM content WHERE status = {{status|1}} ORDER BY id DESC&#10;SELECT id, title FROM content WHERE catid = {{catid}} AND title LIKE {{keyword}}"
            class="sql-textarea"
          />
          <div class="sql-actions">
            <el-button type="success" size="small" @click="handleTestSql" :loading="testLoading">
              <el-icon><VideoPlay /></el-icon>测试SQL
            </el-button>
          </div>
        </div>
        <div class="form-tip">
          支持动态参数：<code>{{ paramExample }}</code> 必填参数，<code>{{ paramWithDefaultExample }}</code> 可选参数（带默认值）
        </div>
        <el-collapse class="sql-examples-collapse">
          <el-collapse-item title="SQL模板示例" name="examples">
            <div v-pre class="sql-example-item"><code>SELECT content FROM content WHERE id= {{id|1}}</code></div>
            <div v-pre class="sql-example-item"><code>SELECT id, title, click FROM content WHERE status= {{status|1}} ORDER BY click DESC LIMIT 10</code></div>
            <div v-pre class="sql-example-item"><code>SELECT id, title, description FROM content WHERE catid= {{catid|0}} AND status= {{status|1}} ORDER BY inputtime DESC</code></div>
            <div v-pre class="sql-example-note">参数格式：<code>{{参数名|默认值}}</code>，如 <code>{{id|1}}</code> 表示参数名id，默认值1</div>
          </el-collapse-item>
        </el-collapse>
      </el-form-item>

      <el-form-item label="数据库表参考">
        <div class="table-ref-area">
          <el-select
            v-model="selectedTable"
            placeholder="选择表查看字段"
            clearable
            style="width: 200px"
            @change="handleTableSelect"
          >
            <el-option
              v-for="t in tableList"
              :key="t.table"
              :label="t.sensitive ? `${t.table} (敏感)` : t.table"
              :value="t.table"
              :disabled="t.sensitive"
            />
          </el-select>
          <div v-if="tableFields.length > 0" class="field-list">
            <el-tag
              v-for="f in tableFields"
              :key="f.field"
              size="small"
              class="field-tag"
              @click="insertFieldName(f.field)"
            >
              {{ f.field }}
              <span v-if="f.comment" class="field-comment">{{ f.comment }}</span>
            </el-tag>
          </div>
        </div>
      </el-form-item>

      <el-divider content-position="left">高级配置</el-divider>

      <el-form-item label="最大返回行数" prop="max_rows">
        <el-input-number v-model="form.max_rows" :min="1" :max="5000" />
        <div class="form-tip">限制接口返回的最大数据行数，防止查询过多数据</div>
      </el-form-item>

      <el-form-item label="启用缓存" prop="cache_enabled">
        <el-switch v-model="form.cache_enabled" :active-value="1" :inactive-value="0" />
      </el-form-item>

      <el-form-item v-if="form.cache_enabled === 1" label="缓存时间（秒）" prop="cache_ttl">
        <el-input-number v-model="form.cache_ttl" :min="0" :max="86400" />
      </el-form-item>

      <el-form-item label="排序值" prop="sort">
        <el-input-number v-model="form.sort" :min="0" :max="9999" />
      </el-form-item>

      <el-form-item label="状态" prop="status">
        <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
      </el-form-item>
    </el-form>

    <template #footer>
      <el-button @click="handleClose">取消</el-button>
      <el-button type="primary" @click="handleSubmit" :loading="submitLoading">确定</el-button>
    </template>
  </el-dialog>

  <el-dialog v-model="testResultVisible" title="SQL测试结果" width="800px" append-to-body>
    <div v-if="testResult.error" class="test-error">
      <el-alert :title="testResult.error" type="error" show-icon :closable="false" />
    </div>
    <div v-else>
      <div class="test-info">
        <el-tag type="success">查询成功</el-tag>
        <span class="test-count">返回 {{ testResult.data?.length || 0 }} 条数据（测试限制10条）</span>
      </div>
      <el-table :data="testResult.data" style="width: 100%" max-height="400" stripe size="small">
        <el-table-column
          v-for="col in testResult.columns"
          :key="col"
          :prop="col"
          :label="col"
          min-width="120"
          show-overflow-tooltip
        />
      </el-table>
    </div>
  </el-dialog>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import { VideoPlay } from '@element-plus/icons-vue'
import request from '@/utils/request'

const props = defineProps<{
  visible: boolean
  ruleId: number
}>()

const emit = defineEmits<{
  (e: 'update:visible', value: boolean): void
  (e: 'success'): void
}>()

const formRef = ref<FormInstance>()
const submitLoading = ref(false)
const detailLoading = ref(false)
const testLoading = ref(false)
const testResultVisible = ref(false)
const testResult = ref<any>({ data: [], columns: [], error: '' })

const tableList = ref<any[]>([])
const tableFields = ref<any[]>([])
const selectedTable = ref('')

// 用于模板显示的参数示例
const paramExample = '{{param}}'
const paramWithDefaultExample = '{{param|default}}'

const form = reactive({
  name: '',
  rule_key: '',
  sql_template: '',
  cache_enabled: 0,
  cache_ttl: 300,
  max_rows: 1000,
  status: 1,
  sort: 0,
  description: ''
})

const rules: FormRules = {
  name: [{ required: true, message: '请输入接口名称', trigger: 'blur' }],
  rule_key: [{ required: true, message: '请输入接口标识', trigger: 'blur' }],
  sql_template: [{ required: true, message: '请输入SQL模板', trigger: 'blur' }]
}

const resetForm = () => {
  Object.assign(form, {
    name: '',
    rule_key: '',
    sql_template: '',
    cache_enabled: 0,
    cache_ttl: 300,
    max_rows: 1000,
    status: 1,
    sort: 0,
    description: ''
  })
  tableFields.value = []
  selectedTable.value = ''
}

const loadDetail = async (id: number) => {
  detailLoading.value = true
  try {
    const res = await request.get(`/custom-api-rule/detail/${id}`)
    const data = res.data
    if (data) {
      Object.assign(form, {
        name: data.name || '',
        rule_key: data.rule_key || '',
        sql_template: data.sql_template || '',
        cache_enabled: data.cache_enabled ?? 0,
        cache_ttl: data.cache_ttl ?? 300,
        max_rows: data.max_rows ?? 1000,
        status: data.status ?? 1,
        sort: data.sort ?? 0,
        description: data.description || ''
      })
    }
  } catch (error) {
    console.error(error)
  } finally {
    detailLoading.value = false
  }
}

const loadTableList = async () => {
  try {
    const res = await request.get('/custom-api-rule/getTableList')
    tableList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const handleTableSelect = async (tableName: string) => {
  if (!tableName) {
    tableFields.value = []
    return
  }
  try {
    const res = await request.get('/custom-api-rule/getTableFields', {
      params: { table_name: tableName }
    })
    tableFields.value = res.data || []
  } catch (error) {
    console.error(error)
    tableFields.value = []
  }
}

const insertFieldName = (fieldName: string) => {
  const textarea = document.querySelector('.sql-textarea textarea') as HTMLTextAreaElement
  if (textarea) {
    const start = textarea.selectionStart
    const end = textarea.selectionEnd
    const text = form.sql_template
    form.sql_template = text.substring(0, start) + fieldName + text.substring(end)
  } else {
    form.sql_template += fieldName
  }
}

const handleTestSql = async () => {
  if (!form.sql_template) {
    ElMessage.warning('请先输入SQL语句')
    return
  }
  testLoading.value = true
  try {
    const res = await request.get('/custom-api-rule/testSql', {
      params: { sql: form.sql_template }
    })
    const data = res.data
    testResult.value = {
      data: data.data || [],
      columns: data.data && data.data.length > 0 ? Object.keys(data.data[0]) : [],
      error: ''
    }
    testResultVisible.value = true
  } catch (error: any) {
    testResult.value = {
      data: [],
      columns: [],
      error: error?.response?.data?.message || error?.message || 'SQL测试失败'
    }
    testResultVisible.value = true
  } finally {
    testLoading.value = false
  }
}

watch(
  () => props.ruleId,
  (newId) => {
    if (newId && props.visible) {
      loadDetail(newId)
    }
  },
  { immediate: true }
)

watch(
  () => props.visible,
  (val) => {
    if (val && !props.ruleId) {
      resetForm()
    }
    if (val) {
      loadTableList()
    }
  }
)

const handleClose = () => {
  emit('update:visible', false)
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return

    submitLoading.value = true
    try {
      if (props.ruleId) {
        await request.post(`/custom-api-rule/edit/${props.ruleId}`, form)
      } else {
        await request.post('/custom-api-rule/add', form)
      }
      ElMessage.success(props.ruleId ? '编辑成功' : '新增成功')
      handleClose()
      emit('success')
    } catch (error) {
      console.error(error)
    } finally {
      submitLoading.value = false
    }
  })
}
</script>

<style scoped>
.form-tip {
  margin-top: 4px;
  font-size: 12px;
  color: #909399;
  line-height: 1.4;
}

.sql-examples-collapse {
  margin-top: 8px;
  border: 1px solid #ebeef5;
  border-radius: 4px;
}

.sql-examples-collapse :deep(.el-collapse-item__header) {
  height: 36px;
  line-height: 36px;
  font-size: 12px;
  color: #606266;
  background: #f5f7fa;
  padding: 0 12px;
}

.sql-examples-collapse :deep(.el-collapse-item__wrap) {
  padding: 8px 12px;
  background: #fafafa;
}

.sql-examples-collapse :deep(.el-collapse-item__content) {
  padding-bottom: 8px;
}

.sql-example-item {
  margin: 4px 0;
  font-size: 12px;
  line-height: 1.6;
}

.sql-example-note {
  margin-top: 6px;
  color: #909399;
  font-size: 12px;
}

.sql-example-item code,
.sql-example-note code {
  background: #e8eaed;
  padding: 2px 6px;
  border-radius: 3px;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 11px;
}

.sql-editor-wrapper {
  width: 100%;
}

.sql-actions {
  margin-top: 8px;
  display: flex;
  gap: 8px;
}

.sql-textarea :deep(.el-textarea__inner) {
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.5;
}

.table-ref-area {
  width: 100%;
}

.field-list {
  margin-top: 8px;
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.field-tag {
  cursor: pointer;
  transition: all 0.2s;
}

.field-tag:hover {
  color: #409eff;
  border-color: #409eff;
}

.field-comment {
  margin-left: 4px;
  color: #909399;
  font-size: 11px;
}

.test-info {
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.test-count {
  font-size: 13px;
  color: #606266;
}

.test-error {
  margin-bottom: 12px;
}
</style>
