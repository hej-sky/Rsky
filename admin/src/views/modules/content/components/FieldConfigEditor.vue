<template>
  <div class="field-config-editor">
    <!-- 顶部操作栏 -->
    <div class="editor-toolbar">
      <el-button type="primary" size="small" @click="loadTableFields" :loading="fieldsLoading">
        获取表字段
      </el-button>
      <el-button size="small" @click="addCustomField">
        添加自定义字段
      </el-button>
      <el-button size="small" @click="showJsonPreview = true">
        预览JSON
      </el-button>
    </div>

    <!-- 字段列表 -->
    <div class="field-list" v-if="fieldList.length > 0">
      <div
        v-for="(field, index) in fieldList"
        :key="index"
        class="field-item"
      >
        <!-- 字段勾选行 -->
        <div class="field-row">
          <el-checkbox v-model="field.checked" @change="handleFieldChange">
            <span class="field-name">{{ field.name }}</span>
          </el-checkbox>
          <el-button
            type="danger"
            size="small"
            link
            @click="removeField(index)"
            title="删除字段"
          >
            <el-icon><Delete /></el-icon>
          </el-button>
        </div>

        <!-- 勾选后展开的配置项 -->
        <div v-if="field.checked" class="field-config">
          <el-row :gutter="12">
            <el-col :span="6">
              <div class="config-label">别名</div>
              <el-input
                v-model="field.alias"
                placeholder="字段别名"
                size="small"
                @input="handleFieldChange"
              />
            </el-col>
            <el-col :span="6">
              <div class="config-label">类型</div>
              <el-select
                v-model="field.type"
                placeholder="字段类型"
                size="small"
                style="width: 100%"
                @change="handleFieldChange"
              >
                <el-option label="string（字符串）" value="string" />
                <el-option label="number（数字）" value="number" />
                <el-option label="boolean（布尔）" value="boolean" />
                <el-option label="date（日期）" value="date" />
              </el-select>
            </el-col>
            <el-col :span="6">
              <div class="config-label">格式化</div>
              <el-input
                v-model="field.format"
                placeholder="如：YYYY-MM-DD"
                size="small"
                @input="handleFieldChange"
              />
            </el-col>
            <el-col :span="6">
              <div class="config-label">默认值</div>
              <el-input
                v-model="field.default_value"
                placeholder="默认值"
                size="small"
                @input="handleFieldChange"
              />
            </el-col>
          </el-row>
        </div>
      </div>
    </div>

    <!-- 空状态提示 -->
    <div v-else class="empty-tip">
      暂无字段，请点击「获取表字段」或「添加自定义字段」
    </div>

    <!-- JSON 预览弹窗 -->
    <el-dialog v-model="showJsonPreview" title="JSON 预览" width="600px" append-to-body>
      <pre class="json-preview">{{ formatJson(previewData) }}</pre>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, computed } from 'vue'
import { ElMessage } from 'element-plus'
import { Delete } from '@element-plus/icons-vue'
import request from '@/utils/request'

/** 字段配置项接口 */
interface FieldItem {
  /** 字段名称 */
  name: string
  /** 是否勾选 */
  checked: boolean
  /** 字段别名 */
  alias: string
  /** 字段类型：string/number/boolean/date */
  type: string
  /** 格式化表达式 */
  format: string
  /** 默认值 */
  default_value: string
  /** 是否为自定义字段 */
  custom: boolean
}

/** 组件属性定义 */
const props = defineProps<{
  /** 字段配置值，支持 JSON 字符串或对象 */
  modelValue: string | object
  /** 数据表名称，用于获取表字段 */
  tableName: string
}>()

/** 组件事件定义 */
const emit = defineEmits<{
  /** 更新 modelValue */
  (e: 'update:modelValue', value: string): void
}>()

/** 字段列表 */
const fieldList = ref<FieldItem[]>([])
/** 字段加载状态 */
const fieldsLoading = ref(false)
/** JSON 预览弹窗是否可见 */
const showJsonPreview = ref(false)

/** 计算预览数据：仅输出勾选字段的配置 */
const previewData = computed(() => {
  const result: Record<string, any> = {}
  fieldList.value
    .filter(f => f.checked)
    .forEach(f => {
      const config: Record<string, any> = { type: f.type || 'string' }
      if (f.alias) config.alias = f.alias
      if (f.format) config.format = f.format
      if (f.default_value) config.default_value = f.default_value
      result[f.name] = config
    })
  return result
})

/** 格式化 JSON 输出 */
const formatJson = (data: any) => {
  return JSON.stringify(data, null, 2)
}

