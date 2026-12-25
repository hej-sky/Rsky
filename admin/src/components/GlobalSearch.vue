<template>
  <div class="global-search">
    <!-- 搜索触发按钮 -->
    <div class="header-icon-btn" title="全局搜索 (Ctrl+K)" @click="visible = true">
      <el-icon class="header-icon"><Search /></el-icon>
      <span class="header-icon-text hide-on-mobile">搜索</span>
    </div>
    <!-- 搜索弹窗 -->
    <el-dialog
      v-model="visible"
      :show-close="false"
      width="520px"
      top="12vh"
      class="search-dialog"
      :append-to-body="true"
      destroy-on-close
    >
      <!-- 搜索输入区域 -->
      <div class="search-input-wrap">
        <el-icon class="search-input-icon"><Search /></el-icon>
        <input
          ref="inputRef"
          v-model="keyword"
          class="search-input"
          placeholder="搜索菜单、页面..."
          @input="handleSearch"
          @keydown.escape="visible = false"
        />
        <kbd class="search-kbd" v-if="!keyword">ESC</kbd>
      </div>
      <!-- 搜索结果列表 -->
      <div class="search-results" v-if="results.length > 0">
        <div
          v-for="(item, index) in results"
          :key="item.path"
          class="search-result-item"
          :class="{ active: activeIndex === index }"
          @click="handleSelect(item)"
          @mouseenter="activeIndex = index"
        >
          <el-icon class="result-icon"><component :is="getIcon(item.icon)" /></el-icon>
          <div class="result-content">
            <div class="result-title" v-html="highlightKeyword(item.title)"></div>
            <div class="result-path">{{ item.path }}</div>
          </div>
          <el-icon class="result-arrow"><ArrowRight /></el-icon>
        </div>
      </div>
      <!-- 无匹配结果提示 -->
      <div class="search-empty" v-else-if="keyword">
        <el-icon :size="32" color="#c0c4cc"><Search /></el-icon>
        <p>未找到匹配结果</p>
      </div>
      <!-- 初始搜索提示 -->
      <div class="search-hint" v-else>
        <p>输入关键词搜索菜单和页面</p>
      </div>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, watch, nextTick, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'
import { Search, ArrowRight } from '@element-plus/icons-vue'
import { resolveMenuIcon } from '@/utils/menuIcons'
import request from '@/utils/request'

// 路由实例
const router = useRouter()
// 搜索弹窗是否可见
const visible = ref(false)
// 搜索关键词
const keyword = ref('')
// 搜索输入框引用
const inputRef = ref<HTMLInputElement | null>(null)
// 当前高亮的结果索引
const activeIndex = ref(0)

// 搜索结果项类型定义
interface SearchItem {
  title: string
  path: string
  icon?: string
}

// 从后端加载的菜单项列表
const menuItems = ref<SearchItem[]>([])
// 搜索过滤后的结果列表
const results = ref<SearchItem[]>([])

// 根据图标名称解析图标组件（白名单，未命中回退 Document）
const getIcon = (iconName?: string) => resolveMenuIcon(iconName)

// 从后端加载菜单树并扁平化为搜索项
const loadMenuItems = async () => {
  try {
    // 使用权限过滤后的菜单树，避免向无权限管理员暴露菜单入口
    const res = await request.get('/menu/authorizedTree')
    if (res.code === 0 || res.code === 200) {
      const items: SearchItem[] = []
      // 递归扁平化菜单树
      const flatten = (menus: any[]) => {
        menus.forEach(menu => {
          if (menu.path) {
            items.push({ title: menu.name, path: menu.path, icon: menu.icon })
          }
          if (menu.children?.length) {
            flatten(menu.children)
          }
        })
      }
      flatten(res.data || [])
      menuItems.value = items
    }
  } catch {}
}

// 执行搜索过滤
const handleSearch = () => {
  if (!keyword.value.trim()) {
    results.value = []
    activeIndex.value = 0
    return
  }
  const kw = keyword.value.toLowerCase()
  results.value = menuItems.value.filter(
    item => item.title.toLowerCase().includes(kw) || item.path.toLowerCase().includes(kw)
  )
  activeIndex.value = 0
}

