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

export const WECHAT_CONFIGS: Record<string, CrudConfig> = {
  '/module/wechat/groups': {
    columns: [
      idCol(),
      { dataIndex: 'name', title: '分组名称', width: 180 },
      { dataIndex: 'count', title: '粉丝数量', width: 120 },
      timeCol(),
    ],
    description: '管理微信公众号粉丝分组',
    endpoint: '/wechat/group',
    formFields: [{ component: 'input', field: 'name', label: '分组名称', required: true }],
    title: '分组管理',
  },

  '/module/wechat/menu': {
    columns: [
      idCol(),
      { dataIndex: 'name', title: '菜单名称', width: 160 },
      { dataIndex: 'parent_name', title: '上级菜单', width: 140 },
      { dataIndex: 'type', title: '菜单类型', width: 120 },
      { dataIndex: 'key', title: '菜单KEY', width: 140 },
      { dataIndex: 'url', title: '跳转链接', ellipsis: true },
      { dataIndex: 'sort', title: '排序', width: 90 },
    ],
    description: '配置微信公众号自定义菜单',
    endpoint: '/wechat/menu',
    formFields: [
      { component: 'number', field: 'parent_id', label: '上级菜单ID', defaultValue: 0 },
      { component: 'input', field: 'name', label: '菜单名称', required: true },
      {
        component: 'select',
        field: 'type',
        label: '菜单类型',
        options: [
          { label: '点击', value: 'click' },
          { label: '跳转网页', value: 'view' },
          { label: '扫码推事件', value: 'scancode_push' },
          { label: '小程序', value: 'miniprogram' },
        ],
      },
      { component: 'input', field: 'key', label: '菜单KEY' },
      { component: 'input', field: 'url', label: '跳转链接' },
      { component: 'input', field: 'media_id', label: '素材ID' },
      { component: 'input', field: 'appid', label: '小程序AppID' },
      { component: 'input', field: 'pagepath', label: '小程序页面路径' },
      { component: 'number', field: 'sort', label: '排序', defaultValue: 0 },
    ],
    title: '微信菜单',
  },

  '/module/wechat/auto-reply': {
    columns: [
      { dataIndex: 'keyword', title: '关键词', width: 180 },
      { dataIndex: 'reply_type_text', title: '回复类型', width: 140 },
      { dataIndex: 'reply_content', title: '回复内容', ellipsis: true },
      statusCol(),
    ],
    description: '配置公众号关键词自动回复',
    endpoint: '/wechatautoreply',
    formFields: [
      { component: 'input', field: 'keyword', label: '关键词', required: true },
      {
        component: 'select',
        field: 'reply_type',
        label: '回复类型',
        options: [
          { label: '文本', value: 'text' },
          { label: '图片', value: 'image' },
          { label: '图文', value: 'news' },
        ],
      },
      { component: 'textarea', field: 'reply_content', label: '回复内容' },
      { component: 'input', field: 'media_id', label: '素材ID' },
      statusField(),
    ],
    title: '消息回复',
  },

  '/module/wechat/messages': {
    columns: [
      idCol(),
      { dataIndex: 'from_username', title: '发送者', width: 160 },
      { dataIndex: 'type', title: '消息类型', width: 120 },
      { dataIndex: 'content', title: '消息内容', ellipsis: true },
      timeCol('发送时间'),
    ],
    description: '查看公众号用户消息记录',
    endpoint: '/wechat/message',
    showAdd: false,
    showDelete: false,
    title: '消息管理',
  },

  '/module/wechat/scenes': {
    columns: [
      idCol(),
      { dataIndex: 'name', title: '场景名称', width: 180 },
      { dataIndex: 'scene_id', title: '场景值', width: 120 },
      { dataIndex: 'description', title: '场景描述', ellipsis: true },
      { dataIndex: 'scan_count', title: '扫码次数', width: 100 },
      statusCol(),
      timeCol(),
    ],
    description: '管理带参数二维码场景',
    endpoint: '/wechat/scene',
    formFields: [
      { component: 'input', field: 'name', label: '场景名称', required: true },
      { component: 'number', field: 'scene_id', label: '场景值' },
      { component: 'textarea', field: 'description', label: '场景描述' },
      statusField(),
    ],
    title: '微信场景',
  },

  '/module/wechat/material': {
    columns: [
      idCol(),
      { dataIndex: 'title', title: '素材名称', width: 180 },
      { dataIndex: 'type', title: '素材类型', width: 120 },
      { dataIndex: 'url', title: '素材地址', ellipsis: true },
      { dataIndex: 'media_id', title: '媒体ID', ellipsis: true },
      timeCol('更新时间', 'update_time'),
    ],
    description: '查看公众号永久素材库',
    endpoint: '/wechat/material',
    showAdd: false,
    showDelete: false,
    title: '素材管理',
  },

  '/module/wechat/mass-send': {
    columns: [
      idCol(),
      { dataIndex: 'title', title: '消息标题', width: 180 },
      { dataIndex: 'msg_type_text', title: '消息类型', width: 120 },
      { dataIndex: 'status', title: '发送状态', width: 120 },
      timeCol('发送时间', 'send_time'),
      timeCol(),
    ],
    description: '管理公众号高级群发任务',
    endpoint: '/masssend',
    formFields: [
      { component: 'input', field: 'title', label: '标题', required: true },
      {
        component: 'select',
        field: 'msg_type',
        label: '消息类型',
        options: [
          { label: '图文', value: 'mpnews' },
          { label: '文本', value: 'text' },
          { label: '图片', value: 'image' },
          { label: '视频', value: 'mpvideo' },
        ],
      },
      { component: 'textarea', field: 'content', label: '消息内容' },
      { component: 'input', field: 'send_type', label: '发送方式', defaultValue: 'tag' },
    ],
    title: '高级群发',
  },

  '/module/wechat/users': {
    columns: [
      idCol(),
      { dataIndex: 'openid', title: 'OpenID', ellipsis: true },
      { dataIndex: 'nickname', title: '昵称', width: 160 },
      { dataIndex: 'sex_text', title: '性别', width: 90 },
      { dataIndex: 'subscribe_time', title: '关注时间', width: 180 },
      { dataIndex: 'status_text', title: '状态', width: 100 },
    ],
    description: '查看与管理公众号粉丝',
    endpoint: '/wechatuser',
    searchFields: [{ component: 'input', field: 'keyword', label: '关键词' }],
    showAdd: false,
    showDelete: false,
    title: '粉丝管理',
  },

  '/module/wechat/custom': {
    columns: [
      idCol(),
      { dataIndex: 'openid', title: 'OpenID', ellipsis: true },
      { dataIndex: 'msg_type', title: '消息类型', width: 120 },
      { dataIndex: 'content', title: '消息内容', ellipsis: true },
      statusCol(),
      timeCol('发送时间'),
    ],
    description: '查看客服消息发送记录',
    listUrl: '/wechat/custom/messages',
    searchFields: [{ component: 'input', field: 'openid', label: 'OpenID' }],
    showAdd: false,
    showDelete: false,
    title: '客服消息',
  },

  '/module/wechat/template': {
    columns: [
      idCol(),
      { dataIndex: 'template_id', title: '模板ID', ellipsis: true },
      { dataIndex: 'title', title: '标题', width: 180 },
      statusCol(),
      timeCol(),
    ],
    addUrl: '/wechat/template/add',
    deleteUrl: '/wechat/template/delete',
    description: '管理模板消息与发送记录',
    editUrl: '/wechat/template/edit',
    endpoint: '/wechat/template',
    formFields: [
      { component: 'input', field: 'template_id', label: '模板ID' },
      { component: 'input', field: 'title', label: '标题', required: true },
      { component: 'textarea', field: 'content', label: '内容' },
      { component: 'textarea', field: 'example', label: '示例' },
    ],
    idInBody: true,
    title: '模板消息',
  },

  '/module/wechat/tags': {
    columns: [
      idCol(),
      { dataIndex: 'tag_id', title: '标签ID（微信）', width: 140 },
      { dataIndex: 'name', title: '标签名称', width: 160 },
      { dataIndex: 'count', title: '粉丝数量', width: 110 },
      { dataIndex: 'created_at', title: '创建时间', width: 180 },
    ],
    addUrl: '/wechat/tag/create',
    deleteUrl: '/wechat/tag/delete',
    description: '管理公众号粉丝标签',
    editUrl: '/wechat/tag/update',
    endpoint: '/wechat/tag',
    formFields: [{ component: 'input', field: 'name', label: '标签名称', required: true }],
    idInBody: true,
    title: '标签管理',
  },

  '/module/wechat/drafts': {
    columns: [
      idCol(),
      { dataIndex: 'title', title: '标题', width: 200 },
      { dataIndex: 'author', title: '作者', width: 120 },
      { dataIndex: 'digest', title: '摘要', ellipsis: true },
      timeCol('更新时间', 'updated_at'),
      { dataIndex: 'media_id', title: '微信media_id', ellipsis: true },
    ],
    addUrl: '/wechat/draft/create',
    deleteUrl: '/wechat/draft/delete',
    description: '管理公众号图文草稿箱',
    editUrl: '/wechat/draft/update',
    endpoint: '/wechat/draft',
    formFields: [
      { component: 'input', field: 'title', label: '标题', required: true },
      { component: 'input', field: 'author', label: '作者' },
      { component: 'input', field: 'thumb_media_id', label: '封面media_id' },
      { component: 'textarea', field: 'digest', label: '摘要' },
      { component: 'textarea', field: 'content', label: '正文内容' },
      { component: 'input', field: 'content_source_url', label: '原文链接' },
    ],
    idInBody: true,
    title: '草稿箱',
  },

  '/module/wechat/publishes': {
    columns: [
      idCol(),
      { dataIndex: 'title', title: '标题', width: 200 },
      { dataIndex: 'draft_id', title: '草稿ID', width: 100 },
      { dataIndex: 'article_id', title: '文章ID', width: 140 },
      { dataIndex: 'media_id', title: '素材ID', ellipsis: true },
      timeCol('发布时间', 'publish_time'),
    ],
    deleteUrl: '/wechat/publish/delete',
    description: '查看公众号已发布图文',
    endpoint: '/wechat/publish',
    showAdd: false,
    showDelete: false,
    title: '发布管理',
  },
};
