<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span class="card-title">{{ isEdit ? '编辑代码生成器' : '添加代码生成器' }}</span>
        </div>
      </template>
      <el-form :model="form" :rules="rules" ref="formRef" label-width="120px">
        <el-divider content-position="left">基本信息</el-divider>
        <el-form-item label="插件中文名" prop="name_zh">
          <el-input v-model="form.name_zh" placeholder="请输入插件中文名" maxlength="50" style="width: 400px" />
        </el-form-item>
        <el-form-item label="插件英文名" prop="name_en">
          <el-input v-model="form.name_en" placeholder="请输入插件英文名" maxlength="50" :disabled="isEdit" style="width: 400px" @input="onNameEnInput" />
        </el-form-item>
        <el-form-item label="描述" prop="description">
          <el-input v-model="form.description" type="textarea" :rows="3" placeholder="请输入描述" style="width: 400px" />
        </el-form-item>
        <el-form-item label="图标" prop="icon">
          <el-input v-model="form.icon" placeholder="请输入 Element Plus 图标名" style="width: 400px" />
        </el-form-item>
        <el-form-item label="数据表名" prop="table_name">
          <el-input v-model="form.table_name" placeholder="自动根据英文名生成" style="width: 400px" />
        </el-form-item>
        <el-form-item label="表注释" prop="table_comment">
          <el-input v-model="form.table_comment" placeholder="请输入表注释" style="width: 400px" />
        </el-form-item>

        <el-divider content-position="left">字段配置</el-divider>
        <div class="field-actions">
          <el-button type="primary" @click="addField">添加字段</el-button>
        </div>
        <el-table :data="form.fields" border style="width: 100%" row-key="_uid">
          <el-table-column type="expand">
            <template #default="{ row }">
              <div class="expand-form">
                <el-form label-width="120px" inline>
                  <el-form-item label="字段名">
                    <el-input v-model="row.field_name" placeholder="field_name" style="width: 200px" />
                  </el-form-item>
                  <el-form-item label="字段类型">
                    <el-select v-model="row.field_type" placeholder="请选择" style="width: 160px" @change="onFieldTypeChange(row)">
                      <el-option v-for="t in fieldTypeOptions" :key="t" :label="t" :value="t" />
                    </el-select>
                  </el-form-item>
                  <el-form-item label="字段长度">
                    <el-input v-model="row.field_length" placeholder="长度" style="width: 120px" />
                  </el-form-item>
                  <el-form-item label="默认值">
                    <el-input v-model="row.field_default" placeholder="默认值" style="width: 160px" />
                  </el-form-item>
                  <el-form-item label="允许为空">
                    <el-switch v-model="row.is_null" />
                  </el-form-item>
                  <el-form-item label="字段注释">
                    <el-input v-model="row.field_comment" placeholder="字段注释" style="width: 200px" />
                  </el-form-item>
                  <el-form-item label="主键">
                    <el-switch v-model="row.is_primary" />
                  </el-form-item>
                  <el-form-item label="自增">
                    <el-switch v-model="row.is_auto_increment" :disabled="!row.is_primary" />
                  </el-form-item>
                  <el-form-item label="是否搜索">
                    <el-switch v-model="row.is_searchable" />
                  </el-form-item>
                  <el-form-item label="表单类型">
                    <el-select v-model="row.form_type" placeholder="请选择" style="width: 160px" @change="onFormTypeChange(row)">
                      <el-option v-for="t in formTypeOptions" :key="t.value" :label="t.label" :value="t.value" />
                    </el-select>
                  </el-form-item>
                  <el-form-item label="是否必填">
                    <el-switch v-model="row.is_required" />
                  </el-form-item>
                  <el-form-item label="列表显示">
                    <el-switch v-model="row.is_list_column" />
                  </el-form-item>
                  <el-form-item label="列表宽度">
                    <el-input v-model="row.list_width" placeholder="如 120" style="width: 120px" />
                  </el-form-item>
                  <el-form-item label="排序">
                    <el-input-number v-model="row.sort" :min="0" style="width: 140px" />
                  </el-form-item>
                </el-form>
                <div v-if="showFormOptions(row.form_type)" class="form-options-area">
                  <div class="form-options-title">选项配置（键值对）</div>
                  <el-table :data="row.form_options" border size="small" style="width: 400px">
                    <el-table-column label="键(label)" prop="label" width="180">
                      <template #default="{ row: optRow }">
                        <el-input v-model="optRow.label" placeholder="显示值" size="small" />
                      </template>
                    </el-table-column>
                    <el-table-column label="值(value)" prop="value" width="180">
                      <template #default="{ row: optRow }">
                        <el-input v-model="optRow.value" placeholder="存储值" size="small" />
                      </template>
                    </el-table-column>
                    <el-table-column label="操作" width="60" align="center">
                      <template #default="{ $index }">
                        <el-button type="danger" link size="small" @click="removeFormOption(row, $index)">删除</el-button>
                      </template>
                    </el-table-column>
                  </el-table>
                  <el-button size="small" @click="addFormOption(row)" style="margin-top: 8px">添加选项</el-button>
                </div>
              </div>
            </template>
          </el-table-column>
          <el-table-column label="字段名" prop="field_name" min-width="140">
            <template #default="{ row }">
              <el-input v-model="row.field_name" placeholder="field_name" size="small" />
            </template>
          </el-table-column>
          <el-table-column label="字段类型" prop="field_type" width="120">
            <template #default="{ row }">
              <el-select v-model="row.field_type" size="small" style="width: 100%" @change="onFieldTypeChange(row)">
                <el-option v-for="t in fieldTypeOptions" :key="t" :label="t" :value="t" />
              </el-select>
            </template>
          </el-table-column>
          <el-table-column label="表单类型" width="120">
            <template #default="{ row }">
              <el-select v-model="row.form_type" size="small" style="width: 100%" @change="onFormTypeChange(row)">
                <el-option v-for="t in formTypeOptions" :key="t.value" :label="t.label" :value="t.value" />
              </el-select>
            </template>
          </el-table-column>
          <el-table-column label="字段注释" prop="field_comment" min-width="140">
            <template #default="{ row }">
              <el-input v-model="row.field_comment" placeholder="字段注释" size="small" />
            </template>
          </el-table-column>
          <el-table-column label="搜索" width="70" align="center">
            <template #default="{ row }">
              <el-switch v-model="row.is_searchable" size="small" />
            </template>
          </el-table-column>
          <el-table-column label="列表显示" width="80" align="center">
            <template #default="{ row }">
              <el-switch v-model="row.is_list_column" size="small" />
            </template>
          </el-table-column>
          <el-table-column label="操作" width="180" align="center">
            <template #default="{ $index }">
              <el-button link type="primary" size="small" :disabled="$index === 0" @click="moveField($index, -1)">上移</el-button>
              <el-button link type="primary" size="small" :disabled="$index === form.fields.length - 1" @click="moveField($index, 1)">下移</el-button>
              <el-button link type="danger" size="small" @click="removeField($index)">删除</el-button>
            </template>
          </el-table-column>
        </el-table>

        <div class="form-actions">
          <el-button type="primary" @click="handleSubmit">保存</el-button>
          <el-button @click="handleBack">返回</el-button>
        </div>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import type { FormInstance, FormRules } from 'element-plus'
