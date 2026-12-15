<template>
  <AppLayout>
    <div class="content-detail-page">
      <div v-if="loading" class="loading">
        <el-icon class="is-loading"><Loading /></el-icon>
        <p>加载中...</p>
      </div>

      <div v-else-if="!contentData" class="empty-state">
        <el-empty description="未找到内容" />
        <router-link to="/module/content/content-list" class="back-link">
          ← 返回列表
        </router-link>
      </div>

      <div v-else class="detail-card" :class="{ 'no-access': !hasAccess }">
        <div class="detail-header">
          <h2>{{ contentData.title }}</h2>
          <div class="header-actions">
            <div v-if="accessInfo" class="access-status">
              <el-tag v-if="hasAccess" type="success" effect="dark">
                ✓ 完整访问权限
              </el-tag>
              <el-tag v-else-if="canPreview" type="warning" effect="plain">
                ⚠ 预览模式
              </el-tag>
              <el-tag v-else type="danger" effect="dark">
                🔒 无访问权限
              </el-tag>
            </div>
          </div>
        </div>

        <div class="detail-meta">
          <span v-if="contentData.category">🏷️ {{ contentData.category.name }}</span>
          <span>📅 {{ formatTime(contentData.created_at || contentData.inputtime) }}</span>
          <span>👁️ {{ contentData.click }} 次浏览</span>
        </div>

        <div v-if="hasAccess" class="detail-body">
          <!-- 修复 P0-9: 使用 DOMPurify 过滤后的安全 HTML，防止 XSS 注入 -->
          <div v-html="sanitizedContent"></div>
        </div>

        <div v-else-if="canPreview && previewContent" class="detail-body preview-mode">
          <el-alert
            :title="`🔓 预览模式（${accessInfo?.preview?.length || 0}字符）`"
            type="warning"
            :closable="false"
            show-icon
            style="margin-bottom: 20px"
          />
          <p>{{ previewContent }}</p>
          <div v-if="!accessInfo?.preview?.is_guest" class="preview-overlay">
            <el-card>
              <h4>🔒 需要权限查看完整内容</h4>
              <p v-if="!userStore.isLoggedIn">
                登录后即可查看完整内容
                <el-button type="primary" size="small" @click="router.push('/login')">
                  立即登录
                </el-button>
              </p>
              <p v-else>
                您当前的会员组无权访问此内容
                <el-button type="primary" size="small" @click="router.push('/profile/membership')">
                  升级会员组
                </el-button>
              </p>
            </el-card>
          </div>
        </div>

        <div v-else class="detail-body no-access-mode">
          <el-result icon="error" :title="accessInfo?.reason || '无访问权限'" sub-title="需要登录或相应会员组权限才能查看此内容。">
            <template #extra>
              <el-button v-if="!userStore.isLoggedIn" type="primary" @click="router.push('/login')">立即登录</el-button>
              <el-button v-else type="primary" @click="router.push('/profile/membership')">升级会员组</el-button>
              <el-button @click="router.push('/module/content/content-list')">返回列表</el-button>
            </template>
          </el-result>
        </div>

        <div v-if="contentData.tags" class="tags">
          <span class="tag" v-for="tag in parseTags(contentData.tags)" :key="tag">
            {{ tag }}
          </span>
        </div>

        <div class="actions">
          <router-link to="/module/content/content-list" class="btn">
            ← 返回列表
          </router-link>
          <router-link v-if="hasAccess" :to="`/module/content/content-detail/${contentId}`" class="btn btn-primary">
            分享此内容
          </router-link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Loading } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { useUserStore } from '@/stores/user'
import type { ContentItem, AccessCheckResult } from '@/types/access'
import AppLayout from '@/components/AppLayout.vue'
import { sanitizeHtml } from '@/utils/sanitize'

const route = useRoute()
const router = useRouter()
const userStore = useUserStore()

const contentId = computed(() => String(route.params.id))
const isSlug = computed(() => !/^\d+$/.test(contentId.value))
const contentData = ref<ContentItem | null>(null)
const accessInfo = ref<AccessCheckResult | null>(null)
const previewContent = ref('')
const loading = ref(false)

// 权限相关计算属性
const hasAccess = computed(() => {
  return accessInfo.value?.allowed ?? true
})

const canPreview = computed(() => {
  return accessInfo.value?.preview?.allowed ?? false
})

/**
 * 修复 P0-9: 对内容正文做 XSS 过滤后再渲染
 * 使用 DOMPurify 白名单模式，仅保留常用富文本标签
 */
