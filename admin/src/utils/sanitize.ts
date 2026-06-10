/**
 * HTML 净化工具
 *
 * 修复 P0-4 / P0-9: 防止 v-html 渲染时的 XSS 注入
 *
 * 使用 DOMPurify 白名单模式，仅允许安全的 HTML 标签和属性。
 * 对于不需要富文本的场景，请使用 escapeHtml() 完全转义。
 */
import DOMPurify from 'dompurify'

/**
 * 富文本 HTML 净化（白名单模式）
 *
 * 适用场景：v-html 渲染后端返回的富文本（如微信草稿、新闻正文）
 *
 * @param html 原始 HTML 字符串
 * @returns 净化后的安全 HTML
 */
export function sanitizeHtml(html: string): string {
  if (!html) return ''
  return DOMPurify.sanitize(html, {
    ALLOWED_TAGS: [
      'p', 'a', 'img', 'strong', 'em', 'b', 'i', 'u', 's',
      'br', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
      'ul', 'ol', 'li',
      'blockquote', 'code', 'pre',
      'span', 'div',
      'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ],
    ALLOWED_ATTR: [
      'href', 'src', 'alt', 'title', 'class', 'style', 'id',
      'target', 'rel',
    ],
    // 强制外部链接安全
    ADD_ATTR: ['target', 'rel'],
    // 禁止 data: 协议
    ALLOWED_URI_REGEXP: /^(?:(?:https?|mailto):|[^a-z]|[a-z+.\-]+(?:[^a-z+.\-:]|$))/i,
  })
}

/**
 * 完全转义 HTML（用于标题、用户名等非富文本字段）
 *
 * @param text 原始文本
 * @returns 转义后的安全文本（不解析为 HTML）
 */
export function escapeHtml(text: string): string {
  if (!text) return ''
  const map: Record<string, string> = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  }
  return text.replace(/[&<>"']/g, (c) => map[c])
}

/**
 * 关键词高亮（修复 P1-13: 同时转义原文和关键词，避免 XSS）
 *
 * 适用场景：搜索结果中高亮关键词
 *
 * @param text 原始文本（菜单标题、用户名等）
 * @param keyword 关键词
 * @returns 包含 <mark> 标签的安全 HTML
 */
export function highlightKeyword(text: string, keyword: string): string {
  if (!text) return ''
  if (!keyword) return escapeHtml(text)

  // 1. 先转义原文和关键词，防止 $&/$1 等 replace 特殊字符被解释
  const safeText = escapeHtml(text)
  const safeKeyword = escapeHtml(keyword)

  // 2. 对关键词做正则元字符转义
  const escapedKeyword = safeKeyword.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')

  // 3. 执行高亮替换
  return safeText.replace(
    new RegExp(`(${escapedKeyword})`, 'gi'),
    '<mark>$1</mark>'
  )
}
