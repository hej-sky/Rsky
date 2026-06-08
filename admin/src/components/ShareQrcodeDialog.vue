<template>
  <!--
    分享二维码弹窗
    -----------------------------------------------------
    用于后台"单页管理 / 内容管理"列表中的"分享二维码"功能。
    入参：
      v-model       弹窗显隐（双向绑定）
      url           二维码内容（前台访问链接）
      title         分享标题（用于展示）
      type          内容类型（page / content），用于副标题展示，可选
    -----------------------------------------------------
  -->
  <el-dialog
    :model-value="modelValue"
    title="分享二维码"
    width="420px"
    align-center
    :close-on-click-modal="false"
    @update:model-value="(v: boolean) => emit('update:modelValue', v)"
    @open="onDialogOpen"
    @closed="onDialogClosed"
  >
    <div v-loading="loading" class="share-qrcode">
      <!-- 标题区 -->
      <div class="share-title">
        <el-icon class="title-icon"><Share /></el-icon>
        <span class="title-text">{{ title || '未命名' }}</span>
        <el-tag v-if="type" :type="type === 'page' ? 'success' : 'primary'" size="small" effect="plain" round>
          {{ type === 'page' ? '单页' : '内容' }}
        </el-tag>
      </div>

      <!-- 二维码区 -->
      <div class="qrcode-box">
        <img v-if="qrcodeDataUrl" :src="qrcodeDataUrl" :alt="title" class="qrcode-img" />
        <div v-else class="qrcode-placeholder">二维码生成中...</div>
        <p class="qrcode-hint">使用微信、浏览器等扫码即可访问</p>
      </div>

      <!-- 链接区 -->
      <div class="url-box">
        <el-input
          :model-value="url"
          readonly
          size="default"
          class="url-input"
          @focus="(e: any) => e.target?.select?.()"
        >
          <template #append>
            <el-button :icon="CopyDocument" @click="handleCopy">复制</el-button>
          </template>
        </el-input>
      </div>
    </div>

    <template #footer>
      <el-button @click="emit('update:modelValue', false)">关闭</el-button>
      <el-button type="primary" :icon="Download" :disabled="!qrcodeDataUrl" @click="handleDownload">
        下载二维码
      </el-button>
    </template>
  </el-dialog>
</template>

<script setup lang="ts">
/**
 * 分享二维码弹窗组件
 *
 * 实现原理：
 * - 使用 qrcode 库将 URL 编码为 PNG 的 dataURL，直接绑定到 <img> 显示
 * - 支持复制链接（Clipboard API 不可用时回退到 textarea 方案）
 * - 支持下载二维码（将 dataURL 转 Blob 并触发 a[download]）
 *
 * 为什么用 dataURL 而非服务端生成：
 * 1. 无需后端依赖，部署简单
 * 2. 渲染即时，无网络往返
 * 3. qrcode 库仅 ~50KB gzipped，可接受
 */
import { ref, watch } from 'vue'
import { ElMessage } from 'element-plus'
import { Share, CopyDocument, Download } from '@element-plus/icons-vue'
import QRCode from 'qrcode'

// 组件 Props 定义
interface Props {
  /** 弹窗显隐（v-model） */
  modelValue: boolean
  /** 二维码内容（前台访问链接） */
  url: string
  /** 分享标题，用于弹窗头部展示 */
  title?: string
  /** 内容类型：page=单页，content=内容（用于副标签展示） */
  type?: 'page' | 'content'
}

const props = withDefaults(defineProps<Props>(), {
  title: '',
  type: undefined
})

// 事件定义：v-model:modelValue 双向绑定
const emit = defineEmits<{
  (e: 'update:modelValue', value: boolean): void
}>()

// 二维码 dataURL（用于 <img> 渲染和下载）
const qrcodeDataUrl = ref<string>('')
// 加载状态：二维码生成期间显示骨架
const loading = ref(false)

// 弹窗打开时触发二维码生成（首次打开或 URL 变更时）
const onDialogOpen = async () => {
  if (!props.url) {
    ElMessage.warning('缺少可分享的链接')
    return
  }
  await generateQrcode()
}

// 弹窗关闭时清空数据，避免下次打开时短暂展示旧图
const onDialogClosed = () => {
  qrcodeDataUrl.value = ''
}

// 监听 URL 变化：URL 变化时（如切换行）重新生成二维码
watch(
  () => props.url,
  (newUrl) => {
    if (newUrl && props.modelValue) {
      // 不阻塞 UI
      generateQrcode()
    }
  }
)

