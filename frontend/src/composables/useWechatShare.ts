import { ref } from 'vue'
import request from '@/utils/request'
import { publicUrl } from '@/utils/publicUrl'

declare global {
  interface Window {
    wx: any
  }
}

interface ShareData {
  title: string
  desc: string
  link: string
  imgUrl: string
}

interface WechatConfig {
  wechat_service_enabled: boolean
  wechat_login_enabled: boolean
  wechat_web_auth_enabled: boolean
  wechat_auth_scope: string
}

const MAX_RETRY = 2
const RETRY_DELAY = 3000
const SIGNATURE_REFRESH_INTERVAL = 7000 * 1000

let initialized = false
let initPromise: Promise<boolean> | null = null
let jssdkLoaded = false
let jssdkScriptElement: HTMLScriptElement | null = null
let signatureRefreshTimer: ReturnType<typeof setInterval> | null = null
let retryCount = 0

/**
 * 微信 JSSDK 签名绑定的"入口 URL"。
 *
 * 关键约束：微信 JSSDK 校验签名时使用的是**用户首次进入页面时浏览器地址栏的真实 URL**，
 * SPA 内部 history.pushState 切换的路由不会更新微信端记录的 URL。
 * 因此 wx.config(url) 必须始终用"入口 URL"才能与微信的签名匹配。
 *
 * 修复 P0 #4：原代码用 window.location.href，SPA 切路由后签名校验必失败，导致分享无效。
 */
let entryUrl = ''

function recordEntryUrl() {
  if (entryUrl) return
  // 剥掉 hash 片段（# 之后的内容不会发到服务器，签名也不应包含）
  entryUrl = window.location.href.split('#')[0]
  console.log('[WechatShare] 记录入口 URL:', entryUrl)
}

const jssdkReady = ref(false)
const wechatEnabled = ref(false)
const wechatConfig = ref<WechatConfig | null>(null)
const customShareData = ref<Partial<ShareData> | null>(null)

function isWechatBrowser(): boolean {
  const ua = navigator.userAgent.toLowerCase()
  return ua.indexOf('micromessenger') !== -1
}

function loadJssdkScript(): Promise<void> {
  return new Promise((resolve, reject) => {
    if (jssdkLoaded && typeof window.wx !== 'undefined') {
      resolve()
      return
    }

    if (jssdkScriptElement && jssdkScriptElement.parentNode) {
      jssdkScriptElement.parentNode.removeChild(jssdkScriptElement)
      jssdkScriptElement = null
    }

    const script = document.createElement('script')
    script.src = 'https://res.wx.qq.com/open/js/jweixin-1.6.0.js'
    script.onload = () => {
      jssdkLoaded = true
      resolve()
    }
    script.onerror = () => {
      jssdkScriptElement = null
      reject(new Error('微信JSSDK脚本加载失败'))
    }
    document.head.appendChild(script)
    jssdkScriptElement = script
  })
}

async function fetchWechatConfig(): Promise<WechatConfig | null> {
  try {
    const res = await request.get('/wechat/config')
    if (res.data) {
      wechatConfig.value = res.data
      wechatEnabled.value = !!res.data.wechat_service_enabled
      return res.data
    }
  } catch (error) {
    console.error('[WechatShare] 获取微信配置失败:', error)
    wechatEnabled.value = false
  }
  return null
}

async function refreshJssdkConfig(): Promise<boolean> {
  if (typeof window.wx === 'undefined') return false

  // 修复 P0 #4：始终用 entryUrl 而不是 window.location.href，
  // 避免 SPA 切路由后签名 URL 与微信记录不一致导致 invalid signature。
  recordEntryUrl()

  try {
    const res = await request.get('/wechat/jssdk-config', {
      params: { url: entryUrl }
    })

    if (res.data) {
      const cfg = res.data
      cfg.debug = false

      window.wx.config(cfg)

      // 修复 P2 #7：wx.error 自动重试一次，
      // 应对瞬时网络问题或 access_token 刚失效导致的 invalid signature
      return new Promise((resolve) => {
        let configRetried = false
        window.wx.ready(() => {
          jssdkReady.value = true
          resolve(true)
        })
        window.wx.error((err: any) => {
          console.error('[WechatShare] JSSDK签名验证失败:', err)
          if (!configRetried) {
            configRetried = true
            console.log('[WechatShare] 第一次签名失败，1s 后重试...')
            setTimeout(() => {
              // 重试时直接复用本函数，URL/逻辑不变
              refreshJssdkConfig()
                .then((success) => resolve(success))
                .catch(() => resolve(false))
            }, 1000)
            return
          }
          jssdkReady.value = false
          resolve(false)
        })
      })
    }
  } catch (error) {
    console.error('[WechatShare] 刷新JSSDK配置失败:', error)
    jssdkReady.value = false
  }
  return false
}