// 修复 P1-13: 改用 sanitize 工具中的 highlightKeyword，避免 $&/$1 等 replace 特殊字符被解释造成 XSS
import { highlightKeyword as safeHighlightKeyword } from '@/utils/sanitize'
const highlightKeyword = (text: string) => safeHighlightKeyword(text, keyword.value)

// 选中搜索结果项，跳转路由
const handleSelect = (item: SearchItem) => {
  visible.value = false
  keyword.value = ''
  router.push(item.path)
}

// 打开弹窗时重置检索状态并聚焦输入框（点击按钮与 Ctrl+K 行为一致）
watch(visible, (open) => {
  if (open) {
    keyword.value = ''
    results.value = []
    activeIndex.value = 0
    nextTick(() => {
      inputRef.value?.focus()
    })
  }
})

// 全局键盘事件处理
const onKeydown = (e: KeyboardEvent) => {
  // Ctrl+K 打开搜索弹窗
  if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
    e.preventDefault()
    visible.value = true
  }
  // 下箭头：下移高亮
  if (visible.value && e.key === 'ArrowDown') {
    e.preventDefault()
    if (activeIndex.value < results.value.length - 1) {
      activeIndex.value++
    }
  }
  // 上箭头：上移高亮
  if (visible.value && e.key === 'ArrowUp') {
    e.preventDefault()
    if (activeIndex.value > 0) {
      activeIndex.value--
    }
  }
  // 回车：选中当前高亮项
  if (visible.value && e.key === 'Enter' && results.value[activeIndex.value]) {
    handleSelect(results.value[activeIndex.value])
  }
}

onMounted(() => {
  document.addEventListener('keydown', onKeydown)
  loadMenuItems()
})

onUnmounted(() => {
  document.removeEventListener('keydown', onKeydown)
})
</script>

<style scoped>
/* 头部图标按钮样式 */
.header-icon-btn {
  display: flex;
  align-items: center;
  gap: 4px;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 12px;
  border-radius: 6px;
}

.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.header-icon {
  font-size: 18px;
}

.header-icon-text {
  font-size: 14px;
  font-weight: 500;
}

/* 搜索输入区域样式 */
.search-input-wrap {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 4px 0 16px;
  border-bottom: 1px solid var(--rs-border-light, #f0f0f0);
}

.search-input-icon {
  font-size: 20px;
  color: var(--rs-text-placeholder, #c0c4cc);
  flex-shrink: 0;
}

.search-input {
  flex: 1;
  border: none;
  outline: none;
  font-size: 16px;
  color: var(--rs-text-primary, #303133);
  background: transparent;
}

.search-input::placeholder {
  color: var(--rs-text-placeholder, #c0c4cc);
}

.search-kbd {
  padding: 2px 8px;
  border-radius: 4px;
  background: var(--rs-main-bg, #f5f7fa);
  border: 1px solid var(--rs-border-light, #e4e7ed);
  font-size: 11px;
  color: var(--rs-text-secondary, #909399);
  font-family: monospace;
}

/* 搜索结果列表样式 */
.search-results {
  max-height: 320px;
  overflow-y: auto;
  padding: 8px 0;
}

/* 搜索结果项样式 */
.search-result-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 12px;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.15s;
}

.search-result-item:hover,
.search-result-item.active {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.result-icon {
  font-size: 18px;
  color: var(--rs-primary, #667eea);
  flex-shrink: 0;
}

.result-content {
  flex: 1;
  min-width: 0;
}

.result-title {
  font-size: 14px;
  color: var(--rs-text-primary, #303133);
  font-weight: 500;
}

/* 关键词高亮样式 */
.result-title :deep(mark) {
  background-color: rgba(102, 126, 234, 0.2);
  color: var(--rs-primary, #667eea);
  padding: 0 2px;
  border-radius: 2px;
}

.result-path {
  font-size: 12px;
  color: var(--rs-text-placeholder, #c0c4cc);
  margin-top: 2px;
}

.result-arrow {
  font-size: 14px;
  color: var(--rs-text-placeholder, #c0c4cc);
  flex-shrink: 0;
}

/* 空状态与提示样式 */
.search-empty,
.search-hint {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 32px 0;
  color: var(--rs-text-placeholder, #c0c4cc);
}

.search-empty p,
.search-hint p {
  margin-top: 8px;
  font-size: 13px;
}

/* 移动端隐藏文字 */
@media (max-width: 768px) {
  .hide-on-mobile {
    display: none;
  }
}
</style>