/**
 * 生成二维码 dataURL
 *
 * 关键参数：
 * - errorCorrectionLevel: 'M' 中等容错，平衡密度和可识别性
 * - margin: 2 白边宽度，便于扫码器识别
 * - width: 240 输出尺寸
 * - color: 深色前景 + 浅色背景，保证可识别性
 */
const generateQrcode = async () => {
  if (!props.url) {
    qrcodeDataUrl.value = ''
    return
  }
  loading.value = true
  try {
    qrcodeDataUrl.value = await QRCode.toDataURL(props.url, {
      errorCorrectionLevel: 'M',
      type: 'image/png',
      margin: 2,
      width: 240,
      color: {
        dark: '#1f2d3d',
        light: '#ffffff'
      }
    })
  } catch (error) {
    console.error('[ShareQrcodeDialog] 生成二维码失败:', error)
    ElMessage.error('二维码生成失败')
    qrcodeDataUrl.value = ''
  } finally {
    loading.value = false
  }
}

/**
 * 复制链接到剪贴板
 *
 * 优先使用 Clipboard API（navigator.clipboard.writeText），
 * 在 HTTP 或老旧浏览器降级为临时 textarea + execCommand 方案。
 */
const handleCopy = async () => {
  if (!props.url) return
  try {
    if (navigator.clipboard && window.isSecureContext) {
      await navigator.clipboard.writeText(props.url)
    } else {
      // 兜底方案：临时 textarea
      const textarea = document.createElement('textarea')
      textarea.value = props.url
      textarea.style.position = 'fixed'
      textarea.style.opacity = '0'
      document.body.appendChild(textarea)
      textarea.select()
      document.execCommand('copy')
      document.body.removeChild(textarea)
    }
    ElMessage.success('链接已复制')
  } catch (error) {
    console.error('[ShareQrcodeDialog] 复制失败:', error)
    ElMessage.error('复制失败，请手动复制')
  }
}

/**
 * 下载二维码为 PNG
 *
 * 将 dataURL 转 Blob 对象，再通过临时 <a download> 触发下载。
 * 文件名：分享标题 + .png（清理非法字符，URL 编码避免中文文件名乱码）
 */
const handleDownload = () => {
  if (!qrcodeDataUrl.value) {
    ElMessage.warning('二维码尚未生成')
    return
  }
  try {
    const arr = qrcodeDataUrl.value.split(',')
    const mimeMatch = arr[0].match(/:(.*?);/)
    const mime = mimeMatch ? mimeMatch[1] : 'image/png'
    const bstr = atob(arr[1])
    let n = bstr.length
    const u8arr = new Uint8Array(n)
    while (n--) {
      u8arr[n] = bstr.charCodeAt(n)
    }
    const blob = new Blob([u8arr], { type: mime })
    const downloadUrl = URL.createObjectURL(blob)

    // 清理文件名非法字符，兼容 Windows
    const safeTitle = (props.title || 'share').replace(/[\\/:*?"<>|]/g, '_').slice(0, 50)
    const link = document.createElement('a')
    link.href = downloadUrl
    link.download = `${safeTitle}.png`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    // 释放 Blob URL，避免内存泄漏
    URL.revokeObjectURL(downloadUrl)
    ElMessage.success('二维码已下载')
  } catch (error) {
    console.error('[ShareQrcodeDialog] 下载失败:', error)
    ElMessage.error('下载失败')
  }
}
</script>

<style scoped>
/* 弹窗内容整体布局 */
.share-qrcode {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
  padding: 8px 0;
}

/* 标题区 */
.share-title {
  display: flex;
  align-items: center;
  gap: 8px;
  width: 100%;
  padding: 10px 12px;
  background: #f5f7fa;
  border-radius: 6px;
  font-size: 14px;
  color: #303133;
}

.title-icon {
  color: #667eea;
  font-size: 16px;
  flex-shrink: 0;
}

.title-text {
  flex: 1;
  font-weight: 500;
  word-break: break-all;
}

/* 二维码区 */
.qrcode-box {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  padding: 16px;
  background: #ffffff;
  border: 1px dashed #dcdfe6;
  border-radius: 8px;
}

.qrcode-img {
  width: 220px;
  height: 220px;
  display: block;
  image-rendering: pixelated;
  image-rendering: -moz-crisp-edges;
  image-rendering: crisp-edges;
}

.qrcode-placeholder {
  width: 220px;
  height: 220px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #909399;
  font-size: 14px;
}

.qrcode-hint {
  margin: 0;
  color: #909399;
  font-size: 12px;
  text-align: center;
}

/* 链接区 */
.url-box {
  width: 100%;
}

.url-input :deep(.el-input__inner) {
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 12px;
  color: #606266;
}
</style>