import request from '@/utils/request'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()
const router = useRouter()
const formRef = ref<FormInstance>()

const isEdit = computed(() => !!route.query.id)
const editId = computed(() => route.query.id ? Number(route.query.id) : null)

const TABLE_PREFIX = 'rsky_'

const fieldTypeOptions = [
  'varchar', 'int', 'bigint', 'tinyint', 'smallint', 'decimal',
  'text', 'longtext', 'datetime', 'date', 'timestamp', 'enum'
]

const formTypeOptions = [
  { label: '文本框', value: 'text' },
  { label: '文本域', value: 'textarea' },
  { label: '数字', value: 'number' },
  { label: '日期', value: 'date' },
  { label: '日期时间', value: 'datetime' },
  { label: '下拉选择', value: 'select' },
  { label: '单选', value: 'radio' },
  { label: '多选', value: 'checkbox' },
  { label: '图片', value: 'image' },
  { label: '文件', value: 'file' },
  { label: '其他', value: 'other' }
]

const fieldTypeDefaultLength: Record<string, string> = {
  varchar: '255',
  int: '11',
  tinyint: '1',
  smallint: '6',
  bigint: '20',
  decimal: '10,2'
}

let uidCounter = 0

const createField = (): any => ({
  _uid: ++uidCounter,
  field_name: '',
  field_type: 'varchar',
  field_length: '255',
  field_default: '',
  is_null: true,
  field_comment: '',
  is_primary: false,
  is_auto_increment: false,
  is_searchable: false,
  form_type: 'text',
  form_options: [] as { label: string; value: string }[],
  is_required: false,
  is_list_column: true,
  list_width: '',
  sort: 0
})

