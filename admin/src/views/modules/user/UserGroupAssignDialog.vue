<template>
  <el-dialog v-model="visible" title="会员组管理" width="800px" destroy-on-close @close="handleClose">
    <div class="user-group-manager">
      <el-descriptions :column="2" border style="margin-bottom: 20px">
        <el-descriptions-item label="用户ID">{{ userInfo.id }}</el-descriptions-item>
        <el-descriptions-item label="用户名">{{ userInfo.username }}</el-descriptions-item>
        <el-descriptions-item label="昵称">{{ userInfo.nickname || '-' }}</el-descriptions-item>
        <el-descriptions-item label="VIP状态">
          <el-tag :type="userInfo.is_vip ? 'success' : 'info'" effect="dark">
            {{ userInfo.vip_status_text || '非会员' }}
          </el-tag>
        </el-descriptions-item>
      </el-descriptions>

      <el-row :gutter="16">
        <el-col :span="12">
          <el-card>
            <template #header>
              <div class="card-header">
                <span class="card-title">分配会员组</span>
              </div>
            </template>
            <el-form :model="assignForm" label-width="100px">
              <el-form-item label="选择会员组">
                <el-select v-model="assignForm.group_id" placeholder="请选择会员组" style="width: 100%">
                  <el-option
                    v-for="item in groupList"
                    :key="item.id"
                    :label="`${item.name} (等级${item.level})`"
                    :value="item.id"
                  />
                </el-select>
              </el-form-item>
              <el-form-item label="过期时间">
                <el-date-picker
                  v-model="assignForm.expire_time"
                  type="datetime"
                  placeholder="选择过期时间，留空表示永久有效"
                  style="width: 100%"
                  value-format="YYYY-MM-DD HH:mm:ss"
                  clearable
                />
                <div class="form-tip">留空表示永久有效</div>
              </el-form-item>
              <el-form-item>
                <el-button type="primary" @click="handleAssign" :loading="assigning" style="width: 100%">
                  <el-icon><Plus /></el-icon> 分配会员组
                </el-button>
              </el-form-item>
            </el-form>
          </el-card>
        </el-col>

        <el-col :span="12">
          <el-card>
            <template #header>
              <div class="card-header">
                <span class="card-title">已分配会员组</span>
              </div>
            </template>
            <el-table :data="userGroups" style="width: 100%" size="small" max-height="400">
              <el-table-column prop="group_name" label="会员组" min-width="100" />
              <el-table-column label="等级" width="70" align="center">
                <template #default="{ row }">
                  <el-tag size="small" :type="getLevelTagType(row.group_level)" effect="plain">
                    {{ row.group_level }}
                  </el-tag>
                </template>
              </el-table-column>
              <el-table-column label="状态" width="80" align="center">
                <template #default="{ row }">
                  <el-tag size="small" :type="row.is_expired ? 'danger' : 'success'" effect="plain">
                    {{ row.is_expired ? '已过期' : '有效' }}
                  </el-tag>
                </template>
              </el-table-column>
              <el-table-column label="过期时间" width="120" align="center">
                <template #default="{ row }">
                  {{ row.expire_time ? formatDateTime(row.expire_time) : '永久' }}
                </template>
              </el-table-column>
              <el-table-column label="操作" width="60" align="center">
                <template #default="{ row }">
                  <el-button type="danger" size="small" link @click="handleRemove(row.group_id)">
                    移除
                  </el-button>
                </template>
              </el-table-column>
            </el-table>
          </el-card>
        </el-col>
      </el-row>
    </div>
  </el-dialog>
</template>

<script setup lang="ts">
import { ref, reactive, watch } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus } from '@element-plus/icons-vue'
import request from '@/utils/request'

const props = defineProps({
  userId: {
    type: Number,
    required: true
  },
  modelValue: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['update:modelValue'])

const visible = ref(props.modelValue)
const userInfo = ref<any>({
  id: props.userId,
  username: '',
  nickname: '',
  is_vip: false,
  vip_status_text: '非会员'
})
const groupList = ref<any[]>([])
const userGroups = ref<any[]>([])
const assigning = ref(false)

const assignForm = reactive({
  group_id: null as number | null,
  expire_time: ''
})

watch(() => props.modelValue, (val) => {
  visible.value = val
  if (val) {
    loadUserGroups()
    loadGroups()
  }
})

watch(visible, (val) => {
  emit('update:modelValue', val)
})

/**
 * 获取等级标签类型
 */
// 修复 el-tag type 校验：level 在 1-9 时必须返回合法默认值
// （不能返回空字符串 ''，否则触发 Element Plus "Invalid prop: type" 警告）
const getLevelTagType = (level: number) => {
  if (level === 0) return 'info'
  if (level < 10) return 'info'
  if (level < 20) return 'primary'
  if (level < 30) return 'success'
  return 'warning'
}

/**
 * 格式化日期时间
 */
const formatDateTime = (dateStr: string) => {
  if (!dateStr) return '-'
  const date = new Date(dateStr)
  const pad = (n: number) => n.toString().padStart(2, '0')
  return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}`
}

/**
 * 加载用户的会员组列表
 */
const loadUserGroups = async () => {
  try {
    const res = await request.get(`/user/${props.userId}/groups`)
    userGroups.value = res.data.groups || []
    userInfo.value = res.data
  } catch (error) {
    console.error(error)
  }
}

/**
 * 加载所有可用会员组
 */
const loadGroups = async () => {
  try {
    const res = await request.get('/user-group/all')
    groupList.value = res.data
  } catch (error) {
    console.error(error)
  }
}

/**
 * 分配会员组
 */
const handleAssign = async () => {
  if (!assignForm.group_id) {
    ElMessage.warning('请选择会员组')
    return
  }

  assigning.value = true
  try {
    await request.post(`/user/${props.userId}/assign-group`, {
      group_id: assignForm.group_id,
      expire_time: assignForm.expire_time || null
    })
    ElMessage.success('分配成功')
    assignForm.group_id = null
    assignForm.expire_time = ''
    loadUserGroups()
  } catch (error) {
    console.error(error)
  } finally {
    assigning.value = false
  }
}

/**
 * 移除会员组
 */
const handleRemove = async (groupId: number) => {
  try {
    await ElMessageBox.confirm('确定要移除该会员组吗？', '提示', {
      confirmButtonText: '确定',
      cancelButtonText: '取消',
      type: 'warning'
    })
    await request.post(`/user/${props.userId}/remove-group`, { group_id: groupId })
    ElMessage.success('移除成功')
    loadUserGroups()
  } catch (error) {
    if (error !== 'cancel') {
      console.error(error)
    }
  }
}

/**
 * 关闭对话框
 */
const handleClose = () => {
  visible.value = false
}
</script>

<style scoped>
.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title {
  font-size: 14px;
  font-weight: 600;
  color: #303133;
}

.form-tip {
  font-size: 12px;
  color: #909399;
  margin-top: 4px;
}
</style>
