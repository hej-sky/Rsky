<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">模块管理</span>
            <span class="card-desc">管理系统模块，支持安装和卸载插件</span>
          </div>
          <el-button type="primary" @click="handleSync" v-permission="'module:sync'">
            <el-icon><Refresh /></el-icon>同步模块
          </el-button>
        </div>
      </template>

      <el-tabs v-model="activeTab">
        <el-tab-pane label="全部模块" name="all">
          <el-row :gutter="20">
            <el-col v-for="item in allList" :key="item.id" :span="6" class="module-col">
              <el-card class="module-card" shadow="hover">
                <div class="module-header">
                  <el-icon :size="32" class="module-icon">
                    <component :is="getIcon(item.icon)" />
                  </el-icon>
                  <el-tag v-if="item.is_system" type="warning" size="small">系统</el-tag>
                  <el-tag v-else-if="item.is_installed" type="success" size="small">已安装</el-tag>
                  <el-tag v-else type="info" size="small">待安装</el-tag>
                </div>
                <h3 class="module-name">{{ item.name }}</h3>
                <p class="module-desc">{{ item.description }}</p>
                <div class="module-meta">
                  <span>v{{ item.version }}</span>
                  <span>{{ item.author }}</span>
                </div>
                <div class="module-actions">
                  <el-button v-if="item.is_system" type="info" size="small" disabled>不可卸载</el-button>
                  <template v-else-if="item.is_installed">
                    <el-button type="danger" size="small" @click="handleUninstall(item)" :disabled="!canUninstall(item.code)" v-permission="'module:uninstall'">
                      卸载
                    </el-button>
                  </template>
                  <template v-else>
                    <el-button type="primary" size="small" @click="handleInstall(item)" :disabled="!canInstall(item.code)" v-permission="'module:install'">
                      安装
                    </el-button>
                  </template>
                </div>
              </el-card>
            </el-col>
          </el-row>
          <el-empty v-if="allList.length === 0" description="暂无模块" />
        </el-tab-pane>

        <el-tab-pane label="已安装模块" name="installed">
          <el-row :gutter="20">
            <el-col v-for="item in installedList" :key="item.id" :span="6" class="module-col">
              <el-card class="module-card" shadow="hover">
                <div class="module-header">
                  <el-icon :size="32" class="module-icon">
                    <component :is="getIcon(item.icon)" />
                  </el-icon>
                  <el-tag v-if="item.is_system" type="warning" size="small">系统</el-tag>
                </div>
                <h3 class="module-name">{{ item.name }}</h3>
                <p class="module-desc">{{ item.description }}</p>
                <div class="module-meta">
                  <span>v{{ item.version }}</span>
                  <span>{{ item.author }}</span>
                </div>
                <div class="module-actions">
                  <el-button v-if="item.is_system" type="info" size="small" disabled>不可卸载</el-button>
                  <el-button v-else type="danger" size="small" @click="handleUninstall(item)" :disabled="!canUninstall(item.code)">
                    卸载
                  </el-button>
                </div>
              </el-card>
            </el-col>
          </el-row>
          <el-empty v-if="installedList.length === 0" description="暂无已安装模块" />
        </el-tab-pane>

        <el-tab-pane label="可用模块" name="available">
          <el-row :gutter="20">
            <el-col v-for="item in availableList" :key="item.id" :span="6" class="module-col">
              <el-card class="module-card" shadow="hover">
                <div class="module-header">
                  <el-icon :size="32" class="module-icon">
                    <component :is="getIcon(item.icon)" />
                  </el-icon>
                  <el-tag v-if="item.is_system" type="warning" size="small">系统</el-tag>
                  <el-tag v-else-if="item.is_installed" type="success" size="small">已安装</el-tag>
                  <el-tag v-else type="info" size="small">待安装</el-tag>
                </div>
                <h3 class="module-name">{{ item.name }}</h3>
                <p class="module-desc">{{ item.description }}</p>
                <div class="module-meta">
                  <span>v{{ item.version }}</span>
                  <span>{{ item.author }}</span>
                </div>
                <div class="module-actions">
                  <el-button v-if="item.is_system" type="info" size="small" disabled>系统模块</el-button>
                  <el-button v-else-if="item.is_installed" type="success" size="small" disabled>已安装</el-button>
                  <el-button v-else type="primary" size="small" @click="handleInstall(item)" :disabled="!canInstall(item.code)">
                    安装
                  </el-button>
                </div>
              </el-card>
            </el-col>
          </el-row>
          <el-empty v-if="availableList.length === 0" description="暂无可用模块" />
        </el-tab-pane>
      </el-tabs>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Monitor, Link, Grid, Document, Folder, Refresh, Goods, Tickets, Setting } from '@element-plus/icons-vue'
import * as ElementPlusIconsVue from '@element-plus/icons-vue'
import request from '@/utils/request'

const activeTab = ref('all')
const installedList = ref<any[]>([])
const availableList = ref<any[]>([])
const allList = ref<any[]>([])

// 模块操作权限
const modulePermissions = ref<Record<string, { can_install: boolean; can_uninstall: boolean }>>({})

