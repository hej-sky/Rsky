/**
 * 内容管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, PaginatedData, ListQueryParams } from '@/types/api'
import type { ContentItem, ContentFormData } from '@/types/content'

export const contentApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<PaginatedData<ContentItem>>>('/content/list', { params }),
  getDetail: (id: number) => request.get<ApiResponse<ContentItem>>(`/content/detail/${id}`),
  add: (data: ContentFormData) => request.post<ApiResponse>('/content/add', data),
  edit: (id: number, data: ContentFormData) => request.post<ApiResponse>(`/content/edit/${id}`, data),
  delete: (id: number) => request.post<ApiResponse>('/content/delete', { id }),
  batchDelete: (ids: number[]) => request.post<ApiResponse>('/content/batch-delete', { ids }),
  batchMoveCategory: (ids: number[], catid: number) => request.post<ApiResponse>('/content/batch-move-category', { ids, catid }),
  batchAddFlag: (ids: number[], flag: string) => request.post<ApiResponse>('/content/batch-add-flag', { ids, flag }),
  batchRemoveFlag: (ids: number[], flag: string) => request.post<ApiResponse>('/content/batch-remove-flag', { ids, flag }),
  getConfig: () => request.get<ApiResponse>('/content/config'),
  saveConfig: (data: Record<string, any>) => request.post<ApiResponse>('/content/config', data),
}
