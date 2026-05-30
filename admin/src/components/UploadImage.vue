<template>
  <div class="upload-image">
    <el-upload
      :action="''"
      :http-request="handleUpload"
      :file-list="fileList"
      :accept="accept"
      :disabled="disabled || uploading"
      :multiple="multiple"
      :limit="multiple ? limit : 1"
      :on-exceed="handleExceed"
      :on-remove="handleRemove"
      :on-preview="handlePreview"
      :before-upload="beforeUpload"
      list-type="picture-card"
    >
      <el-icon><Plus /></el-icon>
    </el-upload>
    <el-dialog v-model="previewVisible" title="图片预览" width="800px" append-to-body>
      <img :src="previewUrl" alt="预览" style="width: 100%" />
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch } from 'vue'
import { ElMessage, type UploadRequestOptions, type UploadFile, type UploadRawFile } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

interface UploadResponse {
  code: number
  data: {
    url: string
    filename: string
    size: number
    ext: string
  }
}

const props = withDefaults(
  defineProps<{
    modelValue: string | string[]
    multiple?: boolean
    limit?: number
    maxSize?: number
    accept?: string
    disabled?: boolean
  }>(),
  {
    multiple: false,
    limit: 5,
    maxSize: 10,
    accept: '.jpg,.jpeg,.png,.gif,.webp,.svg',
    disabled: false,
  }
)

const emit = defineEmits<{
  (e: 'update:modelValue', value: string | string[]): void
}>()

const uploading = ref(false)
const previewVisible = ref(false)
const previewUrl = ref('')

const fileList = computed<UploadFile[]>(() => {
  if (props.multiple) {
    const urls = (props.modelValue as string[]) || []
    return urls.map((url, index) => ({
      name: `image-${index}`,
      url,
      status: 'success' as const,
      uid: -(index + 1),
    }))
  } else {
    const url = props.modelValue as string
    if (!url) return []
    return [{ name: 'image', url, status: 'success' as const, uid: -1 }]
  }
})

function beforeUpload(rawFile: UploadRawFile) {
  const ext = '.' + rawFile.name.split('.').pop()?.toLowerCase()
  const allowedExts = props.accept.split(',').map((e) => e.trim().toLowerCase())
  if (!allowedExts.includes(ext)) {
    ElMessage.error(`不支持的文件类型 ${ext}，仅支持 ${props.accept}`)
    return false
  }
  const maxBytes = props.maxSize * 1024 * 1024
  if (rawFile.size > maxBytes) {
    ElMessage.error(`文件大小不能超过 ${props.maxSize}MB`)
    return false
  }
  return true
}

async function handleUpload(options: UploadRequestOptions) {
  const formData = new FormData()
  formData.append('file', options.file)
  uploading.value = true

  try {
    const url = props.multiple ? '/upload/images' : '/upload/image'
    const res = await request.post<UploadResponse>(url, formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    })
    if (res.data?.code === 200 && res.data?.data?.url) {
      const uploadedUrl = res.data.data.url
      if (props.multiple) {
        const current = ((props.modelValue as string[]) || []).filter(Boolean)
        emit('update:modelValue', [...current, uploadedUrl])
      } else {
        emit('update:modelValue', uploadedUrl)
      }
      ElMessage.success('上传成功')
    } else {
      ElMessage.error('上传失败')
    }
  } catch {
    ElMessage.error('上传失败')
  } finally {
    uploading.value = false
  }
}

function handleRemove(file: UploadFile) {
  if (props.multiple) {
    const current = ((props.modelValue as string[]) || []).filter(Boolean)
    const index = current.indexOf(file.url || '')
    if (index > -1) {
      const updated = [...current]
      updated.splice(index, 1)
      emit('update:modelValue', updated)
    }
  } else {
    emit('update:modelValue', '')
  }
}

function handleExceed() {
  if (props.multiple) {
    ElMessage.error(`最多上传 ${props.limit} 张图片`)
  } else {
    ElMessage.error('只能上传一张图片')
  }
}

function handlePreview(file: UploadFile) {
  previewUrl.value = file.url || ''
  previewVisible.value = true
}
</script>

<style scoped>
.upload-image :deep(.el-upload-list--picture-card .el-upload-list__item) {
  width: 120px;
  height: 120px;
}

.upload-image :deep(.el-upload--picture-card) {
  width: 120px;
  height: 120px;
}
</style>
