import type { UserInfo } from '@vben/types';

import { requestClient } from '#/api/request';

/** 后端 /auth/info 返回的管理员信息 */
export interface RskyAdminInfo {
  avatar?: string;
  email?: string;
  id: number;
  mobile?: string;
  nickname?: string;
  permissions?: string[];
  role?: { id: number; name: string };
  role_id?: number;
  role_name?: string;
  status?: number;
  username: string;
}

/**
 * 获取当前登录管理员信息，并映射为 Vben 用户信息
 */
export async function getUserInfoApi(): Promise<UserInfo> {
  const data = await requestClient.get<RskyAdminInfo>('/auth/info');
  const roleName = data.role?.name || data.role_name || '管理员';
  return {
    avatar: data.avatar || '',
    desc: roleName,
    homePath: '/dashboard',
    realName: data.nickname || data.username,
    roles: [roleName],
    token: '',
    userId: String(data.id),
    username: data.username,
    // 保留后端原始字段供页面使用
    email: data.email,
    mobile: data.mobile,
    permissions: data.permissions ?? [],
    roleId: data.role_id ?? data.role?.id,
    roleName,
  } as UserInfo;
}

/**
 * 获取当前用户的权限编码列表
 */
export async function getAccessCodesApi(): Promise<string[]> {
  const data = await requestClient.get<RskyAdminInfo>('/auth/info');
  return data?.permissions ?? [];
}
