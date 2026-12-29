import type { CrudConfig } from '../components/types';

import { STATUS_OPTIONS } from '../components/types';

const idCol = () => ({ dataIndex: 'id', title: 'ID', width: 80 });
const statusCol = () => ({ dataIndex: 'status', title: '状态', width: 100 });
const timeCol = (title = '创建时间', dataIndex = 'create_time') => ({
  dataIndex,
  title,
  width: 180,
});
const statusField = (label = '状态') => ({
  component: 'select' as const,
  defaultValue: 1,
  field: 'status',
  label,
  options: STATUS_OPTIONS,
});

export const CORE_CONFIGS: Record<string, CrudConfig> = {
  '/admin/list': {
    columns: [
      idCol(),
      { dataIndex: 'username', title: '用户名', width: 140 },
      { dataIndex: 'nickname', title: '昵称', width: 140 },
      { dataIndex: 'role_name', title: '角色', width: 140 },
      statusCol(),
      timeCol(),
    ],
    description: '管理系统管理员账号及权限分配',
    endpoint: '/admin',
    formFields: [
      { component: 'input', field: 'username', label: '用户名', required: true },
      { component: 'password', field: 'password', label: '密码' },
      { component: 'input', field: 'nickname', label: '昵称' },
      {
        component: 'select',
        field: 'role_id',
        label: '角色',
        optionsLabel: 'name',
        optionsUrl: '/role/all',
        optionsValue: 'id',
      },
      statusField(),
    ],
    searchFields: [
      { component: 'input', field: 'keyword', label: '关键词', placeholder: '搜索用户名或昵称' },
    ],
    title: '管理员管理',
  },

  '/role/list': {
    columns: [
      idCol(),
      { dataIndex: 'name', title: '角色名称', width: 160 },
      { dataIndex: 'description', title: '描述', ellipsis: true },
      statusCol(),
      timeCol(),
    ],
    description: '管理系统角色与权限分配',
    endpoint: '/role',
    formFields: [
      { component: 'input', field: 'name', label: '角色名称', required: true },
      { component: 'textarea', field: 'description', label: '描述' },
      statusField(),
    ],
    title: '角色管理',
  },

  '/menu/list': {
    columns: [
      idCol(),
      { dataIndex: 'name', title: '菜单名称', width: 180 },
      { dataIndex: 'icon', title: '图标', width: 140 },
      { dataIndex: 'type', title: '链接类型', width: 120 },
      { dataIndex: 'path', title: '路由路径', ellipsis: true },
      { dataIndex: 'sort', title: '排序', width: 90 },
      statusCol(),
    ],
    description: '维护后台左侧导航菜单',
    endpoint: '/menu',
    formFields: [
      { component: 'input', field: 'name', label: '菜单名称', required: true },
      {
        component: 'select',
        field: 'parent_id',
        label: '父级菜单',
        optionsLabel: 'name',
        optionsUrl: '/menu/list',
        optionsValue: 'id',
      },
      { component: 'input', field: 'path', label: '路由路径' },
      { component: 'input', field: 'component', label: '组件路径' },
      { component: 'input', field: 'url', label: '外链地址' },
      { component: 'input', field: 'icon', label: '图标' },
      { component: 'input', field: 'type', label: '链接类型', defaultValue: 'inner' },
      { component: 'number', field: 'sort', label: '排序', defaultValue: 0 },
      statusField(),
    ],
    title: '菜单管理',
  },

  '/operation-log/list': {
    columns: [
      idCol(),
      { dataIndex: 'admin_name', title: '操作人', width: 120 },
      { dataIndex: 'operation_type_text', title: '操作类型', width: 120 },
      { dataIndex: 'module', title: '模块', width: 120 },
      { dataIndex: 'action', title: '动作', width: 140 },
      { dataIndex: 'request_url', title: '请求URL', ellipsis: true },
      { dataIndex: 'ip', title: 'IP地址', width: 140 },
      { dataIndex: 'status_text', title: '状态', width: 100 },
      timeCol('操作时间'),
    ],
    description: '查看后台管理员操作记录',
    endpoint: '/operation-log',
    searchFields: [
      { component: 'input', field: 'admin_name', label: '操作人' },
      {
        component: 'select',
        field: 'operation_type',
        label: '操作类型',
        optionsUrl: '/operation-log/operationTypes',
        optionsLabel: 'label',
        optionsValue: 'value',
      },
      {
        component: 'select',
        field: 'module',
        label: '模块',
        optionsUrl: '/operation-log/modules',
        optionsLabel: 'label',
        optionsValue: 'value',
      },
      { component: 'input', field: 'status', label: '状态' },
    ],
    showAdd: false,
    showDelete: false,
    title: '操作日志',
  },

  '/system/user': {
    columns: [
      idCol(),
      { dataIndex: 'username', title: '用户名', width: 140 },
      { dataIndex: 'nickname', title: '昵称', width: 140 },
      { dataIndex: 'email', title: '邮箱', width: 180 },
      { dataIndex: 'mobile', title: '手机号', width: 140 },
      statusCol(),
      timeCol(),
    ],
    description: '管理前台注册会员',
    endpoint: '/user',
    formFields: [
      { component: 'input', field: 'username', label: '用户名', required: true },
      { component: 'password', field: 'password', label: '密码' },
      { component: 'input', field: 'nickname', label: '昵称' },
      { component: 'input', field: 'email', label: '邮箱' },
      { component: 'input', field: 'mobile', label: '手机号' },
      statusField(),
    ],
    searchFields: [
      { component: 'input', field: 'keyword', label: '关键词' },
    ],
    title: '用户管理',
  },

  '/nav/list': {
    columns: [
      { dataIndex: 'catname', title: '栏目名称', width: 160 },
      { dataIndex: 'catdir', title: '栏目目录', width: 140 },
      { dataIndex: 'subtitle', title: '副标题', width: 160 },
      { dataIndex: 'listorder', title: '排序', width: 90 },
      { dataIndex: 'display', title: '显示', width: 90 },
      { dataIndex: 'target', title: '打开方式', width: 120 },
      { dataIndex: 'pclink', title: 'PC链接', ellipsis: true },
    ],
    deleteUrl: '/nav/delete/:id',
    description: '管理前端栏目导航与 SEO 信息',
    editUrl: '/nav/edit/:id',
    endpoint: '/nav',
    formFields: [
      { component: 'input', field: 'catname', label: '栏目名称', required: true },
      { component: 'input', field: 'catdir', label: '栏目目录' },
      { component: 'input', field: 'subtitle', label: '副标题' },
      { component: 'input', field: 'catimg', label: '栏目图片' },
      { component: 'input', field: 'seo_title', label: 'SEO标题' },
      { component: 'number', field: 'listorder', label: '排序', defaultValue: 0 },
      {
        component: 'select',
        defaultValue: 1,
        field: 'display',
        label: '显示',
        options: STATUS_OPTIONS,
      },
      { component: 'input', field: 'target', label: '打开方式' },
      { component: 'input', field: 'pclink', label: 'PC链接' },
      { component: 'input', field: 'seo_keywords', label: 'SEO关键词' },
      { component: 'textarea', field: 'seo_description', label: 'SEO描述' },
    ],
    listUrl: '/nav/tree',
    rowKey: 'catid',
    title: '前端导航',
  },
};
