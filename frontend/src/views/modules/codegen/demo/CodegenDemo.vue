<!--
  代码生成器模块 Demo - 说明文档式 Demo

  ⚠️ 代码生成器是后台管理工具，没有前台 API。
  本 Demo 主要演示：
  1. 模块能力介绍
  2. 配置管理 API（仅在 admin 后台使用）
  3. 字段管理 API
  4. 代码生成与预览 API
  5. 卸载与备份恢复 API
  6. 状态机说明
  7. 生成的模块如何在前后端使用
-->
<template>
  <AppLayout>
  <div class="codegen-demo">
    <h2>⚙️ 代码生成器模块 Demo</h2>
    <p class="warn">⚠️ 代码生成器是后台管理工具，仅在 admin 后台使用，不直接面向前台业务</p>

    <el-tabs v-model="activeTab" type="border-card">
      <!-- 场景1：模块介绍 -->
      <el-tab-pane label="① 模块能力" name="intro">
        <el-card>
          <h3>代码生成器能做什么？</h3>
          <p>通过可视化配置（无需手写代码）一键生成完整的 CMS 模块：</p>
          <ul class="feature-list">
            <li>📦 <strong>后端</strong>：Model、Controller、Service、SQL、路由、模块描述文件</li>
            <li>🎨 <strong>前端</strong>：列表页（List.vue）、表单页（Add.vue/Edit.vue）、API 封装（api.ts）、类型定义（types.ts）</li>
            <li>🔄 <strong>完整生命周期</strong>：生成 → 安装 → 卸载 → 备份恢复</li>
            <li>🎯 <strong>字段级别</strong>：每个字段独立配置（类型/表单/必填/搜索/列表展示等）</li>
            <li>💉 <strong>注入点</strong>：可在已有文件中插入自定义代码片段</li>
            <li>📋 <strong>预览</strong>：生成前预览所有文件内容，确认无误再执行</li>
          </ul>
        </el-card>

        <el-card style="margin-top: 16px">
          <h3>状态机</h3>
          <div class="state-diagram">
            <div class="state-node" :class="{ active: true }">
              <div class="state-num">0</div>
              <div class="state-label">未生成</div>
              <div class="state-desc">初始状态，可编辑/删除</div>
            </div>
            <div class="state-arrow">→</div>
            <div class="state-node">
              <div class="state-num">1</div>
              <div class="state-label">已生成</div>
              <div class="state-desc">代码已生成，先卸载才能删除</div>
            </div>
            <div class="state-arrow">→</div>
            <div class="state-node">
              <div class="state-num">2</div>
              <div class="state-label">已卸载</div>
              <div class="state-desc">数据已清理，可彻底删除记录</div>
            </div>
          </div>
        </el-card>
      </el-tab-pane>

      <!-- 场景2：配置管理 API -->
      <el-tab-pane label="② 配置管理" name="config">
        <p class="api-info">GET /codegen/list?page=&limit=&keyword=</p>
        <pre class="code">{{ codeConfig }}</pre>
        <el-alert
          type="info"
          title="以下 API 仅在 admin 后台调用，调用前需登录管理员账号"
          :closable="false"
          show-icon
        />
      </el-tab-pane>

      <!-- 场景3：字段管理 API -->
      <el-tab-pane label="③ 字段管理" name="fields">
        <p class="api-info">GET /codegen/fields/{codegenId}  +  POST /codegen/fields/{codegenId}</p>
        <p class="desc">字段是代码生成的核心，每个字段独立配置：</p>
        <pre class="code">{{ codeFields }}</pre>

        <el-card style="margin-top: 16px">
          <h4>字段配置说明</h4>
          <el-table :data="fieldTypes" stripe size="small" border>
            <el-table-column prop="value" label="字段名" width="140" />
            <el-table-column prop="label" label="中文名" width="120" />
            <el-table-column prop="field_type" label="数据库类型" width="120" />
            <el-table-column prop="form_type" label="默认表单类型" width="120" />
            <el-table-column prop="description" label="说明" />
          </el-table>
        </el-card>
      </el-tab-pane>

      <!-- 场景4：代码生成 -->
      <el-tab-pane label="④ 代码生成" name="generate">
        <p class="api-info">POST /codegen/generate/{id}  +  GET /codegen/preview/{id}</p>
        <pre class="code">{{ codeGenerate }}</pre>
        <el-card style="margin-top: 16px">
          <h4>生成的文件结构示例</h4>
          <pre class="tree-block">
backend/modules/my_module/
├── module.json                 # 模块描述
├── install.sql                 # 安装 SQL（含 DDL + 默认数据）
├── uninstall.sql               # 卸载 SQL
├── README.md                   # 模块说明
└── backend/
    ├── controller/
    │   └── IndexController.php # 主控制器（增删改查）
    ├── model/
    │   └── MyModule.php        # 数据模型
    └── service/
        └── MyModuleService.php # 业务服务

