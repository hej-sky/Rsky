<template>
  <el-dialog
    :model-value="visible"
    :title="ruleId ? '编辑规则' : '新增规则'"
    width="800px"
    destroy-on-close
    @close="handleClose"
  >
    <el-form
      :model="form"
      :rules="rules"
      ref="formRef"
      label-width="140px"
      v-loading="detailLoading"
    >
      <!-- ==================== 基本信息 ==================== -->
      <el-divider content-position="left">基本信息</el-divider>

      <!-- 规则名称 -->
      <el-form-item label="规则名称" prop="name">
        <el-input v-model="form.name" placeholder="请输入规则名称" />
      </el-form-item>

      <!-- 规则标识 -->
      <el-form-item label="规则标识" prop="rule_key">
        <el-input
          v-model="form.rule_key"
          placeholder="请输入规则标识，如：article_list"
          :disabled="!!ruleId"
        />
        <div v-if="ruleId" class="form-tip">编辑时规则标识不可修改</div>
      </el-form-item>

      <!-- 关联数据表 -->
      <el-form-item label="关联数据表" prop="table_name">
        <el-select v-model="form.table_name" placeholder="请选择数据表" style="width: 100%">
          <el-option label="content（内容表）" value="content" />
          <el-option label="category（分类表）" value="category" />
        </el-select>
      </el-form-item>

      <!-- 规则描述 -->
      <el-form-item label="规则描述" prop="description">
        <el-input
          v-model="form.description"
          type="textarea"
          :rows="3"
          placeholder="请输入规则描述"
        />
      </el-form-item>

      <!-- ==================== 列表接口配置 ==================== -->
      <el-divider content-position="left">列表接口配置</el-divider>

      <!-- 字段选择模式 -->
      <el-form-item label="字段选择模式" prop="field_mode">
        <el-radio-group v-model="form.field_mode">
          <el-radio value="whitelist">白名单（仅返回勾选字段）</el-radio>
          <el-radio value="blacklist">黑名单（排除勾选字段）</el-radio>
        </el-radio-group>
      </el-form-item>

      <!-- 字段配置编辑器 -->
      <el-form-item label="字段配置">
        <FieldConfigEditor
          v-model="form.output_fields"
          :table-name="form.table_name"
        />
      </el-form-item>

      <!-- 查询条件配置编辑器 -->
      <el-form-item label="查询条件配置">
        <FilterConfigEditor v-model="form.filter_conditions" />
      </el-form-item>

      <!-- 排序规则 -->
      <el-form-item label="排序规则" prop="order_rule">
        <el-input v-model="form.order_rule" placeholder="默认：id DESC" />
      </el-form-item>

      <!-- 默认每页数量 -->
      <el-form-item label="默认每页数量" prop="page_size">
        <el-input-number v-model="form.page_size" :min="1" :max="200" />
      </el-form-item>

      <!-- 最大每页数量 -->
      <el-form-item label="最大每页数量" prop="max_page_size">
        <el-input-number v-model="form.max_page_size" :min="1" :max="500" />
      </el-form-item>

      <!-- ==================== 详情接口配置 ==================== -->
      <el-divider content-position="left">详情接口配置</el-divider>

      <!-- 是否允许详情查询 -->
      <el-form-item label="允许详情查询" prop="allow_detail">
        <el-switch v-model="form.allow_detail" :active-value="1" :inactive-value="0" />
      </el-form-item>

      <!-- 使用独立详情字段配置 -->
      <el-form-item label="独立详情字段" prop="use_detail_fields">
        <el-switch v-model="form.use_detail_fields" :active-value="1" :inactive-value="0" />
        <div class="form-tip">关闭时详情接口复用列表字段配置</div>
      </el-form-item>

      <!-- 独立详情字段编辑器（条件显示） -->
      <el-form-item v-if="form.use_detail_fields === 1" label="详情字段配置">
        <FieldConfigEditor
          v-model="form.detail_fields"
          :table-name="form.table_name"
        />
      </el-form-item>

      <!-- ==================== 高级配置 ==================== -->
      <el-divider content-position="left">高级配置</el-divider>

      <!-- 是否启用缓存 -->
      <el-form-item label="启用缓存" prop="enable_cache">
        <el-switch v-model="form.enable_cache" :active-value="1" :inactive-value="0" />
      </el-form-item>

      <!-- 缓存时间 -->
      <el-form-item v-if="form.enable_cache === 1" label="缓存时间（秒）" prop="cache_ttl">
        <el-input-number v-model="form.cache_ttl" :min="0" :max="86400" />
      </el-form-item>

      <!-- 排序值 -->
      <el-form-item label="排序值" prop="sort">
        <el-input-number v-model="form.sort" :min="0" :max="9999" />
      </el-form-item>

      <!-- 状态 -->
      <el-form-item label="状态" prop="status">
        <el-switch v-model="form.status" :active-value="1" :inactive-value="0" />
      </el-form-item>
    </el-form>

    <!-- 底部按钮 -->
    <template #footer>
      <el-button @click="handleClose">取消</el-button>
      <el-button type="primary" @click="handleSubmit" :loading="submitLoading">确定</el-button>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue'
