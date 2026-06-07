<template>
  <div class="page">
    <el-row :gutter="20">
      <!-- 功能1：健康检查 -->
      <el-col :xs="24" :sm="12" :md="12" :lg="12">
        <el-card class="helper-card">
          <template #header>
            <div class="card-header">
              <div class="card-title-area">
                <span class="card-title">健康检查</span>
                <span class="card-desc">检测微信API各项服务状态</span>
              </div>
            </div>
          </template>
          <div class="card-content">
            <el-result
              v-if="healthResult"
              :icon="healthResult.success ? 'success' : 'error'"
              :title="healthResult.success ? '健康状态正常' : '检测到异常'"
            >
              <template #sub-title>
                <el-descriptions :column="1" border size="small" class="health-descriptions">
                  <el-descriptions-item label="配置状态">
                    <el-tag :type="healthResult.configOk ? 'success' : 'danger'" effect="dark" round>
                      {{ healthResult.configOk ? '已配置' : '未配置' }}
                    </el-tag>
                  </el-descriptions-item>
                  <el-descriptions-item label="access_token">
                    <el-tag :type="healthResult.tokenOk ? 'success' : 'warning'" effect="dark" round>
                      {{ healthResult.tokenOk ? '有效' : '无效/过期' }}
                    </el-tag>
                  </el-descriptions-item>
                  <el-descriptions-item label="API配额">
                    <el-tag :type="healthResult.quotaOk ? 'success' : 'warning'" effect="dark" round>
                      {{ healthResult.quotaOk ? '充足' : '已达上限' }}
                    </el-tag>
                  </el-descriptions-item>
                </el-descriptions>
              </template>
            </el-result>
            <el-empty v-else description="点击上方按钮执行检查" :image-size="80" />
          </div>
          <div class="card-footer">
            <el-button type="primary" @click="handleCheckHealth" :loading="healthLoading">
              <el-icon><Monitor /></el-icon>执行检查
            </el-button>
          </div>
        </el-card>
      </el-col>

      <!-- 功能2：清除API配额 -->
      <el-col :xs="24" :sm="12" :md="12" :lg="12">
        <el-card class="helper-card">
          <template #header>
            <div class="card-header">
              <div class="card-title-area">
                <span class="card-title">清除API配额</span>
                <span class="card-desc">清除公众号的API调用次数限制</span>
              </div>
            </div>
          </template>
          <div class="card-content">
            <el-alert
              title="注意：清除配额后，公众号的API调用次数将重新计算。每个自然月可清除一次，请谨慎操作。"
              type="warning"
              :closable="false"
              show-icon
            />
          </div>
          <div class="card-footer">
            <el-button type="warning" @click="handleClearQuota" :loading="clearQuotaLoading">
              <el-icon><Delete /></el-icon>清除配额
            </el-button>
          </div>
        </el-card>
      </el-col>

      <!-- 功能3：获取服务器IP -->
      <el-col :xs="24" :sm="12" :md="12" :lg="12">
        <el-card class="helper-card">
          <template #header>
            <div class="card-header">
              <div class="card-title-area">
                <span class="card-title">获取服务器IP</span>
                <span class="card-desc">用于配置防火墙白名单</span>
              </div>
            </div>
          </template>
          <div class="card-content">
            <div v-if="ipList.length > 0" class="ip-list-area">
              <div class="ip-actions">
                <el-button size="small" @click="handleCopyIps">
                  <el-icon><CopyDocument /></el-icon>一键复制所有IP
                </el-button>
                <span class="ip-count">共 {{ ipList.length }} 个IP</span>
              </div>
              <div class="ip-tags">
                <el-tag
                  v-for="ip in ipList"
                  :key="ip"
                  class="ip-tag"
                  size="small"
                  effect="plain"
                  @click="handleCopyIp(ip)"
                >
                  {{ ip }}
                </el-tag>
              </div>
            </div>
            <el-empty v-else description="点击上方按钮获取IP列表" :image-size="80" />
          </div>
          <div class="card-footer">
            <el-button type="success" @click="handleGetCallbackIp" :loading="getIpLoading">
              <el-icon><List /></el-icon>获取IP列表
            </el-button>
          </div>
        </el-card>
      </el-col>

      <!-- 功能4：长链接转短链接 -->
      <el-col :xs="24" :sm="12" :md="12" :lg="12">
        <el-card class="helper-card">
          <template #header>
            <div class="card-header">
              <div class="card-title-area">
                <span class="card-title">长链接转短链接</span>
                <span class="card-desc">将长URL转换为微信短链接</span>
              </div>
            </div>
          </template>
          <div class="card-content">
            <div class="url-input-area">
              <el-input
                v-model="longUrl"
                placeholder="请输入需要转换的长链接，以 http:// 或 https:// 开头"
                clearable
                type="textarea"
                :rows="3"
              />
            </div>
            <div v-if="shortUrl" class="url-result-area">
              <el-divider content-position="left">转换结果</el-divider>
              <div class="short-url-display">
                <el-input v-model="shortUrl" readonly>
                  <template #append>
                    <el-button @click="handleCopyShortUrl">
                      <el-icon><CopyDocument /></el-icon>复制
                    </el-button>
                  </template>
                </el-input>
              </div>
            </div>
          </div>
          <div class="card-footer">
            <el-button type="primary" @click="handleCreateShortUrl" :loading="createShortUrlLoading" :disabled="!longUrl">
              <el-icon><Link /></el-icon>转换
            </el-button>
          </div>
        </el-card>
      </el-col>
    </el-row>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Monitor, Delete, CopyDocument, List, Link } from '@element-plus/icons-vue'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

