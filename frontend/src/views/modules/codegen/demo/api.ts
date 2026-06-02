/**
 * 代码生成器 API 封装
 *
 * ⚠️ 注意：代码生成器是后台管理工具，所有 API 仅在 admin 后台调用。
 * 前台业务不需要调用这些 API。
 *
 * 此处仅作为代码生成器模块的完整 API 演示，
 * 供开发者在使用代码生成器时参考前端调用方式。
 *
 * 使用示例（仅在 admin 后台）：
 * ```ts
 * import { getCodegenList, generateCode, previewCode } from '@/views/modules/codegen/demo/api'
 * ```
 */
import request from '@/utils/request'
import type {
  Codegen,
  CodegenListParams,
  CodegenField,
} from './types'

/* ============================================================
 * 配置管理
 * ============================================================ */

/**
 * 获取代码生成配置列表（分页）
 *
 * 支持按中英文名、表名模糊搜索
 */
export function getCodegenList(
  params?: CodegenListParams,
): Promise<{ data: { list: Codegen[]; total: number } }> {
  return request({
    url: '/codegen/list',
    method: 'get',
    params,
  })
}

/**
 * 获取代码生成配置详情
 *
 * @param id 配置ID
 */
export function getCodegenDetail(id: number): Promise<{ data: Codegen }> {
  return request({
    url: `/codegen/detail/${id}`,
    method: 'get',
  })
}

/**
 * 新增代码生成配置
 *
 * @param data 配置数据
 */
export function addCodegen(data: Partial<Codegen>): Promise<{ data: Codegen }> {
  return request({
    url: '/codegen/add',
    method: 'post',
    data,
  })
}

/**
 * 修改代码生成配置
 *
 * @param id 配置ID
 * @param data 配置数据
 */
export function updateCodegen(
  id: number,
  data: Partial<Codegen>,
): Promise<{ data: null }> {
  return request({
    url: `/codegen/edit/${id}`,
    method: 'post',
    data,
  })
}

/**
 * 删除代码生成配置
 *
 * ⚠️ 仅 status=0（未生成）和 status=2（已卸载）状态可删除
 *
 * @param id 配置ID
 */
export function deleteCodegen(id: number): Promise<{ data: null }> {
  return request({
    url: `/codegen/delete/${id}`,
    method: 'post',
  })
}

/* ============================================================
 * 字段管理
 * ============================================================ */

/**
 * 获取字段列表（按配置ID）
 *
 * @param codegenId 代码生成配置ID
 */
export function getCodegenFields(
  codegenId: number,
): Promise<{ data: CodegenField[] }> {
  return request({
    url: `/codegen/fields/${codegenId}`,
    method: 'get',
  })
}

/**
 * 保存字段配置
 *
 * @param codegenId 代码生成配置ID
 * @param fields 字段列表
 */
export function saveCodegenFields(
  codegenId: number,
  fields: CodegenField[],
): Promise<{ data: null }> {
  return request({
    url: `/codegen/fields/${codegenId}`,
    method: 'post',
    data: { fields },
  })
}

/* ============================================================
 * 代码生成
 * ============================================================ */

/**
 * 生成代码
 *
 * 根据配置生成完整模块的代码文件并写入到指定目录。
 * 生成后状态变为 1（已生成）。
 *
 * @param id 配置ID
 */
export function generateCode(id: number): Promise<{
  data: {
    files: string[]             // 生成的相对文件路径
    backup_id?: number          // 备份ID（用于回滚）
  }
  message: string
}> {
  return request({
    url: `/codegen/generate/${id}`,
    method: 'post',
  })
}

/**
 * 预览代码（不实际生成）
 *
 * 返回每个文件的完整内容，前端可在编辑器中展示
 *
 * @param id 配置ID
 */
export function previewCode(id: number): Promise<{
  data: Array<{
    file_path: string
    content: string
  }>
}> {
  return request({
    url: `/codegen/preview/${id}`,
    method: 'get',
  })
}

/**
 * 卸载已生成的代码
 *
 * 清理已生成的文件、数据库表，并将状态变为 2（已卸载）。
 *
 * @param id 配置ID
 */
export function uninstallCodegen(id: number): Promise<{ data: null }> {
  return request({
    url: `/codegen/uninstall/${id}`,
    method: 'post',
  })
}

/* ============================================================
 * 备份管理
 * ============================================================ */

/**
 * 获取备份列表
 */
export function getBackupList(): Promise<{ data: any }> {
  return request({
    url: '/codegen/backup/list',
    method: 'get',
  })
}

/**
 * 恢复备份
 *
 * @param backupId 备份ID
 */
export function restoreBackup(backupId: number): Promise<{ data: null }> {
  return request({
    url: `/codegen/backup/restore/${backupId}`,
    method: 'post',
  })
}
