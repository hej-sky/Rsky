<template>
  <div class="notification-center">
    <!-- 通知弹出框 -->
    <el-popover placement="bottom-end" :width="360" trigger="click" popper-class="notification-popover">
      <!-- 触发按钮：显示铃铛图标和未读数角标 -->
      <template #reference>
        <div class="header-icon-btn" title="通知中心">
          <el-badge :value="unreadCount" :hidden="unreadCount === 0" :max="99">
            <el-icon class="header-icon"><Bell /></el-icon>
          </el-badge>
        </div>
      </template>
      <!-- 通知面板内容 -->
      <div class="notification-panel">
        <!-- 面板头部：标题与全部已读按钮 -->
        <div class="notification-header">
          <span class="notification-title">通知中心</span>
          <el-button v-if="notifications.length > 0" link size="small" @click="markAllRead">全部已读</el-button>
        </div>
        <!-- 通知列表 -->
        <div class="notification-list" v-if="notifications.length > 0">
          <div
            v-for="item in notifications"
            :key="item.id"
            class="notification-item"
            :class="{ unread: !item.read }"
            @click="handleNotificationClick(item)"
          >
            <div class="notification-dot" v-if="!item.read"></div>
            <div class="notification-icon-wrap" :class="item.type">
              <el-icon :size="16">
                <Warning v-if="item.type === 'warning'" />
                <SuccessFilled v-else-if="item.type === 'success'" />
                <InfoFilled v-else-if="item.type === 'info'" />
                <CircleCloseFilled v-else />
              </el-icon>
            </div>
            <div class="notification-content">
              <div class="notification-text">{{ item.title }}</div>
              <div class="notification-time">{{ item.time }}</div>
            </div>
          </div>
        </div>
        <!-- 空通知提示 -->
        <div class="notification-empty" v-else>
          <el-icon :size="40" color="#c0c4cc"><BellFilled /></el-icon>
          <p>暂无通知</p>
        </div>
      </div>
    </el-popover>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { Bell, Warning, SuccessFilled, InfoFilled, CircleCloseFilled, BellFilled } from '@element-plus/icons-vue'

// 通知项类型定义
interface Notification {
  id: number
  title: string
  type: 'success' | 'warning' | 'info' | 'error'
  read: boolean
  time: string
}

// 通知列表数据
const notifications = ref<Notification[]>([])

// 未读通知数量
const unreadCount = computed(() => notifications.value.filter(n => !n.read).length)

// 标记所有通知为已读
const markAllRead = () => {
  notifications.value.forEach(n => { n.read = true })
}

// 点击单条通知，标记为已读
const handleNotificationClick = (item: Notification) => {
  item.read = true
}
</script>

<style scoped>
/* 头部图标按钮样式 */
.header-icon-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: var(--rs-header-text, #606266);
  transition: color 0.3s, background-color 0.3s;
  padding: 6px 10px;
  border-radius: 6px;
}

.header-icon-btn:hover {
  color: var(--rs-primary, #667eea);
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.08));
}

.header-icon {
  font-size: 18px;
}

/* 徽章包裹层：默认 inline-block 的行盒会把铃铛图标抬高一截（实测中心比其它按钮高 2px），
 * 改为 inline-flex + line-height:1，图标与同排按钮垂直对齐 */
.header-icon-btn :deep(.el-badge) {
  display: inline-flex;
  align-items: center;
  line-height: 1;
}

/* 通知面板样式 */
.notification-panel {
  max-height: 400px;
  display: flex;
  flex-direction: column;
}

/* 面板头部样式 */
.notification-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--rs-border-light, #f0f0f0);
  margin-bottom: 8px;
}

.notification-title {
  font-size: 15px;
  font-weight: 600;
  color: var(--rs-text-primary, #303133);
}

/* 通知列表样式 */
.notification-list {
  overflow-y: auto;
  max-height: 320px;
}

/* 通知项样式 */
.notification-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 10px 8px;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.2s;
  position: relative;
}

.notification-item:hover {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.06));
}

.notification-item.unread {
  background-color: var(--rs-primary-light, rgba(102, 126, 234, 0.04));
}

/* 未读圆点样式 */
.notification-dot {
  position: absolute;
  top: 14px;
  left: 2px;
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--rs-primary, #667eea);
}

/* 通知类型图标样式 */
.notification-icon-wrap {
  width: 28px;
  height: 28px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: #fff;
}

/* 通知类型图标背景色 */
.notification-icon-wrap.success { background: #67c23a; }
.notification-icon-wrap.warning { background: #e6a23c; }
.notification-icon-wrap.info { background: #909399; }
.notification-icon-wrap.error { background: #f56c6c; }

.notification-content {
  flex: 1;
  min-width: 0;
}

.notification-text {
  font-size: 13px;
  color: var(--rs-text-primary, #303133);
  line-height: 1.4;
}

.notification-time {
  font-size: 12px;
  color: var(--rs-text-placeholder, #c0c4cc);
  margin-top: 2px;
}

/* 空通知提示样式 */
.notification-empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 40px 0;
  color: var(--rs-text-placeholder, #c0c4cc);
}

.notification-empty p {
  margin-top: 8px;
  font-size: 13px;
}
</style>
