import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ElMessage } from 'element-plus'
import request from '@/utils/request'

export function useFormPage(options: {
  apiUrl: string
  idField?: string
  defaultForm?: Record<string, any>
  listRoute?: string
}) {
  const { apiUrl, idField = 'id', defaultForm = {}, listRoute } = options

  const route = useRoute()
  const router = useRouter()

  const form = reactive<Record<string, any>>({ ...defaultForm })
  const loading = ref(false)
  const editId = ref<number | null>(null)
  const isEdit = ref(false)

  const routeId = route.params[idField]
  if (routeId) {
    editId.value = Number(routeId)
    isEdit.value = true
  }

  async function loadDetail(id: number) {
    loading.value = true
    try {
      const res = await request.get(`${apiUrl}/detail/${id}`)
      if (res.code === 200) {
        Object.keys(defaultForm).forEach((key) => {
          form[key] = defaultForm[key]
        })
        Object.keys(res.data).forEach((key) => {
          form[key] = res.data[key]
        })
      }
    } finally {
      loading.value = false
    }
  }

  async function handleSubmit() {
    loading.value = true
    try {
      let res
      if (isEdit.value && editId.value !== null) {
        res = await request.post(`${apiUrl}/edit/${editId.value}`, form)
      } else {
        res = await request.post(`${apiUrl}/add`, form)
      }
      if (res.code === 200) {
        ElMessage.success(res.message || (isEdit.value ? '编辑成功' : '新增成功'))
        if (listRoute) {
          router.push(listRoute)
        } else {
          router.back()
        }
      }
    } finally {
      loading.value = false
    }
  }

  function resetForm() {
    Object.keys(form).forEach((key) => {
      delete form[key]
    })
    Object.assign(form, { ...defaultForm })
  }

  if (isEdit.value && editId.value !== null) {
    loadDetail(editId.value)
  }

  return {
    form,
    loading,
    isEdit,
    editId,
    loadDetail,
    handleSubmit,
    resetForm,
  }
}
