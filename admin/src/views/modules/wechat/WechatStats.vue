<template>
  <div class="wechat-stats-container">
    <!-- 顶部操作栏 -->
    <el-card class="mb-4">
      <el-date-picker
        v-model="dateRange"
        type="daterange"
        range-separator="至"
        start-placeholder="开始日期"
        end-placeholder="结束日期"
        format="YYYY-MM-DD"
        value-format="YYYY-MM-DD"
        :shortcuts="dateShortcuts"
      />
      <el-button type="primary" class="ml-2" @click="queryStats" :loading="loading">查询</el-button>
    </el-card>

    <!-- 统计Tab -->
    <el-card>
      <el-tabs v-model="activeTab" @tab-change="queryStats">
        <!-- 用户增长 -->
        <el-tab-pane label="用户增长" name="userSummary">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="ref_date" label="日期" min-width="160" />
            <el-table-column prop="new_user" label="新增关注" min-width="160" />
            <el-table-column prop="cancel_user" label="取消关注" min-width="160" />
            <el-table-column prop="net_increase" label="净增" min-width="120" />
          </el-table>
        </el-tab-pane>

        <!-- 用户累积 -->
        <el-tab-pane label="用户累积" name="userCumulate">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="ref_date" label="日期" min-width="200" />
            <el-table-column prop="cumulate_user" label="累积用户" min-width="200" />
          </el-table>
        </el-tab-pane>

        <!-- 图文统计 -->
        <el-tab-pane label="图文统计" name="articleSummary">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="title" label="文章标题" min-width="220" show-overflow-tooltip />
            <el-table-column label="发布时间" min-width="170">
              <template #default="{ row }">
                {{ formatPublishTime(row.publish_time) }}
              </template>
            </el-table-column>
            <el-table-column prop="read_count" label="阅读次数" min-width="100" />
            <el-table-column prop="read_user_count" label="阅读人数" min-width="100" />
            <el-table-column prop="share_count" label="分享次数" min-width="100" />
            <el-table-column prop="share_user_count" label="分享人数" min-width="100" />
            <el-table-column prop="favorite_count" label="收藏次数" min-width="100" />
            <el-table-column prop="comment_count" label="评论次数" min-width="100" />
          </el-table>
        </el-tab-pane>

        <!-- 消息概况 -->
        <el-tab-pane label="消息概况" name="upstreamMsg">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="ref_date" label="日期" min-width="200" />
            <el-table-column prop="message_count" label="消息人数" min-width="200" />
            <el-table-column prop="message_total" label="消息条数" min-width="200" />
          </el-table>
        </el-tab-pane>

        <!-- 接口分析 -->
        <el-tab-pane label="接口分析" name="interfaceSummary">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="ref_date" label="日期" min-width="160" />
            <el-table-column prop="callback_count" label="调用次数" min-width="120" />
            <el-table-column prop="fail_count" label="失败次数" min-width="120" />
            <el-table-column prop="total_time_cost" label="总耗时(ms)" min-width="140" />
            <el-table-column prop="max_time_cost" label="最大耗时(ms)" min-width="140" />
          </el-table>
        </el-tab-pane>

        <!-- 分享统计 -->
        <el-tab-pane label="分享统计" name="shareSummary">
          <el-table :data="statsData" v-loading="loading" stripe style="width: 100%">
            <el-table-column prop="title" label="文章标题" min-width="220" show-overflow-tooltip />
            <el-table-column label="发布时间" min-width="170">
              <template #default="{ row }">
                {{ formatPublishTime(row.publish_time) }}
              </template>
            </el-table-column>
            <el-table-column prop="share_user_count" label="分享人数" min-width="100" />
            <el-table-column prop="share_count" label="分享次数" min-width="100" />
            <el-table-column prop="read_user_count" label="阅读人数" min-width="100" />
            <el-table-column prop="read_count" label="阅读次数" min-width="100" />
          </el-table>
        </el-tab-pane>
      </el-tabs>
    </el-card>
  </div>
</template>

<script setup lang="ts">
/**
 * 微信数据统计页面
 */
import { ref, reactive } from 'vue'
import { ElMessage } from 'element-plus'
import dayjs from 'dayjs'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'

const { requireWechatApi } = useWechatConfig()

// 日期选择
const dateRange = ref<[string, string] | null>(null)
const dateShortcuts = [
  {
    text: '最近7天',
    value: () => [dayjs().subtract(7, 'day').format('YYYY-MM-DD'), dayjs().subtract(1, 'day').format('YYYY-MM-DD')]
  },
  {
    text: '最近14天',
    value: () => [dayjs().subtract(14, 'day').format('YYYY-MM-DD'), dayjs().subtract(1, 'day').format('YYYY-MM-DD')]
  }
]

/** 格式化微信返回的发布时间戳（秒） */
const formatPublishTime = (ts: number | string | undefined): string => {
  if (!ts) return '-'
  const num = Number(ts)
  if (Number.isNaN(num) || num <= 0) return '-'
  // 微信返回的是秒级时间戳，dayjs 默认按毫秒解析，需要 * 1000
  return dayjs(num * 1000).format('YYYY-MM-DD HH:mm')
}

// Tab切换
const activeTab = ref('userSummary')
const loading = ref(false)
const statsData = ref<any[]>([])

// 日期范围默认值（微信API限制：end_date不能超过昨天）
const defaultDates = () => [dayjs().subtract(7, 'day').format('YYYY-MM-DD'), dayjs().subtract(1, 'day').format('YYYY-MM-DD')] as [string, string]

/** 查询统计数据 */
const queryStats = async () => {
  const dates = dateRange.value || defaultDates()
  const [begin_date, end_date] = dates

  // 微信数据立方体API限制校验
  const today = dayjs().format('YYYY-MM-DD')
  const yesterday = dayjs().subtract(1, 'day').format('YYYY-MM-DD')
  
  if (end_date > yesterday) {
    ElMessage.warning('微信统计数据的结束日期不能超过昨天')
    return
  }

  const daysDiff = dayjs(end_date).diff(dayjs(begin_date), 'day')
  if (daysDiff > 7) {
    ElMessage.warning('微信统计数据的时间范围不能超过7天')
    return
  }

  requireWechatApi(async () => {
    loading.value = true
    try {
      const params = { begin_date, end_date }
      let res: any
      switch (activeTab.value) {
        case 'userSummary':
          res = await wechatApi.stats.getUserSummary(params)
          break
        case 'userCumulate':
          res = await wechatApi.stats.getUserCumulate(params)
          break
        case 'articleSummary':
          res = await wechatApi.stats.getArticleSummary(params)
          break
        case 'upstreamMsg':
          res = await wechatApi.stats.getUpstreamMsg(params)
          break
        case 'interfaceSummary':
          res = await wechatApi.stats.getInterfaceSummary(params)
          break
        case 'shareSummary':
          res = await wechatApi.stats.getShareSummary(params)
          break
        default:
          res = { data: [] }
      }
      statsData.value = res.data?.list || res.data || []
    } catch (error: any) {
    const msg = error?.message || '查询失败'
    // 微信 API 配额超限的友好提示
    if (/quota|daily.*limit|reach.*max/i.test(msg)) {
      ElMessage.warning('今日微信接口调用次数已达上限，请明天再试或联系公众号管理员调整配额')
    } else {
      ElMessage.error(msg)
    }
  } finally {
    loading.value = false
  }
})
}

// 初始化日期
dateRange.value = defaultDates()
queryStats()
</script>

<style scoped>
.wechat-stats-container { padding: 20px; }
.mb-4 { margin-bottom: 16px; }
.ml-2 { margin-left: 8px; }
</style>
