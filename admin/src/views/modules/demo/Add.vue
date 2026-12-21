<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <span class="card-title">{{ isEdit ? '编辑测试' : '新增测试' }}</span>
        </div>
      </template>

      <el-form :model="form" :rules="rules" ref="formRef" label-width="120px" style="max-width: 600px;">
        <el-form-item label="名字">
          <el-input v-model="form.name" placeholder="请输入名字" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" @click="handleSubmit" :loading="loading">提交</el-button>
          <el-button @click="router.back()">返回</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
// [CODEGEN-MODULE: demo]
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import type { FormInstance, FormRules } from 'element-plus'
import { useFormPage } from '@/composables/useFormPage'
import request from '@/utils/request'

const router = useRouter()
const formRef = ref<FormInstance>()
const loading = ref(false)
const isEdit = ref(false)
const editId = ref<number | null>(null)

const defaultForm: Record<string, any> = {
  name: '',
}

const form = ref<Record<string, any>>({ ...defaultForm })

const rules: FormRules = {

}

const handleSubmit = async () => {
  await formRef.value?.validate(async (valid) => {
    if (valid) {
      loading.value = true
      try {
        let res
        if (isEdit.value && editId.value !== null) {
          res = await request.post('/demo/edit/' + editId.value, form.value)
        } else {
          res = await request.post('/demo/add', form.value)
        }
        if (res.code === 200) {
          ElMessage.success(res.message || (isEdit.value ? '编辑成功' : '新增成功'))
          router.back()
        }
      } finally {
        loading.value = false
      }
    }
  })
}

// 检查是否编辑模式（Add 页路由为 /module/demo/add，不占路径参数，编辑态用 ?id= 传递）
const route = useRoute()
const routeId = route.query.id
if (routeId) {
  editId.value = Number(routeId)
  isEdit.value = true
  // 加载详情
  request.get('/demo/detail/' + editId.value).then((res: any) => {
    if (res.code === 200) {
      form.value = { ...defaultForm, ...res.data }
    }
  })
}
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
</style>