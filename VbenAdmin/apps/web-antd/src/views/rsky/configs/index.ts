import type { CrudConfig, CrudField } from '../components/types';

import { CONTENT_CONFIGS } from './content';
import { CORE_CONFIGS } from './core';
import { GOVERNANCE_CONFIGS } from './governance';
import { WECHAT_CONFIGS } from './wechat';

export const PAGE_CONFIGS: Record<string, CrudConfig> = {
  ...CORE_CONFIGS,
  ...CONTENT_CONFIGS,
  ...WECHAT_CONFIGS,
  ...GOVERNANCE_CONFIGS,
};

/** 模块配置页（getConfig / saveConfig），字段与 /admin/ 逐页对齐 */
export interface ModuleConfigMeta {
  /** 各字段在后端未配置时的兜底值（对齐 /admin/ 表单初始值） */
  defaults?: Record<string, any>;
  configFields: CrudField[];
  description: string;
  getUrl: string;
  /** 额外提示（如小程序业务域名配置说明） */
  notice?: string;
  /** 前台预览路径（对应 /admin/ 各配置页的 previewUrl） */
  previewPath?: string;
  saveUrl: string;
  /** 是否展示「图标」基础字段，默认 true；MiniappConfig 无此字段 */
  showIcon?: boolean;
  title: string;
}

const FRONTEND_DOMAIN: CrudField = {
  component: 'input',
  field: 'frontend_domain',
  label: '前端域名（覆盖项）',
  placeholder: '留空则使用全局前端域名',
};

const LIST_PATH = (defaultValue: string): CrudField => ({
  component: 'input',
  defaultValue,
  field: 'list_path',
  label: '列表页路径',
  placeholder: `请输入列表页路径，如 ${defaultValue}`,
});

const DETAIL_PATH = (defaultValue: string): CrudField => ({
  component: 'input',
  defaultValue,
  field: 'detail_path',
  label: '详情页路径',
  placeholder: `请输入详情页路径，如 ${defaultValue}`,
});

export const MODULE_CONFIGS: Record<string, ModuleConfigMeta> = {
  '/module/tag/config': {
    configFields: [FRONTEND_DOMAIN, LIST_PATH('/tag/list/')],
    defaults: {
      author: 'RSKY',
      description: '全局自定义标签管理模块',
      icon: 'PriceTag',
      list_path: '/tag/list/',
      name: '标签管理',
      sort: 30,
    },
    description: '配置标签模块的基本信息和前端访问设置',
    getUrl: '/tag/getConfig',
    previewPath: 'module/tag/tag-list',
    saveUrl: '/tag/saveConfig',
    title: '模块配置',
  },
  '/module/advert/config': {
    configFields: [FRONTEND_DOMAIN],
    defaults: {
      author: 'RSKY',
      description: '广告管理模块',
      icon: 'Picture',
      name: '广告管理',
      sort: 50,
    },
    description: '配置广告模块的基本信息和前端访问设置',
    getUrl: '/advert/getConfig',
    previewPath: 'module/advert/advert-list',
    saveUrl: '/advert/saveConfig',
    title: '模块配置',
  },
  '/module/friendlink/config': {
    configFields: [FRONTEND_DOMAIN],
    defaults: {
      author: 'RSKY',
      description: '友情链接管理模块',
      icon: 'Link',
      name: '友情链接管理',
      sort: 60,
    },
    description: '配置友情链接模块的基本信息和前端访问设置',
    getUrl: '/friendlink/getConfig',
    previewPath: 'module/friendlink/friendlink-list',
    saveUrl: '/friendlink/saveConfig',
    title: '模块配置',
  },
  '/module/guestbook/config': {
    configFields: [FRONTEND_DOMAIN, LIST_PATH('/guestbook/')],
    defaults: {
      author: 'RSKY',
      description: '留言管理模块',
      icon: 'ChatDotRound',
      list_path: '/guestbook/',
      name: '留言管理',
      sort: 70,
    },
    description: '配置留言模块的基本信息和前端访问设置',
    getUrl: '/guestbook/getConfig',
    previewPath: 'module/guestbook/guestbook',
    saveUrl: '/guestbook/saveConfig',
    title: '模块配置',
  },
  '/module/page/config': {
    configFields: [FRONTEND_DOMAIN, DETAIL_PATH('/page/show/')],
    defaults: {
      author: 'RSKY',
      description: '单页内容管理模块',
      detail_path: '/page/show/',
      icon: 'Document',
      name: '单页管理',
      sort: 20,
    },
    description: '配置单页模块的基本信息和前端访问设置',
    getUrl: '/page/getConfig',
    previewPath: 'module/page/page-detail/123',
    saveUrl: '/page/saveConfig',
    title: '模块配置',
  },
  '/module/content/config': {
    configFields: [
      FRONTEND_DOMAIN,
      DETAIL_PATH('/content/show/'),
      LIST_PATH('/content/list/'),
    ],
    defaults: {
      author: 'RSKY',
      description: '内容管理模块',
      detail_path: '/content/show/',
      icon: 'Document',
      list_path: '/content/list/',
      name: '内容管理',
      sort: 10,
    },
    description: '配置内容模块的基本信息和前端访问设置',
    getUrl: '/content/getConfig',
    previewPath: 'module/content/content-detail/123',
    saveUrl: '/content/saveConfig',
    title: '模块配置',
  },
  '/module/miniapp/config': {
    configFields: [
      { component: 'input', field: 'config.miniapp_name', label: '小程序名称' },
      { component: 'input', field: 'config.miniapp_appid', label: 'AppID' },
      {
        component: 'password',
        field: 'config.miniapp_appsecret',
        label: 'AppSecret',
      },
      {
        component: 'switch',
        defaultValue: false,
        field: 'config.use_wujie',
        label: '启用无界微前端',
      },
      FRONTEND_DOMAIN,
    ],
    defaults: {
      author: '',
      description: '',
      name: '',
      sort: 50,
    },
    description: '配置微信小程序模块的基本信息和微信凭证',
    getUrl: '/miniappconfig/getConfig',
    notice:
      '请在「微信公众平台 → 小程序后台 → 开发设置 → 业务域名」中配置 webview 允许的 H5 域名',
    saveUrl: '/miniappconfig/saveConfig',
    showIcon: false,
    title: '模块配置',
  },
  // 与 /admin/ 的共享组件 ModuleConfig.vue 一致：读取 /module/config/wechat
  '/module/wechat/config-base': {
    configFields: [],
    defaults: {
      author: '',
      description: '',
      icon: '',
      name: '',
      sort: 0,
    },
    description: '配置模块的基本信息',
    getUrl: '/module/config/wechat',
    saveUrl: '/module/config/wechat',
    title: '模块配置',
  },
};
