import request from '@/utils/request'

/**
 * 规范条款 API
 */

/**
 * 获取规范条款列表
 */
export function getStandardList(params: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/list',
    method: 'get',
    params
  })
}

/**
 * 获取规范条款详情
 */
export function getStandardDetail(id: number) {
  return request({
    url: `/api/admin/v1/governance/standards/detail/${id}`,
    method: 'get'
  })
}

/**
 * 添加规范条款
 */
export function addStandard(data: Record<string, any>) {
  return request({
    url: '/api/admin/v1/governance/standards/add',
    method: 'post',
    data
  })
}

/**
 * 编辑规范条款
 */
export function editStandard(id: number, data: Record<string, any>) {
  return request({
    url: `/api/admin/v1/governance/standards/edit/${id}`,
    method: 'post',
    data
  })
}

/**
 * 删除规范条款
 */
export function deleteStandard(id: number) {
  return request({
    url: `/api/admin/v1/governance/standards/delete/${id}`,
    method: 'post'
  })
}

/**
 * 修改规范条款状态
 */
export function updateStandardStatus(id: number, status: number) {
  return request({
    url: `/api/admin/v1/governance/standards/update-status/${id}`,
    method: 'post',
    data: { status }
  })
}

/**
 * 校验条款编号唯一性
 */
export function checkCodeUnique(code: string) {
  return request({
    url: '/api/admin/v1/governance/standards/check-code-unique',
    method: 'get',
    params: { code }
  })
}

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
 * 同步技能文件
 */
export function syncSkills(dryRun: boolean = false) {
  return request({
    url: '/api/admin/v1/governance/standards/sync-skills',
    method: 'post',
    data: { dry_run: dryRun }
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