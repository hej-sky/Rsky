import { ref } from 'vue'
import request from '@/utils/request'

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

  try {
    const currentUrl = window.location.href.split('#')[0]
    const res = await request.get('/wechat/jssdk-config', {
      params: { url: currentUrl }
    })

    if (res.data) {
      const cfg = res.data
      cfg.debug = false

      window.wx.config(cfg)

      return new Promise((resolve) => {
        window.wx.ready(() => {
          jssdkReady.value = true
          resolve(true)
        })
        window.wx.error((err: any) => {
          console.error('[WechatShare] JSSDK签名验证失败:', err)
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
    imgUrl: window.location.origin + '/static/images/logo.png'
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
    const currentUrl = window.location.href.split('#')[0]
    try {
      const res = await request.get('/wechat/jssdk-config', {
        params: { url: currentUrl }
      })
      if (res.data) {
        const cfg = res.data
        cfg.debug = false
        window.wx.config(cfg)

        window.wx.ready(() => {
          jssdkReady.value = true
          configureShare()
        })

        window.wx.error(() => {
          console.error('[WechatShare] 路由切换后JSSDK签名验证失败')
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