const form = reactive({
  name_zh: '',
  name_en: '',
  description: '',
  icon: '',
  table_name: '',
  table_comment: '',
  fields: [] as any[]
})

const rules: FormRules = {
  name_zh: [{ required: true, message: '请输入插件中文名', trigger: 'blur' }],
  name_en: [
    { required: true, message: '请输入插件英文名', trigger: 'blur' },
    { pattern: /^[a-zA-Z0-9_]+$/, message: '只能输入英文、数字和下划线', trigger: 'blur' }
  ]
}

const onNameEnInput = (val: string) => {
  form.name_en = val.replace(/[^a-zA-Z0-9_]/g, '')
  if (!isEdit.value) {
    form.table_name = TABLE_PREFIX + form.name_en
  }
}

const onFieldTypeChange = (row: any) => {
  const defaultLen = fieldTypeDefaultLength[row.field_type]
  if (defaultLen) {
    row.field_length = defaultLen
  } else {
    row.field_length = ''
  }
}

const onFormTypeChange = (row: any) => {
  if (!showFormOptions(row.form_type)) {
    row.form_options = []
  }
}

const showFormOptions = (formType: string) => {
  return ['select', 'radio', 'checkbox'].includes(formType)
}

const addField = () => {
  form.fields.push(createField())
}

const removeField = (index: number) => {
  form.fields.splice(index, 1)
}

const moveField = (index: number, direction: number) => {
  const targetIndex = index + direction
  if (targetIndex < 0 || targetIndex >= form.fields.length) return
  const temp = form.fields[index]
  form.fields[index] = form.fields[targetIndex]
  form.fields[targetIndex] = temp
}

const addFormOption = (row: any) => {
  row.form_options.push({ label: '', value: '' })
}

const removeFormOption = (row: any, index: number) => {
  row.form_options.splice(index, 1)
}

const loadData = async () => {
  if (!editId.value) return
  try {
    const res = await request.get(`/codegen/detail/${editId.value}`)
    const data = res.data
    form.name_zh = data.name_zh || ''
    form.name_en = data.name_en || ''
    form.description = data.description || ''
    form.icon = data.icon || ''
    form.table_name = data.table_name || ''
    form.table_comment = data.table_comment || ''
    if (Array.isArray(data.fields)) {
      form.fields = data.fields.map((f: any) => ({
        _uid: ++uidCounter,
        field_name: f.field_name || '',
        field_type: f.field_type || 'varchar',
        field_length: f.field_length || '',
        field_default: f.field_default || '',
        is_null: !!f.is_null,
        field_comment: f.field_comment || '',
        is_primary: !!f.is_primary,
        is_auto_increment: !!f.is_auto_increment,
        is_searchable: !!f.is_searchable,
        form_type: f.form_type || 'text',
        form_options: Array.isArray(f.form_options) ? f.form_options : [],
        is_required: !!f.is_required,
        is_list_column: f.is_list_column !== false,
        list_width: f.list_width || '',
        sort: f.sort || 0
      }))
    }
  } catch (error) {
    console.error(error)
  }
}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return
    if (form.fields.length === 0) {
      ElMessage.warning('请至少添加一个字段')
      return
    }
    const hasEmptyName = form.fields.some(f => !f.field_name)
    if (hasEmptyName) {
      ElMessage.warning('字段名不能为空')
      return
    }
    try {
      const submitData = {
        name_zh: form.name_zh,
        name_en: form.name_en,
        description: form.description,
        icon: form.icon,
        table_name: form.table_name,
        table_comment: form.table_comment,
        fields: form.fields.map(f => {
          const { _uid, ...rest } = f
          return rest
        })
      }
      if (isEdit.value && editId.value) {
        await request.post(`/codegen/edit/${editId.value}`, submitData)
      } else {
        await request.post('/codegen/add', submitData)
      }
      ElMessage.success('保存成功')
      router.push('/module/codegen/list')
    } catch (error) {
      console.error(error)
    }
  })
}

const handleBack = () => {
  router.push('/module/codegen/list')
}

onMounted(() => {
  if (isEdit.value) {
    loadData()
  }
})
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.field-actions {
  margin-bottom: 12px;
}

.expand-form {
  padding: 16px 20px;
  background: #fafafa;
}

.expand-form :deep(.el-form-item) {
  margin-bottom: 12px;
  margin-right: 24px;
}

.form-options-area {
  padding: 12px 0 0 120px;
}

.form-options-title {
  font-weight: 500;
  color: #303133;
  margin-bottom: 8px;
}

.form-actions {
  padding: 20px 0 0 120px;
  display: flex;
  gap: 12px;
}
</style>
