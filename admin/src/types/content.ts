/**
 * 内容管理相关类型定义
 */

export interface ContentItem {
  id: number; title: string; subtitle?: string; catid: number; thumb?: string;
  description?: string; content?: string; seo_title?: string; seo_keywords?: string;
  seo_description?: string; flag?: string; status: number; listorder: number;
  author?: string; source?: string; inputtime?: number; updatetime?: number;
  access_info?: { allowed: boolean; reason: string; preview: any }
}

export interface ContentFormData {
  title: string; subtitle?: string; catid: number; thumb?: string;
  description?: string; content?: string; seo_title?: string; seo_keywords?: string;
  seo_description?: string; flag?: string[]; status: number; listorder: number;
  author?: string; source?: string
}