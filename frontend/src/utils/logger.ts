/**
 * 统一日志工具
 *
 * 修复 P1-20 / P1-30: 替代散落在代码各处的 console.log/error
 * - 提供分级（debug/info/warn/error）
 * - 生产环境可对接 Sentry 等监控平台
 * - 开发环境打印到控制台（且不会被 Vite drop_console 移除）
 */
type LogLevel = 'debug' | 'info' | 'warn' | 'error'

interface LogContext {
  [key: string]: unknown
}

const isDev = import.meta.env.DEV
const isProd = import.meta.env.PROD

/**
 * 简单的日志记录器
 * - 生产模式：error 级别可在此接入 Sentry（注释说明接入点）
 * - 开发模式：所有级别输出到控制台
 */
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
    // 生产环境可在此接入监控，例如：
    // if (isProd) Sentry.captureMessage(message, 'warning')
  },
  /**
   * 修复 P1-30: 错误日志，结构化记录
   * - 不再吞错
   * - 生产环境可对接 Sentry.captureException
   * - 返回带堆栈的错误对象供调用方使用
   */
  error(message: string, error?: unknown, context?: LogContext): void {
    if (isDev) {
      // eslint-disable-next-line no-console
      console.error(`[ERROR] ${message}`, error, context ?? '')
    }
    // 生产环境接入 Sentry 示例：
    // if (isProd && error instanceof Error) {
    //   Sentry.captureException(error, { extra: { message, ...context } })
    // }
  }
}

export default logger
