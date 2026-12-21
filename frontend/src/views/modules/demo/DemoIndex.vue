<!--
  Demo 总入口 - 展示所有插件的 Demo 列表
  路由路径：/module/demo/demo-index
-->
<template>
  <AppLayout>
  <div class="demo-index">
    <h2>📚 RskyCMS 前端 Demo 中心</h2>
    <p class="desc">所有插件 API 调用的完整演示，开发时可复制代码到业务组件中</p>

    <el-row :gutter="16" class="demo-grid">
      <el-col
        v-for="demo in demos"
        :key="demo.code"
        :xs="24" :sm="12" :md="8" :lg="6"
      >
        <el-card class="demo-card" shadow="hover" @click="goDemo(demo)">
          <div class="card-icon" :style="{ background: demo.color }">
            {{ demo.icon }}
          </div>
          <h3 class="card-title">{{ demo.name }}</h3>
          <p class="card-desc">{{ demo.description }}</p>
          <div class="card-footer">
            <el-tag v-for="api in demo.apis" :key="api" size="small" type="info" style="margin: 2px;">
              {{ api }}
            </el-tag>
          </div>
          <div class="card-link">查看 Demo →</div>
        </el-card>
      </el-col>
    </el-row>

    <el-card class="usage-tips" style="margin-top: 20px">
      <h3>使用说明</h3>
      <ol>
        <li>每个 <code>demo/</code> 目录包含 4 个文件：
          <ul>
            <li><code>{Plugin}Demo.vue</code> - 主交互 Demo（含多个场景）</li>
            <li><code>api.ts</code> - API 封装函数（推荐直接导入使用）</li>
            <li><code>types.ts</code> - TypeScript 类型定义</li>
            <li><code>README.md</code> - 详细使用文档（含业务代码示例）</li>
          </ul>
        </li>
        <li>开发新功能时：先打开对应插件的 <code>README.md</code> 找到合适的 API，然后用 <code>api.ts</code> 中的函数调用</li>
        <li>所有代码都带中文注释，可直接复制使用</li>
      </ol>
    </el-card>
  </div>
  </AppLayout>
</template>

<script setup lang="ts">
/**
 * Demo 总入口
 *
 * 卡片式展示所有插件的 Demo 入口。
 * 点击卡片跳转到对应插件的 Demo 主页。
 */
import AppLayout from '@/components/AppLayout.vue'
import { useRouter } from 'vue-router'

const router = useRouter()

interface DemoCard {
  code: string
  name: string
  description: string
  icon: string
  color: string
  apis: string[]
  path: string
}

const demos: DemoCard[] = [
  {
    code: 'advert',
    name: '广告模块',
    description: '广告位管理、广告展示（图片/文字/自定义）、点击统计',
    icon: '📢',
    color: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
    apis: ['all', 'detail', 'position', 'click'],
    path: '/module/advert/advert-demo',
  },
  {
    code: 'content',
    name: '内容模块',
    description: '文章/新闻 CRUD、栏目管理、API输出规则、访问权限检查',
    icon: '📄',
    color: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
    apis: ['list', 'detail', 'category', 'output', 'access'],
    path: '/module/content/content-demo',
  },
  {
    code: 'customapi',
    name: '万能 API',
    description: '通过 SQL 规则灵活获取数据，支持分页/搜索/参数',
    icon: '🔌',
    color: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
    apis: ['getData', 'getList', 'retry'],
    path: '/module/customapi/custom-api-advanced-demo',
  },
  {
    code: 'friendlink',
    name: '友情链接',
    description: '友链展示、按分类自动分组、Logo 兜底',
    icon: '🔗',
    color: 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
    apis: ['all', 'detail', 'category', 'group'],
    path: '/module/friendlink/friendlink-demo',
  },
  {
    code: 'guestbook',
    name: '留言模块',
    description: '提交留言（含表单校验）、已审核列表、详情查询',
    icon: '💬',
    color: 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
    apis: ['add', 'frontList', 'detail'],
    path: '/module/guestbook/guestbook-demo',
  },
  {
    code: 'page',
    name: '单页模块',
    description: '关于我们等单页展示，支持 ID/slug 两种查询方式',
    icon: '📃',
    color: 'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
    apis: ['all', 'list', 'detail'],
    path: '/module/page/page-demo',
  },
  {
    code: 'tag',
    name: '标签模块',
    description: '全局变量管理、标签字典、占位符替换 [tag:slug]',
    icon: '🏷️',
    color: 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
    apis: ['all', 'detail', 'getMap', 'replaceAll'],
    path: '/module/tag/tag-demo',
  },
  {
    code: 'wechat',
    name: '微信插件',
    description: 'OAuth 授权登录、JSSDK 配置、回调处理',
    icon: '💚',
    color: 'linear-gradient(135deg, #07c160 0%, #00a854 100%)',
    apis: ['config', 'authorize', 'callback', 'jssdk'],
    path: '/module/wechat/wechat-demo',
  },
  {
    code: 'codegen',
    name: '代码生成器',
    description: '可视化配置生成完整模块（仅在 admin 后台使用）',
    icon: '⚙️',
    color: 'linear-gradient(135deg, #c471f5 0%, #fa71cd 100%)',
    apis: ['list', 'generate', 'preview', 'uninstall'],
    path: '/module/codegen/codegen-demo',
  },
]

const goDemo = (demo: DemoCard) => {
  router.push(demo.path)
}
</script>

<style scoped>
.demo-index {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}
.demo-index h2 {
  margin: 0 0 8px;
  color: #2c3e50;
  font-size: 28px;
}
.desc {
  color: #909399;
  font-size: 14px;
  margin-bottom: 20px;
}
.demo-grid {
  margin-bottom: 20px;
}
.demo-card {
  cursor: pointer;
  margin-bottom: 16px;
  transition: all 0.3s;
  border-radius: 8px;
  overflow: hidden;
}
.demo-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
}
.card-icon {
  width: 56px;
  height: 56px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  margin-bottom: 12px;
}
.card-title {
  margin: 0 0 8px;
  font-size: 16px;
  color: #303133;
  font-weight: 600;
}
.card-desc {
  margin: 0 0 12px;
  font-size: 13px;
  color: #606266;
  line-height: 1.5;
  min-height: 40px;
}
.card-footer {
  display: flex;
  flex-wrap: wrap;
  margin-bottom: 8px;
}
.card-link {
  font-size: 13px;
  color: #409eff;
  font-weight: 500;
  margin-top: 8px;
}
.usage-tips {
  background: #f8f9fb;
}
.usage-tips h3 {
  margin: 0 0 12px;
  color: #303133;
}
.usage-tips ol {
  margin: 0;
  padding-left: 20px;
  color: #303133;
  line-height: 2;
}
.usage-tips ul {
  margin: 4px 0;
  padding-left: 20px;
  color: #606266;
  line-height: 1.8;
}
.usage-tips code {
  background: #f0f9eb;
  color: #67c23a;
  padding: 2px 6px;
  border-radius: 3px;
  font-family: 'Consolas', monospace;
  font-size: 13px;
}
</style>
