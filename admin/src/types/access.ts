/**
 * 权限管理相关类型定义
 */

export enum AccessType {
  FREE = 'free',
  MEMBER = 'member',
  GROUP = 'group',
  USER = 'user',
}

export enum ContentType {
  CONTENT = 'content',
  PAGE = 'page',
}

export enum TargetType {
  CATEGORY = 'category',
  CONTENT = 'content',
  PAGE = 'page',
}

export interface AccessConfig {
  content_type: ContentType
  target_id: number
  target_type: TargetType
  access_type: AccessType
  access_value: number[]
  allow_guest_preview: number
  preview_length: number
  is_configured: boolean
}

export interface AccessCheckResult {
  allowed: boolean
  reason: string
  preview: { allowed: boolean; length: number; is_guest?: boolean }
  preview_content?: string
}

export interface UserGroupInfo {
  id: number; name: string; level: number; level_text: string; price_format: string; duration_text: string
}

export interface UserInfo {
  id: number; username: string; nickname: string; vip_status: string
}