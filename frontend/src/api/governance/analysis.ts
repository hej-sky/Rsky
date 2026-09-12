import request from '@/utils/request'

/**
 * 规范分析 API
 */

/**
 * 执行规范分析
 */
export function analyzeStandards(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/analyze',
    method: 'post',
    data
  })
}

/**
 * 获取差距清单
 */
export function getGaps(params: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/gaps',
    method: 'get',
    params
  })
}

/**
 * 保存差距清单
 */
export function saveGaps(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/gaps/save',
    method: 'post',
    data
  })
}

/**
 * 同步技能文件
 */
export function syncSkills(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/sync-skills',
    method: 'post',
    data
  })
}

/**
 * 获取同步报告
 */
export function getSyncReport(reportId: number) {
  return request({
    url: '/api/admin/v1/governance/standards/sync-report',
    method: 'get',
    params: { report_id: reportId }
  })
}

/**
 * 校验文档
 */
export function validateDocs() {
  return request({
    url: '/api/admin/v1/governance/standards/validate-docs',
    method: 'post'
  })
}

/**
 * 获取校验报告
 */
export function getValidationReport(reportId: number) {
  return request({
    url: '/api/admin/v1/governance/standards/validation-report',
    method: 'get',
    params: { report_id: reportId }
  })
}