frontend/src/views/modules/my_module/
├── MyModuleList.vue            # 列表页
├── MyModuleAdd.vue             # 新增/编辑表单页
├── api.ts                      # API 封装
└── types.ts                    # 类型定义
          </pre>
        </el-card>
      </el-tab-pane>

      <!-- 场景5：卸载与备份 -->
      <el-tab-pane label="⑤ 卸载/备份" name="backup">
        <p class="api-info">POST /codegen/uninstall/{id}  +  GET /codegen/backup/list  +  POST /codegen/backup/restore/{id}</p>
        <pre class="code">{{ codeBackup }}</pre>
      </el-tab-pane>

      <!-- 场景6：生成代码的使用 -->
      <el-tab-pane label="⑥ 生成的代码如何使用" name="usage">
        <p class="desc">生成后的模块与手动开发的模块完全一致，可参考其他模块的 demo 目录</p>
        <pre class="code">{{ codeUsage }}</pre>
      </el-tab-pane>
    </el-tabs>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * 代码生成器 Demo 主组件
 *
 * ⚠️ 代码生成器是后台管理工具，本 Demo 是文档性质，
 * 重点展示模块能力、API 接口、生成代码的结构与使用方式。
 */
import AppLayout from '@/components/AppLayout.vue'
import { ref } from 'vue'

const activeTab = ref('intro')

/* 字段类型示例数据 */
const fieldTypes = [
  { value: 'id', label: 'ID', field_type: 'int(11)', form_type: 'hidden', description: '主键ID，自动生成' },
  { value: 'name', label: '名称', field_type: 'varchar(100)', form_type: 'input', description: '普通文本输入' },
  { value: 'description', label: '描述', field_type: 'varchar(500)', form_type: 'textarea', description: '多行文本' },
  { value: 'content', label: '内容', field_type: 'longtext', form_type: 'editor', description: '富文本编辑器' },
  { value: 'status', label: '状态', field_type: 'tinyint(1)', form_type: 'switch', description: '开关/单选' },
  { value: 'category_id', label: '分类', field_type: 'int(11)', form_type: 'select', description: '下拉选择' },
  { value: 'thumb', label: '缩略图', field_type: 'varchar(255)', form_type: 'image', description: '单图上传' },
  { value: 'images', label: '相册', field_type: 'text', form_type: 'images', description: '多图上传' },
  { value: 'file', label: '附件', field_type: 'varchar(255)', form_type: 'file', description: '文件上传' },
  { value: 'sort', label: '排序', field_type: 'int(11)', form_type: 'number', description: '数字输入' },
  { value: 'inputtime', label: '创建时间', field_type: 'int(11)', form_type: 'datetime', description: '日期时间' },
]

/* ---------- 代码片段 ---------- */
const codeConfig = `// 1. 代码生成配置管理（仅在 admin 后台使用）
import {
  getCodegenList,
  getCodegenDetail,
  addCodegen,
  updateCodegen,
  deleteCodegen,
} from '@/views/modules/codegen/demo/api'

// 1.1 列表（支持搜索）
const loadList = async () => {
  const res = await getCodegenList({ page: 1, limit: 20, keyword: '新闻' })
  list.value = res.data.list
  total.value = res.data.total
}

// 1.2 详情（含关联的 fields 列表）
const detail = ref(null)
const loadDetail = async (id: number) => {
  const res = await getCodegenDetail(id)
  detail.value = res.data
  // detail.fields 是字段配置数组
}

// 1.3 新增/编辑
await addCodegen({
  name_zh: '新闻',
  name_en: 'news',
  table_name: 'rs_news',
  description: '新闻模块',
  author: 'admin',
  version: '1.0.0',
})

await updateCodegen(1, { name_zh: '资讯' })  // 修改

// 1.4 删除（仅未生成/已卸载状态可删）
await deleteCodegen(1)`

const codeFields = `// 2. 字段配置管理
import { getCodegenFields, saveCodegenFields } from '@/views/modules/codegen/demo/api'

// 2.1 获取字段列表
const fields = ref([])
const loadFields = async (codegenId: number) => {
  const res = await getCodegenFields(codegenId)
  fields.value = res.data
}

// 2.2 批量保存字段
await saveCodegenFields(1, [
  {
    field_name: 'name',
    field_label: '名称',
    field_type: 'varchar(100)',
    form_type: 'input',
    is_required: 1,
    is_list: 1,
    is_search: 1,
    is_form: 1,
    sort: 1,
  },
  {
    field_name: 'thumb',
    field_label: '缩略图',
    field_type: 'varchar(255)',
    form_type: 'image',
    is_required: 0,
    is_list: 1,
    is_form: 1,
    sort: 2,
  },
  // ... 更多字段
])`