async function initJssdk(): Promise<boolean> {
  if (!isWechatBrowser() || !wechatEnabled.value) return false

  try {
    await loadJssdkScript()
  } catch (error) {
    console.error('[WechatShare] JSSDK脚本加载失败:', error)
    if (retryCount < MAX_RETRY) {
      retryCount++
      console.log(`[WechatShare] 第${retryCount}次重试加载JSSDK...`)
      await new Promise(r => setTimeout(r, RETRY_DELAY))
      return initJssdk()
    }
    return false
  }

  retryCount = 0

  const success = await refreshJssdkConfig()
  if (success) {
    startSignatureRefresh()
  } else if (retryCount < MAX_RETRY) {
    retryCount++
    console.log(`[WechatShare] 第${retryCount}次重试初始化JSSDK...`)
    await new Promise(r => setTimeout(r, RETRY_DELAY))
    return initJssdk()
  }

  return success
}

function startSignatureRefresh() {
  stopSignatureRefresh()
  signatureRefreshTimer = setInterval(async () => {
    if (!jssdkReady.value) return
    console.log('[WechatShare] 定时刷新JSSDK签名...')
    const success = await refreshJssdkConfig()
    if (success) {
      configureShare()
    }
  }, SIGNATURE_REFRESH_INTERVAL)
}

function stopSignatureRefresh() {
  if (signatureRefreshTimer) {
    clearInterval(signatureRefreshTimer)
    signatureRefreshTimer = null
  }
}

function getDefaultShareData(): ShareData {
  return {
    title: document.title || '',
    desc: '',
    link: window.location.href,
    // 默认分享缩略图：地址由环境变量决定（不写死域名端口），路径带上前台 basePath 之外的静态目录
    imgUrl: publicUrl('/static/images/share-default.png')
  }
}

function configureShare(shareData?: Partial<ShareData>) {
  if (!jssdkReady.value || typeof window.wx === 'undefined') return

  try {
    const defaults = getDefaultShareData()
    const data = { ...defaults, ...customShareData.value, ...shareData }

    window.wx.updateAppMessageShareData({
      title: data.title,
      desc: data.desc,
      link: data.link,
      imgUrl: data.imgUrl,
      success: () => {},
      cancel: () => {}
    })

    window.wx.updateTimelineShareData({
      title: data.title,
      link: data.link,
      imgUrl: data.imgUrl,
      success: () => {},
      cancel: () => {}
    })
  } catch (error) {
    console.error('[WechatShare] 配置分享数据失败:', error)
  }
}

async function init(): Promise<boolean> {
  if (initPromise) return initPromise

  initPromise = _doInit()
  return initPromise
}

async function _doInit(): Promise<boolean> {
  if (initialized && jssdkReady.value) return true

  if (!isWechatBrowser()) {
    initialized = true
    return false
  }

  const config = await fetchWechatConfig()
  if (!config || !wechatEnabled.value) {
    initialized = true
    return false
  }

  const ready = await initJssdk()
  initialized = true

  if (ready) {
    configureShare()
  }

  return ready
}

function reinit(): Promise<boolean> {
  initialized = false
  initPromise = null
  retryCount = 0
  return init()
}

function setShareData(data: Partial<ShareData>) {
  customShareData.value = data
  configureShare(data)
}

function resetShareData() {
  customShareData.value = null
  configureShare()
}

function onRouteChange() {
  if (!jssdkReady.value) return

  setTimeout(async () => {
    // 修复 P0 #4：使用 entryUrl 而非 currentUrl，签名 URL 必须与微信记录一致
    recordEntryUrl()
    // 修复 P1 #5：路由切换时清空 customShareData，
    // 避免上一个页面（首页）设置的标题/描述/链接泄漏到当前页
    customShareData.value = null
    try {
      const res = await request.get('/wechat/jssdk-config', {
        params: { url: entryUrl }
      })
      if (res.data) {
        const cfg = res.data
        cfg.debug = false
        window.wx.config(cfg)

        // 修复 P2 #7：路由切换后 wx.error 自动重试一次，
        // 避免一次签名失败导致整个会话期间分享失效
        let configRetried = false
        window.wx.ready(() => {
          jssdkReady.value = true
          configureShare()
        })

        window.wx.error((err: any) => {
          console.error('[WechatShare] 路由切换后JSSDK签名验证失败:', err)
          if (!configRetried) {
            configRetried = true
            console.log('[WechatShare] 路由切换后重试一次 wx.config...')
            setTimeout(() => refreshJssdkConfig().then(() => configureShare()), 1000)
            return
          }
          jssdkReady.value = false
        })
      }
    } catch (error) {
      console.error('[WechatShare] 路由切换后刷新签名失败:', error)
      configureShare()
    }
  }, 300)
}

function destroy() {
  stopSignatureRefresh()
  initialized = false
  initPromise = null
  jssdkReady.value = false
  customShareData.value = null
  retryCount = 0
  // 修复 P0 #4：destroy 时清空 entryUrl，
  // 下次 init() 会重新记录新的入口 URL
  entryUrl = ''
}

export function useWechatShare() {
  return {
    jssdkReady,
    wechatEnabled,
    init,
    reinit,
    configureShare,
    setShareData,
    resetShareData,
    onRouteChange,
    isWechatBrowser,
    destroy
  }
}