const canInstall = (code: string) => {
  const perm = modulePermissions.value[code]
  return perm ? perm.can_install : false
}

const canUninstall = (code: string) => {
  const perm = modulePermissions.value[code]
  return perm ? perm.can_uninstall : false
}

const iconMap: Record<string, any> = {
  'ChatDotRound': Tickets,
  'MessageSquare': Setting,
  'Monitor': Monitor,
  'Link': Link,
  'Grid': Grid,
  'Document': Document,
  'Folder': Folder,
  'PriceTag': Goods,
  'Goods': Goods,
  'Tickets': Tickets,
  'Setting': Setting
}

const getIcon = (iconName?: string) => {
  if (iconName && iconMap[iconName]) {
    return iconMap[iconName]
  }
  if (iconName && ElementPlusIconsVue[iconName as keyof typeof ElementPlusIconsVue]) {
    return ElementPlusIconsVue[iconName as keyof typeof ElementPlusIconsVue]
  }
  return Document
}

const loadAll = async () => {
  try {
    const res = await request.get('/module/all')
    allList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const loadInstalled = async () => {
  try {
    const res = await request.get('/module/list')
    installedList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const loadAvailable = async () => {
  try {
    const res = await request.get('/module/available')
    availableList.value = res.data || []
  } catch (error) {
    console.error(error)
  }
}

const loadPermissions = async () => {
  try {
    const res = await request.get('/module/permissions')
    if (res.code === 0 || res.code === 200) {
      modulePermissions.value = res.data || {}
    }
  } catch (error) {
    console.error(error)
  }
}

const loadAllData = async () => {
  await Promise.all([loadAll(), loadInstalled(), loadAvailable(), loadPermissions()])
}

const handleSync = async () => {
  try {
    await ElMessageBox.confirm('确定要同步模块吗？这将从文件系统读取模块信息到数据库', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'info'
    })
    await request.post('/module/sync')
    ElMessage.success('同步成功')
    loadAllData()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleInstall = async (item: any) => {
  try {
    const msg = item.is_installed
      ? `模块"${item.name}"已经安装过，再次安装将覆盖原有数据，确定要继续吗？`
      : `确定要安装"${item.name}"模块吗？`;
    await ElMessageBox.confirm(msg, item.is_installed ? '警告' : '提示', {
      confirmButtonText: item.is_installed ? '继续安装' : '确定',
      cancelButtonText: '取消',
      type: item.is_installed ? 'warning' : 'info'
    })
    await request.post(`/module/install/${item.code}`)
    
    await request.post('/module/refreshAfterInstall')
    sessionStorage.removeItem('rskycms_menu_tree')
    
    ElMessageBox.alert(
      `模块"${item.name}"安装成功！缓存已清除，请刷新页面查看新添加的菜单。`,
      '安装成功',
      {
        confirmButtonText: '立即刷新',
        type: 'success',
        callback: () => {
          window.location.reload()
        }
      }
    )
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

const handleUninstall = async (item: any) => {
  try {
    await ElMessageBox.confirm(
      `确定要卸载"${item.name}"模块吗？卸载后相关菜单将被删除，数据将被清除！`,
      '卸载确认',
      {
        confirmButtonText: '备份数据库并卸载',
        cancelButtonText: '直接卸载',
        distinguishCancelAndClose: true,
        type: 'warning'
      }
    )
    // 点击"备份数据库并卸载"
    await doUninstall(item.code, false, true)
  } catch (action) {
    if (action === 'cancel') {
      // 点击"直接卸载"
      await doUninstall(item.code, false, false)
    } else if (action !== 'close') {
      console.error(action)
    }
  }
}

const doUninstall = async (code: string, keepData: boolean, backup: boolean) => {
  try {
    await request.post(`/module/uninstall/${code}`, { keepData, backup })

    await request.post('/module/refreshAfterInstall')
    sessionStorage.removeItem('rskycms_menu_tree')

    const msg = backup
      ? `模块卸载成功！数据库已备份，缓存已清除，请刷新页面。`
      : `模块卸载成功！缓存已清除，请刷新页面。`

    ElMessageBox.alert(msg, '卸载成功', {
      confirmButtonText: '立即刷新',
      type: 'success',
      callback: () => {
        window.location.reload()
      }
    })
  } catch (error: any) {
    // request.ts 拦截器已通过 ElMessage.error 显示了后端返回的错误信息
    // 这里不再重复弹窗，仅记录日志
    console.error('卸载失败:', error?.message || error)
  }
}

onMounted(() => {
  loadAllData()
})
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-area {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.card-desc {
  font-size: 12px;
  color: #909399;
}

.module-col {
  margin-bottom: 20px;
}

.module-card {
  height: 100%;
}

.module-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 12px;
}

.module-icon {
  color: #667eea;
}

.module-name {
  margin: 0 0 8px 0;
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.module-desc {
  margin: 0 0 12px 0;
  font-size: 12px;
  color: #909399;
  min-height: 36px;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}

.module-meta {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: #c0c4cc;
  margin-bottom: 12px;
}

.module-actions {
  text-align: right;
}
</style>
