<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">系统配置</span>
            <span class="card-desc">管理系统全局配置参数</span>
          </div>
          <el-button type="primary" @click="handleSave">
            <el-icon><Check /></el-icon>保存配置
          </el-button>
        </div>
      </template>
      <el-tabs v-model="activeTab" type="border-card">
        <el-tab-pane label="基本设置" name="basic">
          <el-form :model="form" label-width="140px" class="config-form">
            <el-form-item label="站点名称">
              <el-input v-model="form.site_name" placeholder="请输入站点名称" />
            </el-form-item>
            <el-form-item label="站点描述">
              <el-input v-model="form.site_description" type="textarea" :rows="3" placeholder="请输入站点描述" />
            </el-form-item>
            <el-form-item label="站点关键词">
              <el-input v-model="form.site_keywords" placeholder="请输入站点关键词，多个用逗号分隔" />
            </el-form-item>
            <el-form-item label="管理员邮箱">
              <el-input v-model="form.admin_email" placeholder="请输入管理员邮箱" />
            </el-form-item>
            <el-form-item label="备案号">
              <el-input v-model="form.icp" placeholder="请输入ICP备案号" />
            </el-form-item>
            <el-form-item label="版权信息">
              <el-input v-model="form.site_copyright" placeholder="请输入版权信息" />
            </el-form-item>
          </el-form>
        </el-tab-pane>
        <el-tab-pane label="上传设置" name="upload">
          <el-form :model="form" label-width="140px" class="config-form">
            <el-form-item label="上传方式">
              <el-radio-group v-model="form.upload_type">
                <el-radio value="local">本地存储</el-radio>
                <el-radio value="oss">阿里云OSS</el-radio>
                <el-radio value="cos">腾讯云COS</el-radio>
              </el-radio-group>
            </el-form-item>
            <el-form-item label="最大文件大小(MB)">
              <el-input-number v-model="form.upload_max_size" :min="1" :max="100" style="width: 200px" />
            </el-form-item>
            <el-form-item label="允许的文件类型">
              <el-input v-model="form.upload_allow_ext" placeholder="如：jpg,png,gif,pdf,doc" />
            </el-form-item>
          </el-form>
        </el-tab-pane>
        <!--
          前端访问设置 tab
          存放全局 frontend_domain，模块配置页「前端域名」输入框留空时会自动使用此值。
          解析逻辑见后端 app\library\FrontendDomain::resolve()。
        -->
        <el-tab-pane label="前端访问" name="frontend">
          <el-form :model="form" label-width="180px" class="config-form">
            <el-form-item label="全局前端域名">
              <el-input
                v-model="form.frontend_domain"
                placeholder="如 https://www.example.com；留空时由请求头 Origin/Referer 自动推断"
                clearable
              />
              <div class="form-tip">
                <el-text size="small" type="info">
                  这是所有模块默认共享的前台站点域名。优先级：<b>模块级覆盖</b> &gt; <b>本项（全局）</b> &gt; <b>请求头 Origin/Referer 推断</b>。
                </el-text>
              </div>
            </el-form-item>
            <el-form-item label="自动推断结果">
              <el-input
                :value="autoDetectedDomain"
                disabled
                placeholder="从当前请求头 Origin/Referer 推断（仅预览）"
              />
              <div class="form-tip">
                <el-text size="small" type="info">
                  本字段根据当前浏览器的请求头实时计算，仅供排查「不配置也能跑通」的场景使用。
                </el-text>
              </div>
            </el-form-item>
            <el-form-item label="最终生效值">
              <el-input
                :value="effectiveDomain"
                disabled
                placeholder="合并优先级后的最终值"
              />
              <div class="form-tip">
                <el-text size="small" type="info">
                  后端实际使用的域名 = 模块 module.json 覆盖值 &gt; 本项全局值 &gt; 推断值。
                </el-text>
              </div>
            </el-form-item>
          </el-form>
        </el-tab-pane>
      </el-tabs>
    </el-card>
  </div>
</template>

<script setup lang="ts">
/**
 * 系统配置页面
 *
 * 提供 3 个 tab：
 * 1. 基本设置：站点名称/描述/关键词/邮箱/备案号/版权
 * 2. 上传设置：上传方式、最大文件大小、允许的文件类型
 * 3. 前端访问：全局 frontend_domain，模块配置页留空时使用
 *
 * 所有配置项统一通过 /config/save 写入（group=cms），通过 /config/list 加载。
 */
import { ref, reactive, computed, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { Check } from '@element-plus/icons-vue'
import request from '@/utils/request'

const activeTab = ref('basic')

// 表单状态：合并三个 tab 的字段，统一提交
const form = reactive({
  // 基本设置
  site_name: '',
  site_description: '',
  site_keywords: '',
  admin_email: '',
  icp: '',
  site_copyright: '',
  // 上传设置
  upload_type: 'local',
  upload_max_size: 10,
  upload_allow_ext: '',
  // 前端访问
  frontend_domain: ''
})

// 从当前浏览器请求推断的前端域名（仅用于预览，不持久化）
// 实现思路：发送一次无意义的请求，让后端从 Origin 头解析并通过 response 返回；
// 但当前后端没有专门提供该接口，这里用一个轻量探针：分享链接接口的兜底行为是
// 透传当前 host，因此可以用 /share-url 触发一次请求来观察后端实际取到的 host。
// 简单起见，我们直接读取 window.location.origin 作为「本地推断值」展示。
const autoDetectedDomain = computed(() => {
  if (typeof window === 'undefined') return ''
  return window.location.origin
})

// 合并优先级后的最终生效值预览
const effectiveDomain = computed(() => {
  const global = (form.frontend_domain || '').trim()
  if (global !== '') return global
  return autoDetectedDomain.value
})

const loadData = async () => {
  try {
    const res = await request.get('/config/list')
    if (res.data && Array.isArray(res.data)) {
      res.data.forEach((config: any) => {
        if (config.key in form) {
          let value = config.value
          // 数字类型字段需要转换
          if (config.key === 'upload_max_size') {
            value = parseInt(value) || 10
          }
          ;(form as any)[config.key] = value
        }
      })
    }
  } catch (error) {
    console.error(error)
  }
}

const handleSave = async () => {
  try {
    const configsArray = Object.keys(form).map(key => ({
      key: key,
      value: String((form as any)[key] ?? '')
    }))
    const configData = {
      group: 'cms',
      configs: configsArray
    }
    await request.post('/config/save', configData)
    ElMessage.success('保存成功')
  } catch (error) {
    console.error(error)
  }
}

onMounted(() => {
  loadData()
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

.config-form {
  max-width: 700px;
  padding: 20px 0;
}

/* 表单项下的辅助说明文字 */
.form-tip {
  margin-top: 6px;
  line-height: 1.5;
}

:deep(.el-tabs--border-card) {
  border: none;
  box-shadow: none;
}

:deep(.el-tabs--border-card > .el-tabs__header) {
  background: #f8f9fb;
  border-bottom: 1px solid #e4e7ed;
}

:deep(.el-tabs--border-card > .el-tabs__header .el-tabs__item) {
  font-weight: 500;
}
</style>
