/**
 * 列表页面组合式函数
 * 
 * 封装列表页的通用逻辑：分页、搜索、加载、删除、批量删除
 */
import { shallowRef, reactive, type Ref } from 'vue'
import request from '@/utils/request'
import { ElMessage, ElMessageBox } from 'element-plus'
import type { ListQueryParams, PaginatedData, ApiResponse } from '@/types/api'

export interface SearchField {
  key: string
  label: string
  type?: 'input' | 'select' | 'date' | 'daterange'
}

export interface UseListPageOptions {
  apiUrl: string
  searchFields?: SearchField[]
  defaultSort?: string
  pageSize?: number
}

export interface UseListPageReturn<T = any> {
  tableData: Ref<T[]>
  total: Ref<number>
  loading: Ref<boolean>
  moduleUninstalled: Ref<boolean>
  queryForm: Record<string, any>
  loadData: () => Promise<void>
  resetFilter: () => void
  handleDelete: (row: T, idField?: string) => Promise<void>
  handleBatchDelete: (ids: number[], idField?: string) => Promise<void>
  handleSizeChange: (size: number) => void
  handleCurrentChange: (page: number) => void
}

export function useListPage<T = any>(options: UseListPageOptions): UseListPageReturn<T> {
  const { apiUrl, defaultSort, pageSize = 10 } = options

  const tableData = shallowRef<T[]>([])
  const total = shallowRef(0)
  const loading = shallowRef(false)
  const moduleUninstalled = shallowRef(false)

  const queryForm = reactive<ListQueryParams>({
    page: 1,
    limit: pageSize,
    keyword: '',
    ...(defaultSort ? { sort: defaultSort } : {}),
  })

  const initialQueryForm = { ...queryForm }

  /**
   * 加载数据
   */
  async function loadData(): Promise<void> {
    loading.value = true
    moduleUninstalled.value = false
    try {
      const params: Record<string, any> = { page: queryForm.page, limit: queryForm.limit }
      if (queryForm.keyword) params.keyword = queryForm.keyword
      for (const key of Object.keys(queryForm)) {
        if (key !== 'page' && key !== 'limit' && key !== 'keyword' && queryForm[key] !== '' && queryForm[key] !== undefined && queryForm[key] !== null) {
          params[key] = queryForm[key]
        }
      }
      const res = await request({ url: apiUrl, method: 'GET', params }) as ApiResponse<PaginatedData<T> | { module?: string }>
      if (res.code === 403 && (res.data as { module?: string })?.module) {
        moduleUninstalled.value = true
        tableData.value = []
        total.value = 0
        return
      }
      if (res.code === 200 || res.code === 0) {
        const data = res.data as PaginatedData<T>
        tableData.value = data?.list || []
        total.value = data?.total || 0
        queryForm.page = data?.page || queryForm.page
        queryForm.limit = data?.limit || queryForm.limit
      }
    } catch {
      tableData.value = []
      total.value = 0
    } finally {
      loading.value = false
    }
  }

  /**
   * 重置筛选条件
   */
  function resetFilter() {
    Object.assign(queryForm, { ...initialQueryForm, page: 1, limit: pageSize })
    loadData()
  }

  /**
   * 删除单条记录
   */
  async function handleDelete(row: T, idField: string = 'id') {
    try {
      await ElMessageBox.confirm('确定要删除该记录吗？', '提示', { confirmButtonText: '确定', cancelButtonText: '取消', type: 'warning' })
      const res = await request({ url: `${apiUrl}/delete`, method: 'POST', data: { [idField]: (row as any)[idField] } })
      if (res.code === 200) { ElMessage.success('删除成功'); loadData() }
      else ElMessage.error(res.message || '删除失败')
    } catch { /* cancelled */ }
  }

  /**
   * 批量删除记录
   */
  async function handleBatchDelete(ids: number[], idField: string = 'id') {
    if (!ids.length) { ElMessage.warning('请选择要删除的记录'); return }
    try {
      await ElMessageBox.confirm(`确定要删除选中的 ${ids.length} 条记录吗？`, '提示', { confirmButtonText: '确定', cancelButtonText: '取消', type: 'warning' })
      const res = await request({ url: `${apiUrl}/batch-delete`, method: 'POST', data: { ids } })
      if (res.code === 200) { ElMessage.success('批量删除成功'); loadData() }
      else ElMessage.error(res.message || '批量删除失败')
    } catch { /* cancelled */ }
  }

  function handleSizeChange(size: number) { queryForm.limit = size; queryForm.page = 1; loadData() }
  function handleCurrentChange(page: number) { queryForm.page = page; loadData() }

  return { tableData, total, loading, queryForm, moduleUninstalled, loadData, resetFilter, handleDelete, handleBatchDelete, handleSizeChange, handleCurrentChange }
}
