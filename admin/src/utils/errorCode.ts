/**
 * 业务错误码常量
 */

export const HttpStatus = {
  UNAUTHORIZED: 401,
  FORBIDDEN: 403,
  NOT_FOUND: 404,
  SERVER_ERROR: 500,
} as const

export const ErrorType = {
  WECHAT_SERVICE_DISABLED: 'wechat_service_disabled',
  WECHAT_CONFIG_MISSING: 'wechat_config_missing',
} as const

export const REQUEST_TIMEOUT = 10000
