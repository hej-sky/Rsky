/**
 * 权限管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, PaginatedData, ListQueryParams } from '@/types/api'
import type { AccessConfig, AccessCheckResult, UserGroupInfo, UserInfo } from '@/types/access'

export const accessApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<PaginatedData<AccessConfig>>>('/access/list', { params }),
  get: (contentType: string, targetId: number, targetType = 'content') => request.get<ApiResponse<AccessConfig>>(`/access/${contentType}/${targetId}/${targetType}`),
  save: (data: Partial<AccessConfig>) => request.post<ApiResponse>('/access/save', data),
  batchSet: (data: { content_type: string; target_ids: number[]; target_type: string; access_type: string; access_value?: number[]; allow_guest_preview?: boolean; preview_length?: number }) => request.post<ApiResponse>('/access/batch-set', data),
  delete: (contentType: string, targetId: number, targetType = 'content') => request.post<ApiResponse>(`/access/delete/${contentType}/${targetId}/${targetType}`),
  batchDelete: (ids: number[]) => request.post<ApiResponse>('/access/batch-delete', { ids }),
  checkAccess: (data: { content_type: string; target_id: number; target_type: string; user_id?: number }) => request.post<ApiResponse<AccessCheckResult>>('/access/check-access', data),
  getGroups: () => request.get<ApiResponse<UserGroupInfo[]>>('/access/groups'),
  getUsers: (keyword = '') => request.get<ApiResponse<UserInfo[]>>('/access/users', { params: { keyword } }),
  getStats: () => request.get<ApiResponse<Record<string, number>>>('/access/stats'),
}
