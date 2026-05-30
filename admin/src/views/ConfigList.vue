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
      </el-tabs>
    </el-card>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { Check } from '@element-plus/icons-vue'
import request from '@/utils/request'

const activeTab = ref('basic')
const form = reactive({
  site_name: '',
  site_description: '',
  site_keywords: '',
  admin_email: '',
  icp: '',
  site_copyright: '',
  upload_type: 'local',
  upload_max_size: 10,
  upload_allow_ext: ''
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
          (form as any)[config.key] = value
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