/**
 * 代码生成器模块类型定义
 *
 * 代码生成器（codegen）是一个后台管理工具，
 * 用于通过可视化配置快速生成完整模块：
 * - 后端：Model/Controller/Service/SQL/路由
 * - 前端：Vue 组件（List/Detail/Form）
 * - 安装/卸载SQL
 *
 * 生成的代码遵循 RskyCMS 模块标准，可直接安装为插件。
 */

/** 代码生成配置（核心数据） */
export interface Codegen {
  id: number
  /** 中文模块名 */
  name_zh: string
  /** 英文模块标识（仅英文数字下划线，以英文开头） */
  name_en: string
  /** 数据库表名（含前缀） */
  table_name: string
  /** 模块描述 */
  description?: string
  /** 作者 */
  author?: string
  /** 版本号 */
  version?: string
  /** 关联字段列表 */
  fields?: CodegenField[]
  /** 关联注入点列表 */
  injections?: CodegenInjection[]
  /**
   * 状态机
   * 0=未生成, 1=已生成, 2=已卸载
   */
  status: number
  status_text?: string
  /** 备份信息 */
  backup_path?: string
  inputtime?: number
  updatetime?: number
}

/** 字段配置 */
export interface CodegenField {
  id: number
  codegen_id: number
  /** 字段名（不含表前缀） */
  field_name: string
  /** 中文名称（用于列表表头、表单label） */
  field_label: string
  /** 字段类型（int/varchar/text/datetime/...） */
  field_type: string
  /** 表单类型（input/textarea/select/image/...） */
  form_type: string
  /** 字段长度 */
  field_length?: number
  /** 是否必填 */
  is_required: number
  /** 是否主键 */
  is_primary: number
  /** 是否列表展示 */
  is_list: number
  /** 是否搜索字段 */
  is_search: number
  /** 是否表单字段 */
  is_form: number
  /** 默认值 */
  default_value?: string
  /** 字典类型（form_type=select时） */
  dict_type?: string
  /** 排序 */
  sort: number
}

/** 注入点配置 */
export interface CodegenInjection {
  id: number
  codegen_id: number
  /** 注入位置（file_path:line_number） */
  injection_point: string
  /** 注入代码片段 */
  injection_code: string
  /** 注入描述 */
  description?: string
  /** 排序 */
  sort: number
}

/** 字段类型选项 */
export interface FieldTypeOption {
  value: string
  label: string
  default_form_type: string
}

/** 列表查询参数 */
export interface CodegenListParams {
  page?: number
  limit?: number
  keyword?: string
}