import { ElMessage, type FormInstance, type FormRules } from 'element-plus'
import request from '@/utils/request'
import FieldConfigEditor from './components/FieldConfigEditor.vue'
import FilterConfigEditor from './components/FilterConfigEditor.vue'

/** 组件属性定义 */
const props = defineProps<{
  /** 弹窗是否可见，支持 v-model */
  visible: boolean
  /** 规则ID，0表示新增，大于0表示编辑 */
  ruleId: number
}>()

/** 组件事件定义 */
const emit = defineEmits<{
  /** 更新 visible 状态 */
  (e: 'update:visible', value: boolean): void
  /** 提交成功后通知列表刷新 */
  (e: 'success'): void
}>()

/** 表单引用 */
const formRef = ref<FormInstance>()
/** 提交加载状态 */
const submitLoading = ref(false)
/** 详情加载状态 */
const detailLoading = ref(false)

/** 表单数据 */
const form = reactive({
  name: '',
  rule_key: '',
  table_name: 'content',
  description: '',
  field_mode: 'whitelist',
  output_fields: '',
  filter_conditions: '',
  order_rule: 'id DESC',
  page_size: 10,
  max_page_size: 100,
  allow_detail: 1,
  use_detail_fields: 0,
  detail_fields: '',
  enable_cache: 0,
  cache_ttl: 300,
  sort: 0,
  status: 1
})

/** 表单校验规则 */
const rules: FormRules = {
  name: [{ required: true, message: '请输入规则名称', trigger: 'blur' }],
  rule_key: [{ required: true, message: '请输入规则标识', trigger: 'blur' }],
  table_name: [{ required: true, message: '请选择关联数据表', trigger: 'change' }]
}

/** 重置表单为默认值 */
const resetForm = () => {
  Object.assign(form, {
    name: '',
    rule_key: '',
    table_name: 'content',
    description: '',
    field_mode: 'whitelist',
    output_fields: '',
    filter_conditions: '',
    order_rule: 'id DESC',
    page_size: 10,
    max_page_size: 100,
    allow_detail: 1,
    use_detail_fields: 0,
    detail_fields: '',
    enable_cache: 0,
    cache_ttl: 300,
    sort: 0,
    status: 1
  })
}

/** 加载规则详情（编辑模式） */
const loadDetail = async (id: number) => {
  detailLoading.value = true
  try {
    const res = await request.get(`/content/api-rules/detail/${id}`)
    const data = res.data
    if (data) {
      Object.assign(form, {
        name: data.name || '',
        rule_key: data.rule_key || '',
        table_name: data.table_name || 'content',
        description: data.description || '',
        field_mode: data.field_mode || 'whitelist',
        output_fields: data.output_fields || '',
        filter_conditions: data.filter_conditions || '',
        order_rule: data.order_rule || 'id DESC',
        page_size: data.page_size || 10,
        max_page_size: data.max_page_size || 100,
        allow_detail: data.allow_detail ?? 1,
        use_detail_fields: data.detail_fields ? 1 : 0,
        detail_fields: data.detail_fields || '',
        enable_cache: data.enable_cache ?? 0,
        cache_ttl: data.cache_ttl ?? 300,
        sort: data.sort ?? 0,
        status: data.status ?? 1
      })
    }
  } catch (error) {
    console.error(error)
  } finally {
    detailLoading.value = false
  }
}

/** 监听 ruleId 变化，编辑时加载详情 */
watch(
  () => props.ruleId,
  (newId) => {
    if (newId && props.visible) {
      loadDetail(newId)
    }
  },
  { immediate: true }
)

/** 监听弹窗打开，新增时重置表单 */
watch(
  () => props.visible,
  (val) => {
    if (val && !props.ruleId) {
      resetForm()
    }
  }
)

/** 关闭弹窗 */
const handleClose = () => {
  emit('update:visible', false)
}

/** 提交表单 */
const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (!valid) return

    submitLoading.value = true
    try {
      if (props.ruleId) {
        // 编辑模式：调用编辑接口
        await request.post(`/content/api-rules/edit/${props.ruleId}`, form)
      } else {
        // 新增模式：调用新增接口
        await request.post('/content/api-rules/add', form)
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
</style>
