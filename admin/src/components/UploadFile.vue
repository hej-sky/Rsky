<template>
  <div class="upload-file">
    <el-upload
      :auto-upload="false"
      :show-file-list="false"
      :accept="accept"
      :disabled="disabled || uploading"
      :on-change="handleChange"
    >
      <el-button :disabled="disabled || uploading" type="primary">
        {{ uploading ? '上传中...' : '选择文件' }}
      </el-button>
    </el-upload>
    <div v-if="uploading" class="upload-progress">
      <el-progress :percentage="percentage" :stroke-width="6" />
    </div>
    <div v-if="modelValue && !uploading" class="file-info">
      <span class="file-name" :title="fileName">{{ fileName }}</span>
      <el-button
        v-if="!disabled"
        :icon="Delete"
        link
        type="danger"
        @click="handleRemove"
      />
    </div>
    <div v-if="tip" class="upload-tip">{{ tip }}</div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'
import { Delete } from '@element-plus/icons-vue'
import request from '@/utils/request'

const props = withDefaults(
  defineProps<{
    modelValue: string
    accept?: string
    maxSize?: number
    disabled?: boolean
    tip?: string
  }>(),
  {
    accept: '',
    maxSize: 20,
    disabled: false,
    tip: '',
  }
)

const emit = defineEmits<{
  'update:modelValue': [value: string]
}>()

const uploading = ref(false)
const percentage = ref(0)
const fileName = ref('')

const handleChange = async (uploadFile: any) => {
  const file = uploadFile.raw

  if (props.accept) {
    const ext = '.' + file.name.split('.').pop().toLowerCase()
    const allowed = props.accept.split(',').map((s) => s.trim().toLowerCase())
    if (!allowed.includes(ext)) {
      ElMessage.error(`不支持的文件类型，仅接受: ${props.accept}`)
      return
    }
  }

  const maxBytes = props.maxSize * 1024 * 1024
  if (file.size > maxBytes) {
    ElMessage.error(`文件大小不能超过 ${props.maxSize}MB`)
    return
  }

  const formData = new FormData()
  formData.append('file', file)

  uploading.value = true
  percentage.value = 0

  try {
    const res = await request.post('/upload/image', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
      onUploadProgress: (e: any) => {
        if (e.total > 0) {
          percentage.value = Math.round((e.loaded / e.total) * 100)
        }
      },
    })
    if (res.data?.url) {
      fileName.value = res.data.filename || file.name
      emit('update:modelValue', res.data.url)
    }
  } catch {
    ElMessage.error('上传失败，请重试')
  } finally {
    uploading.value = false
    percentage.value = 0
  }
}

const handleRemove = () => {
  fileName.value = ''
  emit('update:modelValue', '')
}
</script>

<style scoped>
.upload-file {
  width: 100%;
}

.upload-progress {
  margin-top: 8px;
  width: 300px;
}

.file-info {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
  padding: 6px 10px;
  background-color: var(--el-fill-color-light);
  border-radius: 4px;
}

.file-name {
  flex: 1;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
  font-size: 14px;
  color: var(--el-text-color-regular);
}

.upload-tip {
  margin-top: 4px;
  font-size: 12px;
  color: var(--el-text-color-placeholder);
}
</style>
