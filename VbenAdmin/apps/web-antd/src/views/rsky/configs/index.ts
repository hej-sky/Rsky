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

/** 模块配置页（getConfig / saveConfig） */
export interface ModuleConfigMeta {
  title: string;
  description: string;
  getUrl: string;
  saveUrl: string;
  configFields: CrudField[];
}

const FRONTEND_DOMAIN: CrudField = {
  component: 'input',
  field: 'frontend_domain',
  label: '前端域名（覆盖项）',
  placeholder: '留空则使用全局前端域名',
};

export const MODULE_CONFIGS: Record<string, ModuleConfigMeta> = {
  '/module/tag/config': {
    configFields: [
      FRONTEND_DOMAIN,
      { component: 'input', field: 'list_path', label: '列表页路径' },
    ],
    description: '标签管理模块基础信息与访问配置',
    getUrl: '/tag/getConfig',
    saveUrl: '/tag/saveConfig',
    title: '标签管理 - 模块配置',
  },
  '/module/advert/config': {
    configFields: [FRONTEND_DOMAIN],
    description: '广告管理模块基础信息与访问配置',
    getUrl: '/advert/getConfig',
    saveUrl: '/advert/saveConfig',
    title: '广告管理 - 模块配置',
  },
  '/module/friendlink/config': {
    configFields: [FRONTEND_DOMAIN],
    description: '友情链接模块基础信息与访问配置',
    getUrl: '/friendlink/getConfig',
    saveUrl: '/friendlink/saveConfig',
    title: '友情链接 - 模块配置',
  },
  '/module/guestbook/config': {
    configFields: [
      FRONTEND_DOMAIN,
      { component: 'input', field: 'list_path', label: '列表页路径' },
    ],
    description: '留言管理模块基础信息与访问配置',
    getUrl: '/guestbook/getConfig',
    saveUrl: '/guestbook/saveConfig',
    title: '留言管理 - 模块配置',
  },
  '/module/page/config': {
    configFields: [
      FRONTEND_DOMAIN,
      { component: 'input', field: 'detail_path', label: '详情页路径' },
    ],
    description: '单页面管理模块基础信息与访问配置',
    getUrl: '/page/getConfig',
    saveUrl: '/page/saveConfig',
    title: '单页面管理 - 模块配置',
  },
  '/module/content/config': {
    configFields: [
      FRONTEND_DOMAIN,
      { component: 'input', field: 'detail_path', label: '详情页路径' },
      { component: 'input', field: 'list_path', label: '列表页路径' },
    ],
    description: '内容管理模块基础信息与访问配置',
    getUrl: '/content/getConfig',
    saveUrl: '/content/saveConfig',
    title: '内容管理 - 模块配置',
  },
  '/module/miniapp/config': {
    configFields: [
      { component: 'input', field: 'config.miniapp_name', label: '小程序名称' },
      { component: 'input', field: 'config.miniapp_appid', label: 'AppID' },
      { component: 'password', field: 'config.miniapp_appsecret', label: 'AppSecret' },
      {
        component: 'switch',
        defaultValue: true,
        field: 'config.use_wujie',
        label: '启用无界微前端',
      },
      FRONTEND_DOMAIN,
    ],
    description: '微信小程序模块基础信息与访问配置',
    getUrl: '/miniappconfig/getConfig',
    saveUrl: '/miniappconfig/saveConfig',
    title: '微信小程序 - 模块配置',
  },
};
