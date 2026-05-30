<template>
  <div class="filter-config-editor">
    <!-- 顶部操作栏 -->
    <div class="editor-toolbar">
      <el-button type="primary" size="small" @click="addCondition">
        添加条件
      </el-button>
      <el-button size="small" @click="toggleEditMode">
        {{ isJsonMode ? '切换到可视化编辑' : '切换到JSON编辑' }}
      </el-button>
      <el-button size="small" @click="showJsonPreview = true">
        预览JSON
      </el-button>
    </div>

    <!-- 可视化编辑模式 -->
    <div v-if="!isJsonMode" class="visual-editor">
      <!-- 条件列表 -->
      <div v-if="conditions.length > 0" class="condition-list">
        <div
          v-for="(cond, index) in conditions"
          :key="index"
          class="condition-item"
        >
          <el-row :gutter="8" align="middle">
            <!-- 字段名 -->
            <el-col :span="7">
              <el-input
                v-model="cond.field"
                placeholder="字段名"
                size="small"
                @input="handleConditionChange"
              />
            </el-col>
            <!-- 操作类型 -->
            <el-col :span="6">
              <el-select
                v-model="cond.operator"
                placeholder="操作类型"
                size="small"
                style="width: 100%"
                @change="handleConditionChange"
              >
                <el-option label="等于 (=)" value="eq" />
                <el-option label="like" value="like" />
                <el-option label="in" value="in" />
                <el-option label="大于 (>)" value="gt" />
                <el-option label="小于 (<)" value="lt" />
                <el-option label="大于等于 (>=)" value="gte" />
                <el-option label="小于等于 (<=)" value="lte" />
              </el-select>
            </el-col>
            <!-- 值 -->
            <el-col :span="8">
              <el-input
                v-model="cond.value"
                placeholder="值，动态参数用 {{param}}"
                size="small"
                @input="handleConditionChange"
              />
            </el-col>
            <!-- 删除按钮 -->
            <el-col :span="3" class="condition-action">
              <el-button
                type="danger"
                size="small"
                link
                @click="removeCondition(index)"
                title="删除条件"
              >
                <el-icon><Delete /></el-icon>
              </el-button>
            </el-col>
          </el-row>
        </div>
      </div>

      <!-- 空状态提示 -->
      <div v-else class="empty-tip">
        暂无条件，请点击「添加条件」
      </div>

      <!-- 使用提示 -->
      <div class="editor-hint">
        动态参数使用 <code v-text="'{{param}}'"></code> 格式输入，如 <code v-text="'{{category_id}}'"></code>
      </div>
    </div>

    <!-- JSON 编辑模式 -->
    <div v-else class="json-editor">
      <el-input
        v-model="jsonText"
        type="textarea"
        :rows="8"
        placeholder="请输入 JSON 格式的过滤条件配置"
        @input="handleJsonChange"
      />
      <div class="editor-hint">
        请确保输入合法的 JSON 格式，格式为数组：[{"field": "字段名", "operator": "eq", "value": "值"}]
      </div>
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

/** 过滤条件项接口 */
interface ConditionItem {
  /** 字段名 */
  field: string
  /** 操作类型：eq/like/in/gt/lt/gte/lte */
  operator: string
  /** 值，支持 {{param}} 动态参数格式 */
  value: string
}

/** 组件属性定义 */
const props = defineProps<{
  /** 过滤条件配置值，支持 JSON 字符串或对象 */
  modelValue: string | object
}>()

/** 组件事件定义 */
const emit = defineEmits<{
  /** 更新 modelValue */
  (e: 'update:modelValue', value: string): void
}>()

/** 条件列表 */
const conditions = ref<ConditionItem[]>([])
/** 是否为 JSON 编辑模式 */
const isJsonMode = ref(false)
/** JSON 编辑文本 */
const jsonText = ref('')
/** JSON 预览弹窗是否可见 */
const showJsonPreview = ref(false)

/** 计算预览数据 */
const previewData = computed(() => {
  return conditions.value.map(c => ({
    field: c.field,
    operator: c.operator,
    value: c.value
  }))
})

/** 格式化 JSON 输出 */
const formatJson = (data: any) => {
  return JSON.stringify(data, null, 2)
}

/** 解析外部传入的 modelValue，初始化条件列表 */
const parseModelValue = (val: string | object) => {
  let configArr: any[] = []

  if (typeof val === 'string') {
    if (val.trim()) {
      try {
        const parsed = JSON.parse(val)
        configArr = Array.isArray(parsed) ? parsed : []
      } catch {
        configArr = []
      }
    }
  } else if (val && typeof val === 'object') {
    configArr = Array.isArray(val) ? val : []
  }

  if (configArr.length > 0) {
    conditions.value = configArr.map((item: any) => ({
      field: item.field || '',
      operator: item.operator || 'eq',
      value: item.value || ''
    }))
  }
}

/** 监听 modelValue 变化，初始化条件配置 */
watch(
  () => props.modelValue,
  (newVal) => {
    if (newVal) {
      parseModelValue(newVal)
    }
  },
  { immediate: true }
)

/** 条件变更时向外 emit 更新 */
const handleConditionChange = () => {
  emit('update:modelValue', JSON.stringify(previewData.value))
}

/** 添加条件 */
const addCondition = () => {
  conditions.value.push({
    field: '',
    operator: 'eq',
    value: ''
  })
  handleConditionChange()
}

/** 删除条件 */
const removeCondition = (index: number) => {
  conditions.value.splice(index, 1)
  handleConditionChange()
}

/** 切换编辑模式 */
const toggleEditMode = () => {
  if (!isJsonMode.value) {
    // 切换到 JSON 模式：将当前条件序列化为 JSON 文本
    jsonText.value = formatJson(previewData.value)
  } else {
    // 切换到可视化模式：解析 JSON 文本为条件列表
    try {
      const parsed = JSON.parse(jsonText.value)
      if (Array.isArray(parsed)) {
        conditions.value = parsed.map((item: any) => ({
          field: item.field || '',
          operator: item.operator || 'eq',
          value: item.value || ''
        }))
      } else {
        ElMessage.warning('JSON 格式不正确，应为数组格式')
        return
      }
    } catch {
      ElMessage.warning('JSON 格式不合法，请检查后重试')
      return
    }
  }
  isJsonMode.value = !isJsonMode.value
}

/** JSON 文本编辑时向外 emit 更新 */
const handleJsonChange = () => {
  emit('update:modelValue', jsonText.value)
}
</script>

<style scoped>
.filter-config-editor {
  width: 100%;
}

.editor-toolbar {
  display: flex;
  gap: 8px;
  margin-bottom: 12px;
}

.visual-editor {
  width: 100%;
}

.condition-list {
  border: 1px solid #ebeef5;
  border-radius: 4px;
  max-height: 400px;
  overflow-y: auto;
}

.condition-item {
  padding: 10px 14px;
  border-bottom: 1px solid #f0f0f0;
}

.condition-item:last-child {
  border-bottom: none;
}

.condition-action {
  display: flex;
  align-items: center;
  justify-content: center;
}

.empty-tip {
  padding: 30px 0;
  text-align: center;
  color: #c0c4cc;
  font-size: 14px;
}

.editor-hint {
  margin-top: 8px;
  font-size: 12px;
  color: #909399;
  line-height: 1.6;
}

.editor-hint code {
  padding: 1px 6px;
  background: #f5f7fa;
  border: 1px solid #e4e7ed;
  border-radius: 3px;
  font-family: Consolas, Monaco, 'Courier New', monospace;
  font-size: 12px;
  color: #e6a23c;
}

.json-editor {
  width: 100%;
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
