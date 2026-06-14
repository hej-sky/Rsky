<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">支付配置</span>
            <span class="card-desc">配置订单系统的支付接口参数</span>
          </div>
        </div>
      </template>

      <el-form :model="form" :rules="rules" ref="formRef" label-width="180px" label-position="right">
        <el-divider content-position="left">微信支付配置</el-divider>

        <el-form-item label="启用微信支付" prop="wechat_enabled">
          <el-switch v-model="form.wechat_enabled" />
          <span class="form-tip">关闭后前台将不显示微信支付选项</span>
        </el-form-item>

        <el-form-item label="AppID" prop="wechat_appid">
          <el-input v-model="form.wechat_appid" placeholder="请输入微信公众号/小程序 AppID" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="MchID(商户号)" prop="wechat_mchid">
          <el-input v-model="form.wechat_mchid" placeholder="请输入微信支付商户号" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="API 密钥" prop="wechat_apikey">
          <el-input v-model="form.wechat_apikey" type="password" show-password placeholder="请输入 API 密钥" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="APIv3 密钥" prop="wechat_apiv3_key">
          <el-input v-model="form.wechat_apiv3_key" type="password" show-password placeholder="请输入 APIv3 密钥" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="证书序列号" prop="wechat_serial_no">
          <el-input v-model="form.wechat_serial_no" placeholder="请输入商户证书序列号" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="私钥文件" prop="wechat_private_key">
          <el-input v-model="form.wechat_private_key" type="textarea" :rows="4" placeholder="请粘贴 apiclient_key.pem 私钥内容" style="width: 500px;" />
        </el-form-item>

        <el-form-item label="支付回调地址">
          <el-input :value="notifyUrl" disabled style="width: 500px;" />
          <div class="form-tip">
            <el-text size="small" type="info">
              请在微信商户后台配置支付回调地址,或直接使用: <b>{{ notifyUrl }}</b>
            </el-text>
          </div>
        </el-form-item>

        <el-divider content-position="left">支付宝配置</el-divider>

        <el-form-item label="启用支付宝" prop="alipay_enabled">
          <el-switch v-model="form.alipay_enabled" />
          <span class="form-tip">关闭后前台将不显示支付宝支付选项</span>
        </el-form-item>

        <el-form-item label="AppID" prop="alipay_appid">
          <el-input v-model="form.alipay_appid" placeholder="请输入支付宝应用 AppID" style="width: 400px;" />
        </el-form-item>

        <el-form-item label="应用私钥" prop="alipay_private_key">
          <el-input v-model="form.alipay_private_key" type="password" show-password placeholder="请输入应用私钥" style="width: 500px;" />
        </el-form-item>

        <el-form-item label="支付宝公钥" prop="alipay_public_key">
          <el-input v-model="form.alipay_public_key" type="password" show-password placeholder="请输入支付宝公钥" style="width: 500px;" />
        </el-form-item>

        <el-form-item label="签名类型" prop="alipay_sign_type">
          <el-radio-group v-model="form.alipay_sign_type">
            <el-radio value="RSA2">RSA2(推荐)</el-radio>
            <el-radio value="RSA">RSA</el-radio>
          </el-radio-group>
        </el-form-item>

        <el-divider content-position="left">通用配置</el-divider>

        <el-form-item label="订单超时时间" prop="order_timeout">
          <el-input-number v-model="form.order_timeout" :min="5" :max="1440" style="width: 200px;" />
          <span class="form-tip" style="margin-left: 10px;">分钟,默认 30 分钟</span>
        </el-form-item>

        <el-form-item>
          <el-button type="primary" @click="handleSubmit">保存配置</el-button>
          <el-button @click="handleReset">重置</el-button>
        </el-form-item>
      </el-form>
    </el-card>
  </div>
</template>

<script setup lang="ts">
/**
 * 支付配置页
 * 配置微信支付、支付宝等支付方式的接口参数
 */
import { ref, reactive, computed, onMounted } from 'vue'
import { FormInstance, ElMessage } from 'element-plus'
import request from '@/utils/request'

const formRef = ref<FormInstance>()

// 支付回调地址(直接路由,不走 API 前缀)
const notifyUrl = computed(() => {
  const origin = typeof window !== 'undefined' ? window.location.origin : ''
  return `${origin}/order/index/notify`
})

// 表单数据
const form = reactive({
  wechat_enabled: false,
  wechat_appid: '',
  wechat_mchid: '',
  wechat_apikey: '',
  wechat_apiv3_key: '',
  wechat_serial_no: '',
  wechat_private_key: '',
  alipay_enabled: false,
  alipay_appid: '',
  alipay_private_key: '',
  alipay_public_key: '',
  alipay_sign_type: 'RSA2',
  order_timeout: 30
})

const originalForm = reactive({})

// 校验规则
const rules = {
  wechat_appid: [{ required: true, message: '请输入微信 AppID', trigger: 'blur' }],
  wechat_mchid: [{ required: true, message: '请输入商户号', trigger: 'blur' }],
  wechat_apikey: [{ required: true, message: '请输入 API 密钥', trigger: 'blur' }],
  alipay_appid: [{ required: true, message: '请输入支付宝 AppID', trigger: 'blur' }]
}

// 提交配置
const handleSubmit = async () => {
  if (!formRef.value) return

  formRef.value.validate(async (valid) => {
    if (valid) {
      try {
        await request.post('/orderproduct/savePayConfig', form)
        ElMessage.success('配置保存成功')
        Object.assign(originalForm, form)
      } catch (error) {
        ElMessage.error('保存失败')
      }
    }
  })
}

// 重置表单
const handleReset = () => {
  if (!formRef.value) return
  formRef.value.resetFields()
  Object.assign(form, originalForm)
}

// 加载配置
const loadConfig = async () => {
  try {
    const res = await request.get('/orderproduct/getPayConfig')
    if (res.data) {
      Object.assign(form, res.data)
      Object.assign(originalForm, form)
    }
  } catch (error) {
    console.error('加载配置失败:', error)
  }
}

onMounted(() => {
  loadConfig()
})
</script>

<style scoped>
.page { padding: 20px; }
.card-header { display: flex; justify-content: space-between; align-items: center; }
.card-title-area { display: flex; flex-direction: column; gap: 4px; }
.card-title { font-size: 18px; font-weight: 600; color: #303133; }
.card-desc { font-size: 14px; color: #909399; }

.form-tip {
  margin-top: 6px;
  line-height: 1.5;
}
</style>
