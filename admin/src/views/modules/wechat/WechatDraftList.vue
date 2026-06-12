<template>
  <div class="page">
    <el-card>
      <template #header>
        <div class="card-header">
          <div class="card-title-area">
            <span class="card-title">草稿箱管理</span>
            <span class="card-desc">管理微信公众号草稿素材</span>
          </div>
          <div class="card-actions">
            <el-button type="success" @click="handleCreate">
              <el-icon><Plus /></el-icon>创建草稿
            </el-button>
            <el-button @click="loadData">
              <el-icon><Refresh /></el-icon>刷新列表
            </el-button>
          </div>
        </div>
      </template>

      <el-table :data="tableData" style="width: 100%" stripe>
        <el-table-column prop="id" label="ID" width="80" align="center" />
        <el-table-column prop="title" label="标题" min-width="200" show-overflow-tooltip />
        <el-table-column prop="author" label="作者" width="120" />
        <el-table-column prop="digest" label="摘要" min-width="180" show-overflow-tooltip />
        <el-table-column label="封面" width="100" align="center">
          <template #default="{ row }">
            <el-image
              v-if="row.thumb_url"
              :src="row.thumb_url"
              fit="cover"
              style="width: 60px; height: 60px; border-radius: 4px"
              :preview-src-list="[row.thumb_url]"
              referrerpolicy="no-referrer"
            />
            <span v-else>-</span>
          </template>
        </el-table-column>
        <el-table-column prop="created_at" label="创建时间" width="180" />
        <el-table-column prop="updated_at" label="更新时间" width="180" />
        <el-table-column prop="media_id" label="微信media_id" width="200" show-overflow-tooltip />
        <el-table-column label="操作" width="280" align="center" fixed="right">
          <template #default="{ row }">
            <el-button type="primary" size="small" link @click="handleView(row)">查看</el-button>
            <el-divider direction="vertical" />
            <el-button type="success" size="small" link @click="handleEdit(row)" v-permission="'wechat-draft:edit'">编辑</el-button>
            <el-divider direction="vertical" />
            <el-button type="warning" size="small" link @click="handlePublish(row)" v-permission="'wechat-draft:publish'">发布</el-button>
            <el-divider direction="vertical" />
            <el-button type="danger" size="small" link @click="handleDelete(row)" v-permission="'wechat-draft:delete'">删除</el-button>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination-area">
        <el-pagination
          v-model:current-page="currentPage"
          :page-size="queryForm.count"
          :total="total"
          layout="total, prev, pager, next, jumper"
          :page-sizes="[5, 10, 20]"
          @current-change="handlePageChange"
          background
        />
      </div>
    </el-card>

    <!-- 创建/编辑草稿对话框 -->
    <el-dialog
      v-model="draftDialogVisible"
      :title="isEdit ? '编辑草稿' : '创建草稿'"
      width="800px"
      destroy-on-close
      :close-on-click-modal="false"
    >
      <el-form ref="draftFormRef" :model="draftForm" :rules="draftRules" label-width="100px">
        <el-form-item label="标题" prop="title">
          <el-input v-model="draftForm.title" placeholder="请输入标题" maxlength="64" show-word-limit clearable />
        </el-form-item>
        <el-form-item label="作者" prop="author">
          <el-input v-model="draftForm.author" placeholder="请输入作者" maxlength="16" show-word-limit clearable />
        </el-form-item>
        <el-form-item label="封面media_id" prop="thumb_media_id">
          <el-input v-model="draftForm.thumb_media_id" placeholder="请输入封面素材media_id" clearable />
        </el-form-item>
        <el-form-item label="摘要" prop="digest">
          <el-input
            v-model="draftForm.digest"
            type="textarea"
            :rows="3"
            placeholder="请输入摘要（选填，不填则自动从正文提取）"
            maxlength="120"
            show-word-limit
          />
        </el-form-item>
        <el-form-item label="正文内容" prop="content">
          <el-input
            v-model="draftForm.content"
            type="textarea"
            :rows="10"
            placeholder="请输入正文内容（支持HTML）"
          />
        </el-form-item>
        <el-form-item label="原文链接" prop="content_source_url">
          <el-input v-model="draftForm.content_source_url" placeholder="请输入原文链接（选填）" clearable />
        </el-form-item>
        <el-form-item label="显示封面">
          <el-switch v-model="draftForm.show_cover" :active-value="1" :inactive-value="0" />
        </el-form-item>
        <el-form-item label="开启评论">
          <el-switch v-model="draftForm.need_open_comment" :active-value="1" :inactive-value="0" />
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="draftDialogVisible = false">取消</el-button>
        <el-button type="primary" @click="submitDraftForm" :loading="draftSubmitting" v-permission="'wechat-draft:edit'">确定</el-button>
      </template>
    </el-dialog>

    <!-- 查看详情对话框 -->
    <el-dialog v-model="detailDialogVisible" title="草稿详情" width="800px" destroy-on-close>
      <div class="detail-info">
        <div class="detail-row">
          <span class="detail-label">ID：</span>
          <span class="detail-value">{{ detailRow.id }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">标题：</span>
          <span class="detail-value">{{ detailRow.title || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">作者：</span>
          <span class="detail-value">{{ detailRow.author || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">封面：</span>
          <span class="detail-value">
            <el-image
              v-if="detailRow.thumb_url"
              :src="detailRow.thumb_url"
              fit="cover"
              style="width: 100px; height: 100px; border-radius: 4px"
              :preview-src-list="[detailRow.thumb_url]"
              referrerpolicy="no-referrer"
            />
            <span v-else>-</span>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">封面media_id：</span>
          <span class="detail-value">{{ detailRow.thumb_media_id || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">摘要：</span>
          <span class="detail-value">{{ detailRow.digest || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">原文链接：</span>
          <span class="detail-value">{{ detailRow.content_source_url || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">显示封面：</span>
          <span class="detail-value">
            <el-tag :type="detailRow.show_cover === 1 ? 'success' : 'info'" effect="plain" size="small">
              {{ detailRow.show_cover === 1 ? '是' : '否' }}
            </el-tag>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">开启评论：</span>
          <span class="detail-value">
            <el-tag :type="detailRow.need_open_comment === 1 ? 'success' : 'info'" effect="plain" size="small">
              {{ detailRow.need_open_comment === 1 ? '是' : '否' }}
            </el-tag>
          </span>
        </div>
        <div class="detail-row">
          <span class="detail-label">media_id：</span>
          <span class="detail-value">{{ detailRow.media_id || '-' }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">创建时间：</span>
          <span class="detail-value">{{ detailRow.created_at }}</span>
        </div>
        <div class="detail-row">
          <span class="detail-label">更新时间：</span>
          <span class="detail-value">{{ detailRow.updated_at }}</span>
        </div>
        <div class="detail-row full-width">
          <span class="detail-label">正文内容：</span>
          <!-- 修复 P0-4: 使用 DOMPurify 过滤后的安全 HTML，避免 XSS 注入 -->
          <div class="detail-content" v-html="sanitizedDetailContent"></div>
        </div>
      </div>
      <template #footer>
        <el-button @click="detailDialogVisible = false">关闭</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, computed, onMounted } from 'vue'
import { ElMessage, ElMessageBox } from 'element-plus'
import { Plus, Refresh } from '@element-plus/icons-vue'
import type { FormInstance, FormRules } from 'element-plus'
import { wechatApi } from '@/api/wechat'
import { useWechatConfig } from '@/composables/useWechatConfig'
import { sanitizeHtml } from '@/utils/sanitize'

const { requireWechatApi } = useWechatConfig()

// 表格数据
const tableData = ref<any[]>([])
const total = ref(0)

// 微信草稿API使用offset/count分页
const queryForm = reactive({
  offset: 0,
  count: 10
})
const currentPage = ref(1)

// 草稿表单相关
const draftDialogVisible = ref(false)
const isEdit = ref(false)
const draftFormRef = ref<FormInstance>()
const draftForm = reactive({
  id: 0,
  media_id: '',
  title: '',
  author: '',
  thumb_media_id: '',
  digest: '',
  content: '',
  content_source_url: '',
  show_cover: 1,
  need_open_comment: 0
})
const draftRules: FormRules = {
  title: [
    { required: true, message: '请输入标题', trigger: 'blur' },
    { max: 64, message: '标题不能超过64个字符', trigger: 'blur' }
  ],
  thumb_media_id: [
    { required: true, message: '请输入封面media_id', trigger: 'blur' }
  ],
  content: [
    { required: true, message: '请输入正文内容', trigger: 'blur' }
  ]
}
const draftSubmitting = ref(false)

// 详情相关
const detailDialogVisible = ref(false)
const detailRow = ref<any>({})

/**
 * 修复 P0-4: 对草稿正文做 XSS 过滤后再渲染
 * 使用 DOMPurify 白名单模式，仅保留常用富文本标签
 */
const sanitizedDetailContent = computed(() => {
  return sanitizeHtml(detailRow.value.content || '')
})

/**
 * 加载草稿列表
 */
const loadData = async () => {
  try {
    const res = await wechatApi.draft.list({
      offset: queryForm.offset,
      count: queryForm.count
    })
    const data = res.data || {}
    tableData.value = data.item || data.list || []
    total.value = data.total_count || data.total || 0
  } catch (error) {
    console.error(error)
  }
}

/**
 * 页码变化处理
 */
const handlePageChange = (page: number) => {
  currentPage.value = page
  queryForm.offset = (page - 1) * queryForm.count
  loadData()
}

/**
 * 打开创建草稿对话框
 */
const handleCreate = () => {
  isEdit.value = false
  resetDraftForm()
  draftDialogVisible.value = true
}

/**
 * 打开编辑草稿对话框
 */
const handleEdit = (row: any) => {
  isEdit.value = true
  draftForm.id = row.id
  draftForm.media_id = row.media_id || ''
  draftForm.title = row.title || ''
  draftForm.author = row.author || ''
  draftForm.thumb_media_id = row.thumb_media_id || ''
  draftForm.digest = row.digest || ''
  draftForm.content = row.content || ''
  draftForm.content_source_url = row.content_source_url || ''
  draftForm.show_cover = row.show_cover ?? 1
  draftForm.need_open_comment = row.need_open_comment ?? 0
  draftDialogVisible.value = true
}

/**
 * 重置草稿表单
 */
const resetDraftForm = () => {
  draftForm.id = 0
  draftForm.media_id = ''
  draftForm.title = ''
  draftForm.author = ''
  draftForm.thumb_media_id = ''
  draftForm.digest = ''
  draftForm.content = ''
  draftForm.content_source_url = ''
  draftForm.show_cover = 1
  draftForm.need_open_comment = 0
}

/**
 * 提交草稿表单
 */
const submitDraftForm = async () => {
  if (!draftFormRef.value) return

  await draftFormRef.value.validate(async (valid) => {
    if (!valid) return

    requireWechatApi(async () => {
      draftSubmitting.value = true
      try {
        // 构建微信草稿API所需的articles数组
        const articles = [{
          title: draftForm.title,
          author: draftForm.author,
          thumb_media_id: draftForm.thumb_media_id,
          digest: draftForm.digest,
          content: draftForm.content,
          content_source_url: draftForm.content_source_url,
          show_cover: draftForm.show_cover,
          need_open_comment: draftForm.need_open_comment,
          only_fans_can_comment: 0
        }]

        await wechatApi.draft.create({ articles })
        ElMessage.success(isEdit.value ? '更新成功' : '创建成功')
        draftDialogVisible.value = false
        loadData()
      } catch (error) {
        console.error(error)
      } finally {
        draftSubmitting.value = false
      }
    })
  })
}

/**
 * 查看详情
 */
const handleView = (row: any) => {
  detailRow.value = row
  detailDialogVisible.value = true
}

/**
 * 发布草稿
 */
const handlePublish = async (row: any) => {
  requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm(
        `确定要发布草稿 "${row.title}" 吗？发布后将在公众号文章中展示。`,
        '确认发布',
        {
          confirmButtonText: '确定发布',
          cancelButtonText: '取消',
          type: 'warning'
        }
      )
      await wechatApi.publish.publish({
        media_id: row.media_id
      })
      ElMessage.success('发布成功')
      loadData()
    } catch (error) {
      if (error !== 'cancel') {
        console.error(error)
      }
    }
  })
}

/**
 * 删除草稿
 */
const handleDelete = async (row: any) => {
  requireWechatApi(async () => {
    try {
      await ElMessageBox.confirm(
        `确定要删除草稿 "${row.title}" 吗？`,
        '确认删除',
        {
          confirmButtonText: '确定',
          cancelButtonText: '取消',
          type: 'warning'
        }
      )
      await wechatApi.draft.delete({
        media_id: row.media_id
      })
      ElMessage.success('删除成功')
      loadData()
    } catch (error) {
      if (error !== 'cancel') {
        console.error(error)
      }
    }
  })
}

onMounted(() => {
  loadData()
})
</script>

<style scoped>
.page {
  width: 100%;
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-title-area {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.card-title {
  font-size: 16px;
  font-weight: 600;
  color: #303133;
}

.card-desc {
  font-size: 12px;
  color: #909399;
}

.card-actions {
  display: flex;
  gap: 8px;
}

.pagination-area {
  display: flex;
  justify-content: flex-end;
  margin-top: 20px;
}

.detail-info {
  padding: 16px;
}

.detail-row {
  display: flex;
  margin-bottom: 16px;
  align-items: flex-start;
}

.detail-row:last-child {
  margin-bottom: 0;
}

.detail-row.full-width {
  flex-direction: column;
}

.detail-label {
  color: #909399;
  font-size: 14px;
  width: 120px;
  flex-shrink: 0;
  padding-top: 4px;
}

.detail-value {
  color: #303133;
  font-size: 14px;
  flex: 1;
}

.detail-content {
  width: 100%;
  margin-top: 8px;
  padding: 16px;
  background: #f5f7fa;
  border-radius: 4px;
  line-height: 1.8;
  max-height: 400px;
  overflow-y: auto;
}
</style>
