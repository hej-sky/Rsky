import type { RouteRecordStringComponent } from '@vben/types';

import { requestClient } from '#/api/request';

/** 后端菜单树节点 */
export interface RskyMenuNode {
  children?: RskyMenuNode[];
  component?: string;
  icon?: null | string;
  id: number;
  name: string;
  parent_id?: number;
  path?: string;
  sort?: number;
  status?: number;
}

/** Element Plus 图标名 -> Iconify (ant-design) 图标名 */
const ICON_MAP: Record<string, string> = {
  Ad: 'ant-design:font-size-outlined',
  Connection: 'ant-design:api-outlined',
  Cellphone: 'ant-design:mobile-outlined',
  Document: 'ant-design:file-text-outlined',
  Goods: 'ant-design:tags-outlined',
  Grid: 'ant-design:appstore-outlined',
  House: 'ant-design:dashboard-outlined',
  Link: 'ant-design:link-outlined',
  MagicStick: 'ant-design:thunderbolt-outlined',
  Navigation: 'ant-design:compass-outlined',
  Setting: 'ant-design:setting-outlined',
  Tickets: 'ant-design:message-outlined',
  User: 'ant-design:team-outlined',
};

function mapIcon(icon?: null | string): string {
  if (!icon) return 'ant-design:appstore-outlined';
  return ICON_MAP[icon] || 'ant-design:appstore-outlined';
}

function normalizePath(path = ''): string {
  return path.replace(/^\/+|\/+$/g, '');
}

function toComponentPath(path = ''): string {
  return `/rsky/${normalizePath(path)}.vue`;
}

/** 将后端菜单树转换为 Vben 后端模式路由 */
function mapMenuNode(
  node: RskyMenuNode,
  siblings: RskyMenuNode[] = [],
): RouteRecordStringComponent {
  const children = node.children ?? [];
  const isGroup = children.length > 0 || !normalizePath(node.path);
  const rawPath = normalizePath(node.path);
  const hasDuplicatePath =
    !isGroup &&
    siblings.some((item) => item.id !== node.id && normalizePath(item.path) === rawPath);

  const path = isGroup
    ? `rsky-group-${node.id}`
    : hasDuplicatePath
      ? `${rawPath}-${node.id}`
      : rawPath;

  return {
    name: isGroup ? `RskyGroup${node.id}` : `RskyMenu${node.id}`,
    path,
    component: isGroup ? 'BasicLayout' : toComponentPath(node.path),
    meta: {
      title: node.name,
      icon: mapIcon(node.icon),
      order: node.sort ?? 0,
    },
    ...(children.length > 0
      ? { children: children.map((child) => mapMenuNode(child, children)) }
      : {}),
  };
}

/**
 * 获取当前登录用户授权菜单（后端模式路由）
 */
export async function getAllMenusApi(): Promise<RouteRecordStringComponent[]> {
  const tree = await requestClient.get<RskyMenuNode[]>('/menu/authorizedTree');
  return (tree || []).map((node) => mapMenuNode(node, tree));
}