const sanitizedContent = computed(() => {
  return sanitizeHtml(contentData.value?.content || '')
})

/**
 * 加载内容详情
 */
const loadContentDetail = async () => {
  loading.value = true
  if (!isSlug.value) {
    loading.value = false
    contentData.value = null
    return
  }

  // 优先使用路由守卫的权限检查结果，避免重复请求
  const routeAccessInfo = route.meta?.accessInfo as AccessCheckResult | undefined

  try {
    const res = await request.get(`/content/${contentId.value}/check-access`)
    const data = res.data

    // 如果返回了content字段，说明有权限
    if (data.content) {
      contentData.value = data.content
      accessInfo.value = {
        allowed: true,
        reason: '有权限',
        preview: { allowed: false, length: 0 }
      }
    } else if (data.preview_content) {
      // 有预览内容
      accessInfo.value = data
      previewContent.value = data.preview_content
      // 获取内容基本信息（从检查权限结果中）
      contentData.value = {
        id: parseInt(contentId.value),
        title: '内容标题', // 需要从API获取
        content: '',
        access_info: data
      }
    } else {
      // 无权限也无预览
      accessInfo.value = data
      // 如果路由守卫没有提供 accessInfo，使用本组件请求的结果
      if (!routeAccessInfo) {
        contentData.value = {
          id: parseInt(contentId.value),
          title: '无权限查看',
          content: '',
          access_info: data
        }
      } else {
        // 使用路由守卫的结果，保持基本数据
        contentData.value = {
          id: parseInt(contentId.value),
          title: '无权限查看',
          content: '',
          access_info: routeAccessInfo
        }
      }
    }
  } catch (error) {
    console.error('加载内容详情失败:', error)
    // 接口失败时使用路由守卫的权限结果
    if (routeAccessInfo) {
      accessInfo.value = routeAccessInfo
    }
  } finally {
    loading.value = false
  }
}

/**
 * 解析标签字符串为数组
 */
/**
 * 解析标签
 *
 * 后端可能返回逗号分隔字符串，也可能返回 [{ id, name }] 数组，
 * 这里统一归一化为字符串数组。
 */
const parseTags = (tags?: string | string[] | Array<{ id?: number; name: string }>): string[] => {
  if (!tags) return []
  if (Array.isArray(tags)) {
    return tags
      .map(tag => (typeof tag === 'string' ? tag : tag?.name))
      .filter((tag): tag is string => !!tag && !!tag.trim())
  }
  return tags.split(',').filter(t => t.trim())
}

/**
 * 格式化时间
 */
const formatTime = (time?: string | number): string => {
  if (!time) return '-'
  const date = new Date(typeof time === 'string' ? time : time * 1000)
  return date.toLocaleString('zh-CN')
}

onMounted(() => {
  loadContentDetail()
})
</script>

<style scoped>
.content-detail-page {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
}

.loading,
.empty-state {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 60px 20px;
  gap: 20px;
}

.loading {
  color: #909399;
}

.back-link {
  color: #409eff;
  text-decoration: none;
}

.detail-card {
  background: white;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.detail-card.no-access {
  opacity: 0.8;
}

.detail-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 2px solid #ecf0f1;
}

.detail-header h2 {
  margin: 0;
  color: #2c3e50;
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.access-status {
  margin-left: 10px;
}

.detail-meta {
  display: flex;
  gap: 20px;
  color: #7f8c8d;
  margin-bottom: 30px;
  font-size: 14px;
}

.detail-body {
  color: #34495e;
  line-height: 1.8;
  margin-bottom: 30px;
}

.detail-body p {
  margin-bottom: 15px;
}

.preview-mode {
  position: relative;
}

.preview-overlay {
  margin-top: 30px;
}

.no-access-mode {
  padding: 40px 20px;
  text-align: center;
  background: #f8f9fb;
  border-radius: 8px;
}

.tags {
  display: flex;
  gap: 10px;
  margin-bottom: 30px;
}

.tag {
  background: #ecf0f1;
  padding: 4px 12px;
  border-radius: 4px;
  font-size: 12px;
  color: #2c3e50;
}

.actions {
  display: flex;
  gap: 10px;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 6px;
  background: #95a5a6;
  color: white;
  cursor: pointer;
  text-decoration: none;
  display: inline-block;
  transition: background 0.2s;
}

.btn:hover {
  background: #7f8c8d;
}

.btn-primary {
  background: #409eff;
}

.btn-primary:hover {
  background: #337ecc;
}
</style>
