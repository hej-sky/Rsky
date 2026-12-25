/**
 * 表单页面组合式函数
 * 
 * 封装表单页的通用逻辑：加载详情、提交表单、重置表单
 */
import { shallowRef, reactive, type Ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'
import type { ApiResponse } from '@/types/api'

export interface UseFormPageOptions {
  apiUrl: string
  idField?: string
  defaultForm?: Record<string, any>
  listRoute?: string
}

export interface UseFormPageReturn {
  form: Record<string, any>
  loading: Ref<boolean>
  isEdit: Ref<boolean>
  editId: Ref<number | null>
  loadDetail: (id: number) => Promise<void>
  handleSubmit: () => Promise<void>
  resetForm: () => void
}

export function useFormPage(options: UseFormPageOptions): UseFormPageReturn {
  const { apiUrl, idField = 'id', defaultForm = {}, listRoute } = options
  const route = useRoute()
  const router = useRouter()

  const form = reactive<Record<string, any>>({ ...defaultForm })
  const loading = shallowRef(false)
  const editId = shallowRef<number | null>(null)
  const isEdit = shallowRef(false)

  const routeId = route.params[idField]
  const parsedId = routeId ? Number(routeId) : NaN
  // 非数字路由参数（如字符串 slug）按新增处理，避免向 /detail/NaN 发起无效请求
  if (Number.isFinite(parsedId)) { editId.value = parsedId; isEdit.value = true }

  /**
   * 加载详情数据
   */
  async function loadDetail(id: number) {
    loading.value = true
    try {
      const res = await request({ url: `${apiUrl}/detail/${id}`, method: 'GET' }) as ApiResponse<any>
      if (res.code === 200 || res.code === 0) {
        Object.keys(defaultForm).forEach((key) => { form[key] = defaultForm[key] })
        // 后端可能返回 null 详情，避免 Object.keys(null) 抛出未捕获异常
        if (res.data && typeof res.data === 'object') {
          Object.keys(res.data).forEach((key) => { form[key] = res.data[key] })
        }
      }
    } finally { loading.value = false }
  }

  /**
   * 提交表单
   */
  async function handleSubmit() {
    loading.value = true
    try {
      let res: ApiResponse<any>
      if (isEdit.value && editId.value !== null) {
        res = await request({ url: `${apiUrl}/edit/${editId.value}`, method: 'POST', data: form }) as ApiResponse<any>
      } else {
        res = await request({ url: `${apiUrl}/add`, method: 'POST', data: form }) as ApiResponse<any>
      }
      if (res.code === 200 || res.code === 0) {
        ElMessage.success(res.message || (isEdit.value ? '编辑成功' : '新增成功'))
        if (listRoute) router.push(listRoute)
        else router.back()
      }
    } finally { loading.value = false }
  }

  /**
   * 重置表单
   */
  function resetForm() {
    Object.keys(form).forEach((key) => { delete form[key] })
    Object.assign(form, { ...defaultForm })
  }

  if (isEdit.value && editId.value !== null) loadDetail(editId.value)

  return { form, loading, isEdit, editId, loadDetail, handleSubmit, resetForm }
}
