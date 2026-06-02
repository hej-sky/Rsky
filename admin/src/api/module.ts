/**
 * 模块管理相关 API
 */
import request from '@/utils/request'
import type { ApiResponse, ListQueryParams } from '@/types/api'

export interface ModuleInfo {
  code: string; name: string; description: string; version: string;
  author: string; icon: string; is_system: number; is_installed: number; status: number; sort: number
}

export const moduleApi = {
  getList: (params: ListQueryParams = {}) => request.get<ApiResponse<ModuleInfo[]>>('/module/list', { params }),
  sync: () => request.post<ApiResponse>('/module/sync'),
  getDetail: (code: string) => request.get<ApiResponse<ModuleInfo>>(`/module/detail/${code}`),
  install: (code: string) => request.post<ApiResponse>(`/module/install/${code}`),
  uninstall: (code: string, keepData = false) => request.post<ApiResponse>(`/module/uninstall/${code}`, { keepData }),
  getConfig: (code: string) => request.get<ApiResponse>(`/module/config/${code}`),
  saveConfig: (code: string, data: Record<string, any>) => request.post<ApiResponse>(`/module/config/${code}`, data),
}
