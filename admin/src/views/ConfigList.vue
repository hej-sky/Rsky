<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">系统配置</span>
            <span class="card-desc">管理系统全局配置参数</span>
          </div>
          <el-button type="primary" @click="handleSave" v-permission="'config:save'">
            <el-icon><Check /></el-icon>保存配置
          </el-button>
        </div>
      </template>
      <el-tabs v-model="activeTab" type="border-card">
        <!-- ============== 基本设置 ============== -->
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

        <!-- ============== 上传设置 ============== -->
        <el-tab-pane label="上传设置" name="upload">
          <el-form :model="form" label-width="160px" class="config-form">
            <!-- 通用：存储驱动选择 -->
            <el-form-item label="存储驱动" prop="upload_type">
              <el-radio-group v-model="form.upload_type">
                <el-radio value="local">本地存储</el-radio>
                <el-radio value="oss">阿里云 OSS</el-radio>
                <el-radio value="cos">腾讯云 COS</el-radio>
                <el-radio value="qiniu">七牛云</el-radio>
                <el-radio value="s3">标准 S3 / 飞牛</el-radio>
              </el-radio-group>
              <div class="form-tip">
                <el-text size="small" type="info">
                  切换驱动后，**保存配置**才会生效。保存前上传接口会继续走当前驱动。
                </el-text>
              </div>
            </el-form-item>

            <!-- 通用：大小/类型限制 -->
            <el-form-item label="最大文件大小(MB)">
              <el-input-number v-model="form.upload_max_size" :min="1" :max="100" style="width: 200px" />
            </el-form-item>
            <el-form-item label="允许的文件类型">
              <el-input v-model="form.upload_allow_ext" placeholder="如：jpg,jpeg,png,gif,bmp,webp" />
            </el-form-item>

            <!-- ============== S3 协议面板（OSS / COS / S3）============== -->
            <template v-if="showS3Panel">
              <el-divider content-position="left">
                {{ s3PanelTitle }}
              </el-divider>

              <el-form-item label="AccessKey">
                <el-input v-model="form.storage_access_key" placeholder="访问密钥 ID" clearable />
              </el-form-item>

              <el-form-item label="SecretKey">
                <el-input
                  v-model="form.storage_secret_key"
                  :type="showS3Secret ? 'text' : 'password'"
                  placeholder="访问密钥 Secret"
                  clearable
                >
                  <template #append>
                    <el-button @click="showS3Secret = !showS3Secret">
                      {{ showS3Secret ? '隐藏' : '显示' }}
                    </el-button>
                  </template>
                </el-input>
              </el-form-item>

              <el-form-item label="Endpoint">
                <el-input
                  v-model="form.storage_endpoint"
                  placeholder="如 https://oss-cn-hangzhou.aliyuncs.com"
                  clearable
                />
                <div class="form-tip">
                  <el-text size="small" type="info">
                    阿里/腾讯/飞牛 必填，标准 AWS S3 留空（SDK 会自动按 region 解析）。
                  </el-text>
                </div>
              </el-form-item>

              <el-form-item label="Region">
                <el-input v-model="form.storage_region" placeholder="如 cn-hangzhou（标准 AWS 必填）" clearable />
              </el-form-item>

              <el-form-item label="Bucket" prop="storage_bucket">
                <el-input v-model="form.storage_bucket" placeholder="存储桶名称" clearable />
              </el-form-item>

              <el-form-item label="访问域名(CDN)">
                <el-input
                  v-model="form.storage_cdn_domain"
                  placeholder="选填，如 https://cdn.example.com"
                  clearable
                />
                <div class="form-tip">
                  <el-text size="small" type="info">
                    配置后，URL 优先使用此域名；留空时用 endpoint + bucket + key 拼出。
                  </el-text>
                </div>
              </el-form-item>

              <el-form-item label="路径前缀">
                <el-input
                  v-model="form.storage_prefix"
                  placeholder="如 images/，留空默认 images/"
                  clearable
                />
              </el-form-item>
            </template>

            <!-- ============== 七牛云面板 ============== -->
            <template v-if="showQiniuPanel">
              <el-divider content-position="left">七牛云</el-divider>

              <el-form-item label="AccessKey">
                <el-input v-model="form.qiniu_access_key" placeholder="七牛 AccessKey" clearable />
              </el-form-item>

              <el-form-item label="SecretKey">
                <el-input
                  v-model="form.qiniu_secret_key"
                  :type="showQiniuSecret ? 'text' : 'password'"
                  placeholder="七牛 SecretKey"
                  clearable
                >
                  <template #append>
                    <el-button @click="showQiniuSecret = !showQiniuSecret">
                      {{ showQiniuSecret ? '隐藏' : '显示' }}
                    </el-button>
                  </template>
                </el-input>
              </el-form-item>

              <el-form-item label="存储桶" prop="qiniu_bucket">
                <el-input v-model="form.qiniu_bucket" placeholder="七牛存储桶名称" clearable />
              </el-form-item>

              <el-form-item label="存储区域" prop="qiniu_region">
                <el-select v-model="form.qiniu_region" placeholder="请选择区域" style="width: 320px">
                  <el-option
                    v-for="opt in qiniuRegionOptions"
                    :key="opt.value"
                    :label="opt.label"
                    :value="opt.value"
                  />
                </el-select>
                <div class="form-tip">
                  <el-text size="small" type="info">
                    区域对应七牛上传入口域名，错了会 401。
                  </el-text>
                </div>
              </el-form-item>

              <el-form-item label="访问域名(CDN)" prop="qiniu_cdn_domain">
                <el-input
                  v-model="form.qiniu_cdn_domain"
                  placeholder="必填，如 http://cdn.example.com（七牛空间绑定的加速域名）"
                  clearable
                />
                <div class="form-tip">
                  <el-text size="small" type="warning">
                    七牛**必须**配置 CDN 域名，否则无法生成可访问的 URL。
                  </el-text>
                </div>
              </el-form-item>

              <el-form-item label="路径前缀">
                <el-input
                  v-model="form.qiniu_prefix"
                  placeholder="如 images/，留空默认 images/"
                  clearable
                />
              </el-form-item>
            </template>

            <!-- ============== 本地面板提示 ============== -->
            <template v-if="form.upload_type === 'local'">
              <el-divider content-position="left">本地存储</el-divider>
              <el-alert
                type="info"
                :closable="false"
                title="本地存储无需额外配置，文件写入 public/storage 目录，通过 /storage/xxx 访问"
              />
            </template>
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
                placeholder="如 https://www.example.com；留空时使用环境变量 APP_URL 或当前请求域名"
                clearable
              />
              <div class="form-tip">
                <el-text size="small" type="info">
                  这是所有模块默认共享的前台站点域名。优先级：<b>模块级覆盖</b> &gt; <b>本项（全局）</b> &gt; <b>环境变量 APP_URL</b> &gt; <b>当前请求域名</b>。
                </el-text>
              </div>
            </el-form-item>
            <el-form-item label="环境变量基址">
              <el-input
                :value="autoDetectedDomain"
                disabled
                placeholder="由 VITE_PUBLIC_ORIGIN（开发期回退 VITE_PROXY_TARGET）决定"
              />
              <div class="form-tip">
                <el-text size="small" type="info">
                  构建期环境变量提供的公开访问基址；生产同源部署时为空（即根相对路径）。全局域名留空时，后端使用 backend/.env 的 APP_URL。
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
                  后端实际使用的域名 = 模块 module.json 覆盖值 &gt; 本项全局值 &gt; APP_URL 环境变量 &gt; 当前请求域名。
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
 * 2. 上传设置：存储驱动 + 大小/类型限制 + 各驱动独立配置面板
 *    - 本地：占位提示
 *    - 阿里 OSS / 腾讯 COS / 标准 S3：共用 S3 协议面板
 *    - 七牛云：独立面板（含区域下拉、CDN 域名必填）
 * 3. 前端访问：全局 frontend_domain，模块配置页留空时使用
 *
 * 所有配置项统一通过 /config/save 写入（group=cms），通过 /config/list 加载。
 * 后端密钥字段以明文存储（仅依赖管理后台登录鉴权），前端可点击「显示」按钮查看。
 */