/** 解析外部传入的 modelValue，初始化字段列表 */
const parseModelValue = (val: string | object) => {
  let configObj: Record<string, any> = {}

  if (typeof val === 'string') {
    if (val.trim()) {
      try {
        configObj = JSON.parse(val)
      } catch {
        configObj = {}
      }
    }
  } else if (val && typeof val === 'object') {
    configObj = val as Record<string, any>
  }

  // 如果已有字段列表，则合并配置；否则从配置对象生成字段列表
  if (fieldList.value.length > 0) {
    // 将外部配置应用到已有字段
    fieldList.value.forEach(field => {
      if (configObj[field.name]) {
        const cfg = configObj[field.name]
        field.checked = true
        field.alias = cfg.alias || ''
        field.type = cfg.type || 'string'
        field.format = cfg.format || ''
        field.default_value = cfg.default_value || ''
      } else {
        field.checked = false
      }
    })
  } else if (Object.keys(configObj).length > 0) {
    // 从配置对象生成字段列表
    fieldList.value = Object.entries(configObj).map(([name, cfg]: [string, any]) => ({
      name,
      checked: true,
      alias: cfg.alias || '',
      type: cfg.type || 'string',
      format: cfg.format || '',
      default_value: cfg.default_value || '',
      custom: false
    }))
  }
}

/** 监听 modelValue 变化，初始化字段配置 */
watch(
  () => props.modelValue,
  (newVal) => {
    if (newVal) {
      parseModelValue(newVal)
    }
  },
  { immediate: true }
)

/** 字段变更时向外 emit 更新 */
const handleFieldChange = () => {
  emit('update:modelValue', JSON.stringify(previewData.value))
}

/** 获取数据表字段列表 */
const loadTableFields = async () => {
  if (!props.tableName) {
    ElMessage.warning('请先选择关联数据表')
    return
  }

  fieldsLoading.value = true
  try {
    const res = await request.get('/content/api-rules/tableFields', {
      params: { table_name: props.tableName }
    })
    const fields: string[] = res.data || []

    // 保留已有的自定义字段和配置
    const existingMap = new Map<string, FieldItem>()
    fieldList.value.forEach(f => existingMap.set(f.name, f))

    // 合并接口返回的字段
    const newList: FieldItem[] = fields.map(name => {
      const existing = existingMap.get(name)
      if (existing) {
        // 已有配置则保留
        existingMap.delete(name)
        return existing
      }
      // 新字段默认不勾选
      return {
        name,
        checked: false,
        alias: '',
        type: 'string',
        format: '',
        default_value: '',
        custom: false
      }
    })

    // 追加剩余的自定义字段
    existingMap.forEach(f => {
      if (f.custom) {
        newList.push(f)
      }
    })

    fieldList.value = newList
    ElMessage.success(`已获取 ${fields.length} 个字段`)
  } catch (error) {
    console.error(error)
    ElMessage.error('获取表字段失败')
  } finally {
    fieldsLoading.value = false
  }
}

/** 添加自定义字段 */
const addCustomField = () => {
  fieldList.value.push({
    name: '',
    checked: true,
    alias: '',
    type: 'string',
    format: '',
    default_value: '',
    custom: true
  })
}

/** 删除字段 */
const removeField = (index: number) => {
  fieldList.value.splice(index, 1)
  handleFieldChange()
}

/** 监听 tableName 变化时清空字段列表 */
watch(
  () => props.tableName,
  () => {
    fieldList.value = []
    handleFieldChange()
  }
)
</script>

<style scoped>
.field-config-editor {
  width: 100%;
}

.editor-toolbar {
  display: flex;
  gap: 8px;
  margin-bottom: 12px;
}

.field-list {
  border: 1px solid #ebeef5;
  border-radius: 4px;
  max-height: 400px;
  overflow-y: auto;
}

.field-item {
  padding: 10px 14px;
  border-bottom: 1px solid #f0f0f0;
}

.field-item:last-child {
  border-bottom: none;
}

.field-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.field-name {
  font-weight: 500;
  color: #303133;
}

.field-config {
  margin-top: 10px;
  padding: 10px;
  background: #f8f9fb;
  border-radius: 4px;
}

.config-label {
  font-size: 12px;
  color: #909399;
  margin-bottom: 4px;
}

.empty-tip {
  padding: 30px 0;
  text-align: center;
  color: #c0c4cc;
  font-size: 14px;
}

.json-preview {
  background: #f5f7fa;
  padding: 16px;
  border-radius: 4px;
  font-size: 13px;
  line-height: 1.6;
  max-height: 500px;
  overflow-y: auto;
  white-space: pre-wrap;
  word-break: break-all;
}
</style>
