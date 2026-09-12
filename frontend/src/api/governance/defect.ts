import request from '@/utils/request'

/**
 * 缺陷清单 API
 */

/**
 * 获取缺陷清单列表
 */
export function getDefectList(params: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/defects/list',
    method: 'get',
    params
  })
}

/**
 * 获取缺陷详情
 */
export function getDefectDetail(id: number) {
  return request({
    url: `/api/admin/v1/governance/defects/detail/${id}`,
    method: 'get'
  })
}

/**
 * 添加缺陷
 */
export function addDefect(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/defects/add',
    method: 'post',
    data
  })
}

/**
 * 编辑缺陷
 */
export function editDefect(id: number, data: Record<string, any>) {
  return request({
    url: `/api/admin/v1/governance/defects/edit/${id}`,
    method: 'post',
    data
  })
}

/**
 * 删除缺陷
 */
export function deleteDefect(id: number) {
  return request({
    url: `/api/admin/v1/governance/defects/delete/${id}`,
    method: 'post'
  })
}

/**
 * 修改缺陷状态
 */
export function updateDefectStatus(id: number, status: number) {
  return request({
    url: `/api/admin/v1/governance/defects/update-status/${id}`,
    method: 'post',
    data: { status }
  })
}

/**
 * 校验缺陷编号唯一性
 */
export function checkDefectCodeUnique(code: string) {
  return request({
    url: '/api/admin/v1/governance/defects/check-code-unique',
    method: 'get',
    params: { code }
  })
}

/**
 * 执行修复验证
 */
export function verifyDefect(id: number, data: Record<string, any>) {
  return request({
    url: `/api/admin/v1/governance/defects/${id}/verify`,
    method: 'post',
    data
  })
}

/**
 * 获取验证记录
 */
export function getDefectRecords(id: number) {
  return request({
    url: `/api/admin/v1/governance/defects/${id}/records`,
    method: 'get'
  })
}

/**
 * 回退修复
 */
export function rollbackDefect(id: number, reason: string) {
  return request({
    url: `/api/admin/v1/governance/defects/${id}/rollback`,
    method: 'post',
    data: { reason }
  })
}

/**
 * 获取缺陷统计
 */
export function getDefectStats() {
  return request({
    url: '/api/admin/v1/governance/defects/stats',
    method: 'get'
  })
}