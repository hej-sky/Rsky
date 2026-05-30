import { ref, reactive } from 'vue'
import request from '@/utils/request'
import { ElMessage, ElMessageBox } from 'element-plus'

export function useListPage(options: {
  apiUrl: string
  searchFields?: Array<{ key: string; label: string; type?: 'input' | 'select' | 'date' | 'daterange' }>
  defaultSort?: string
  pageSize?: number
}) {
  const { apiUrl, defaultSort, pageSize = 10 } = options

  const tableData = ref<any[]>([])
  const total = ref(0)
  const loading = ref(false)
  const moduleUninstalled = ref(false)

  const queryForm = reactive<{
    page: number
    limit: number
    keyword?: string
    [key: string]: any
  }>({
    page: 1,
    limit: pageSize,
    keyword: '',
    ...(defaultSort ? { sort: defaultSort } : {})
  })

  const initialQueryForm = { ...queryForm }

  async function loadData() {
    loading.value = true
    moduleUninstalled.value = false
    try {
      const params: Record<string, any> = {
        page: queryForm.page,
        limit: queryForm.limit
      }
      if (queryForm.keyword) {
        params.keyword = queryForm.keyword
      }
      for (const key of Object.keys(queryForm)) {
        if (key !== 'page' && key !== 'limit' && key !== 'keyword' && queryForm[key] !== '' && queryForm[key] !== undefined && queryForm[key] !== null) {
          params[key] = queryForm[key]
        }
      }
      const res = await request({
        url: apiUrl,
        method: 'GET',
        params
      })
      if (res.code === 403 && res.data?.module) {
        moduleUninstalled.value = true
        tableData.value = []
        total.value = 0
        return
      }
      if (res.code === 200) {
        tableData.value = res.data?.list || []
        total.value = res.data?.total || 0
        queryForm.page = res.data?.page || queryForm.page
        queryForm.limit = res.data?.limit || queryForm.limit
      }
    } catch {
      tableData.value = []
      total.value = 0
    } finally {
      loading.value = false
    }
  }

  function resetFilter() {
    Object.assign(queryForm, {
      ...initialQueryForm,
      page: 1,
      limit: pageSize
    })
    loadData()
  }

  async function handleDelete(row: any, idField: string = 'id') {
    try {
      await ElMessageBox.confirm('确定要删除该记录吗？', '提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      })
      const res = await request({
        url: `${apiUrl}/delete`,
        method: 'POST',
        data: { [idField]: row[idField] }
      })
      if (res.code === 200) {
        ElMessage.success('删除成功')
        loadData()
      } else {
        ElMessage.error(res.message || '删除失败')
      }
    } catch {
      // cancelled
    }
  }

  async function handleBatchDelete(ids: number[], idField: string = 'id') {
    if (!ids.length) {
      ElMessage.warning('请选择要删除的记录')
      return
    }
    try {
      await ElMessageBox.confirm(`确定要删除选中的 ${ids.length} 条记录吗？`, '提示', {
        confirmButtonText: '确定',
        cancelButtonText: '取消',
        type: 'warning'
      })
      const res = await request({
        url: `${apiUrl}/batch-delete`,
        method: 'POST',
        data: { ids }
      })
      if (res.code === 200) {
        ElMessage.success('批量删除成功')
        loadData()
      } else {
        ElMessage.error(res.message || '批量删除失败')
      }
    } catch {
      // cancelled
    }
  }

  function handleSizeChange(size: number) {
    queryForm.limit = size
    queryForm.page = 1
    loadData()
  }

  function handleCurrentChange(page: number) {
    queryForm.page = page
    loadData()
  }

  return {
    tableData,
    total,
    loading,
    queryForm,
    moduleUninstalled,
    loadData,
    resetFilter,
    handleDelete,
    handleBatchDelete,
    handleSizeChange,
    handleCurrentChange
  }
}