// ==================== 健康检查 ====================
/** 健康检查加载状态 */
const healthLoading = ref(false)
/** 健康检查结果 */
const healthResult = ref<any>(null)

/**
 * 执行健康检查
 */
const handleCheckHealth = async () => {
  await requireWechatApi(async () => {
    healthLoading.value = true
    try {
      const res = await wechatApi.helper.checkHealth()
      const data = res.data || {}
      const checks = data.checks || {}
      healthResult.value = {
        success: data.status === 'healthy',
        configOk: checks.config?.status === 'ok',
        tokenOk: checks.access_token?.status === 'ok',
        quotaOk: checks.quota?.status === 'ok',
      }
      if (healthResult.value.success) {
        ElMessage.success('微信API健康检查通过')
      } else {
        ElMessage.warning('微信API存在异常，请检查配置')
      }
    } catch (error: any) {
      ElMessage.error(error.message || '健康检查失败')
    } finally {
      healthLoading.value = false
    }
  })
}

// ==================== 清除API配额 ====================
/** 清除配额加载状态 */
const clearQuotaLoading = ref(false)

/**
 * 清除API配额
 */
const handleClearQuota = async () => {
  await requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm(
        '确定要清除公众号的API调用配额吗？清除后本月无法再次清除。',
        '确认清除配额',
        {
          confirmButtonText: '确定清除',
          cancelButtonText: '取消',
          type: 'warning'
        }
      )
      clearQuotaLoading.value = true
      const res = await wechatApi.helper.clearQuota()
      ElMessage.success(res.message || 'API配额清除成功')
    } catch (error: any) {
      if (error !== 'cancel') {
        ElMessage.error(error.message || '清除配额失败')
      }
    } finally {
      clearQuotaLoading.value = false
    }
  })
}

// ==================== 获取服务器IP ====================
/** 获取IP加载状态 */
const getIpLoading = ref(false)
/** 微信服务器IP列表 */
const ipList = ref<string[]>([])

/**
 * 获取微信服务器IP列表
 */
const handleGetCallbackIp = async () => {
  await requireWechatApi(async () => {
    getIpLoading.value = true
    try {
      const res = await wechatApi.helper.getCallbackIp()
      ipList.value = res.data?.ip_list || []
      if (ipList.value.length > 0) {
        ElMessage.success(`获取到 ${ipList.value.length} 个服务器IP`)
      } else {
        ElMessage.warning('未获取到IP列表')
      }
    } catch (error: any) {
      ElMessage.error(error.message || '获取IP列表失败')
    } finally {
      getIpLoading.value = false
    }
  })
}

/**
 * 复制单个IP
 */
const handleCopyIp = (ip: string) => {
  navigator.clipboard.writeText(ip).then(() => {
    ElMessage.success(`IP ${ip} 已复制到剪贴板`)
  }).catch(() => {
    ElMessage.error('复制失败，请手动复制')
  })
}

/**
 * 一键复制所有IP
 */
const handleCopyIps = () => {
  const ipText = ipList.value.join('\n')
  navigator.clipboard.writeText(ipText).then(() => {
    ElMessage.success('所有IP已复制到剪贴板，可直接粘贴到防火墙配置中')
  }).catch(() => {
    ElMessage.error('复制失败，请手动复制')
  })
}

// ==================== 长链接转短链接 ====================
/** 长链接输入 */
const longUrl = ref('')
/** 转换后的短链接 */
const shortUrl = ref('')
/** 转换加载状态 */
const createShortUrlLoading = ref(false)

/**
 * 执行长链接转短链接
 */
const handleCreateShortUrl = async () => {
  await requireWechatApi(async () => {
    if (!longUrl.value) {
      ElMessage.warning('请输入需要转换的长链接')
      return
    }
    createShortUrlLoading.value = true
    try {
      const res = await wechatApi.helper.createShortUrl({ long_url: longUrl.value })
      shortUrl.value = res.data?.short_url || ''
      if (shortUrl.value) {
        ElMessage.success('长链接转换成功')
      } else {
        ElMessage.warning('转换结果为空')
      }
    } catch (error: any) {
      ElMessage.error(error.message || '长链接转换失败')
    } finally {
      createShortUrlLoading.value = false
    }
  })
}

/**
 * 复制短链接
 */
const handleCopyShortUrl = () => {
  if (!shortUrl.value) {
    ElMessage.warning('没有可复制的短链接')
    return
  }
  navigator.clipboard.writeText(shortUrl.value).then(() => {
    ElMessage.success('短链接已复制到剪贴板')
  }).catch(() => {
    ElMessage.error('复制失败，请手动复制')
  })
}
</script>

<style scoped>
.page {
  width: 100%;
  padding: 16px;
  box-sizing: border-box;
}

.helper-card {
  margin-bottom: 20px;
}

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

.card-content {
  min-height: 120px;
}

.card-footer {
  margin-top: 16px;
  display: flex;
  justify-content: flex-end;
}

/* 健康检查相关 */
.health-descriptions {
  margin-top: 12px;
}

/* IP列表相关 */
.ip-actions {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 12px;
}

.ip-count {
  font-size: 12px;
  color: #909399;
}

.ip-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.ip-tag {
  cursor: pointer;
  font-family: 'Courier New', Courier, monospace;
}

.ip-tag:hover {
  background-color: #ecf5ff;
}

/* 长链接转短链接相关 */
.url-input-area {
  margin-bottom: 12px;
}

.url-result-area {
  margin-top: 16px;
}

.short-url-display {
  margin-top: 8px;
}
</style>