const codeGenerate = `// 3. 代码生成与预览
import { generateCode, previewCode } from '@/views/modules/codegen/demo/api'

// 3.1 预览（不实际生成）
const preview = await previewCode(1)
// preview.data = [
//   { file_path: 'backend/modules/news/.../IndexController.php', content: '...' },
//   { file_path: 'frontend/.../NewsList.vue', content: '...' },
// ]
preview.data.forEach(f => {
  console.log(f.file_path, f.content)
})

// 3.2 实际生成（写入文件 + 执行 SQL）
const res = await generateCode(1)
console.log(res.message)  // "生成成功，共生成 N 个文件"
console.log(res.data.files)  // 生成的相对路径
console.log(res.data.backup_id)  // 备份ID（用于回滚）`

const codeBackup = `// 4. 卸载与备份恢复
import {
  uninstallCodegen,
  getBackupList,
  restoreBackup,
} from '@/views/modules/codegen/demo/api'

// 4.1 卸载已生成的模块
// 清理：生成的文件、数据库表
// 状态：1（已生成）→ 2（已卸载）
await uninstallCodegen(1)

// 4.2 查看备份列表
const backups = await getBackupList()

// 4.3 恢复备份
await restoreBackup(backupId)`

const codeUsage = `// 5. 生成的模块如何使用？

// 5.1 后端
// 生成后，模块已自动安装到 modules/ 目录
// 通过 /api/v1/{module_code}/... 路径访问
// 例如：http://localhost:8000/api/v1/news/list

// 5.2 前台
// 生成的 api.ts 已经封装了所有 CRUD 接口
// 直接导入使用即可：
import { getNewsList, addNews, editNews, deleteNews } from '@/views/modules/news/api'

const list = ref([])
const load = async () => {
  const res = await getNewsList({ page: 1, limit: 10 })
  list.value = res.data.list
}

// 5.3 自定义扩展
// 生成的代码是"可改的"：在生成的基础上按需修改
// 下次重新生成时，注入点（injection）的代码会被保留

// 5.4 完全替换
// 如果生成结果不满意，可直接编辑生成的文件
// 系统不会自动覆盖已修改的文件`
</script>

<style scoped>
.codegen-demo {
  max-width: 1100px;
  margin: 0 auto;
  padding: 20px;
}
.codegen-demo h2 {
  margin: 0 0 8px;
  color: #2c3e50;
}
.warn {
  background: #fdf6ec;
  color: #e6a23c;
  padding: 10px 14px;
  border-left: 3px solid #e6a23c;
  border-radius: 4px;
  margin-bottom: 16px;
}
.desc {
  color: #909399;
  margin-bottom: 16px;
}
.api-info {
  background: #ecf5ff;
  color: #409eff;
  padding: 8px 12px;
  border-left: 3px solid #409eff;
  font-family: 'Consolas', monospace;
  font-size: 13px;
  margin-bottom: 12px;
}
.code {
  background: #1e1e1e;
  color: #d4d4d4;
  padding: 14px;
  border-radius: 6px;
  font-family: 'Consolas', 'Monaco', 'Courier New', monospace;
  font-size: 13px;
  line-height: 1.6;
  overflow-x: auto;
  margin: 12px 0;
}
.feature-list {
  list-style: none;
  padding: 0;
  margin: 12px 0;
}
.feature-list li {
  padding: 8px 0;
  border-bottom: 1px dashed #ebeef5;
  font-size: 14px;
  color: #303133;
}
.feature-list li:last-child {
  border-bottom: none;
}
.state-diagram {
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  gap: 8px;
  flex-wrap: wrap;
}
.state-node {
  background: #f5f7fa;
  border: 2px solid #dcdfe6;
  border-radius: 8px;
  padding: 16px 20px;
  text-align: center;
  min-width: 140px;
}
.state-node.active {
  background: #ecf5ff;
  border-color: #409eff;
}
.state-num {
  font-size: 32px;
  font-weight: bold;
  color: #409eff;
}
.state-label {
  font-size: 14px;
  font-weight: 600;
  margin: 4px 0;
  color: #303133;
}
.state-desc {
  font-size: 12px;
  color: #909399;
}
.state-arrow {
  font-size: 24px;
  color: #c0c4cc;
}
.tree-block {
  background: #f5f5f5;
  color: #333;
  padding: 14px;
  border-radius: 4px;
  font-family: 'Consolas', monospace;
  font-size: 13px;
  line-height: 1.6;
  white-space: pre;
}
</style>