import { ref, reactive, computed, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { Check } from '@element-plus/icons-vue'
import request from '@/utils/request'
import { PUBLIC_ORIGIN } from '@/utils/publicUrl'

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
  // S3 协议（OSS / COS / 标准 S3 共用）
  storage_access_key: '',
  storage_secret_key: '',
  storage_endpoint: '',
  storage_region: '',
  storage_bucket: '',
  storage_cdn_domain: '',
  storage_prefix: 'images/',
  // 七牛云
  qiniu_access_key: '',
  qiniu_secret_key: '',
  qiniu_bucket: '',
  qiniu_region: 'z0',
  qiniu_cdn_domain: '',
  qiniu_prefix: 'images/',
  // 前端访问
  frontend_domain: ''
})

// 是否显示各驱动配置面板
const showS3Panel = computed(() =>
  form.upload_type === 'oss' ||
  form.upload_type === 'cos' ||
  form.upload_type === 's3'
)

const showQiniuPanel = computed(() => form.upload_type === 'qiniu')

// S3 协议面板标题（根据 driver 动态变化）
const s3PanelTitle = computed(() => {
  switch (form.upload_type) {
    case 'oss': return '阿里云 OSS（S3 协议）'
    case 'cos': return '腾讯云 COS（S3 协议）'
    case 's3':  return '标准 S3 / 飞牛 fnOS'
    default:    return ''
  }
})

// 敏感字段显示/隐藏开关（默认隐藏）
const showS3Secret = ref(false)
const showQiniuSecret = ref(false)

// 七牛区域选项（5 个区域，完整列出方便配置时选择）
const qiniuRegionOptions = [
  { label: '华东 (z0)',          value: 'z0'  },
  { label: '华北 (z1)',          value: 'z1'  },
  { label: '华南 (z2)',          value: 'z2'  },
  { label: '北美 (na0)',         value: 'na0' },
  { label: '东南亚 (as0)',       value: 'as0' },
]

// 环境变量提供的公开访问基址（VITE_PUBLIC_ORIGIN；开发期回退 VITE_PROXY_TARGET），代码内不写死域名端口
const autoDetectedDomain = computed(() => PUBLIC_ORIGIN)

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
  max-width: 800px;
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
