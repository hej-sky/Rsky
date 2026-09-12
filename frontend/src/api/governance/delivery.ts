import request from '@/utils/request'

/**
 * 质量门禁 API
 */

/**
 * 执行质量门禁检查
 */
export function executeQualityGate(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/delivery/gate',
    method: 'post',
    data
  })
}

/**
 * 获取检查结果
 */
export function getQualityGateResult(params: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/delivery/gate-result',
    method: 'get',
    params
  })
}

/**
 * 保存检查报告
 */
export function saveQualityGateReport(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/delivery/gate/save',
    method: 'post',
    data
  })
}

/**
 * 获取报告列表
 */
export function getReportList(params: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/delivery/reports',
    method: 'get',
    params
  })
}

/**
 * 获取报告详情
 */
export function getReportDetail(id: number) {
  return request({
    url: `/api/admin/v1/governance/delivery/reports/${id}`,
    method: 'get'
  })
}

/**
 * 删除报告
 */
export function deleteReport(id: number) {
  return request({
    url: `/api/admin/v1/governance/delivery/reports/delete/${id}`,
    method: 'post'
  })
}

/**
 * 基线对比
 */
export function compareReport(id: number) {
  return request({
    url: `/api/admin/v1/governance/delivery/reports/${id}/compare`,
    method: 'get'
  })
}

/**
 * 获取质量趋势
 */
export function getQualityTrend() {
  return request({
    url: '/api/admin/v1/governance/delivery/trend',
    method: 'get'
  })
}