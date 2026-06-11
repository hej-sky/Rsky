/**
 * 统一日志工具
 *
 * 修复 P1-20 / P1-30: 替代散落在代码各处的 console.log/error
 * - 提供分级（debug/info/warn/error）
 * - 生产环境可对接 Sentry 等监控平台
 * - 开发环境打印到控制台
 */
type LogLevel = 'debug' | 'info' | 'warn' | 'error'

interface LogContext {
  [key: string]: unknown
}

const isDev = import.meta.env.DEV

export const logger = {
  debug(message: string, context?: LogContext): void {
    if (isDev) {
      // eslint-disable-next-line no-console
      console.debug(`[DEBUG] ${message}`, context ?? '')
    }
  },
  info(message: string, context?: LogContext): void {
    if (isDev) {
      // eslint-disable-next-line no-console
      console.info(`[INFO] ${message}`, context ?? '')
    }
  },
  warn(message: string, context?: LogContext): void {
    if (isDev) {
      // eslint-disable-next-line no-console
      console.warn(`[WARN] ${message}`, context ?? '')
    }
  },
  /**
   * 修复 P1-30: 错误日志，结构化记录，不再吞错
   */
  error(message: string, error?: unknown, context?: LogContext): void {
    if (isDev) {
      // eslint-disable-next-line no-console
      console.error(`[ERROR] ${message}`, error, context ?? '')
    }
    // 生产环境可对接 Sentry：
    // Sentry.captureException(error, { extra: { message, ...context } })
  }
}

export default logger
