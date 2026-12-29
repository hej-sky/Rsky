import type { VNodeChild } from 'vue';

export type FieldType =
  | 'checkbox'
  | 'date'
  | 'input'
  | 'number'
  | 'password'
  | 'select'
  | 'switch'
  | 'textarea';

export interface CrudOption {
  label: string;
  value: string | number;
}

export interface CrudField {
  component?: FieldType;
  defaultValue?: any;
  field: string;
  label: string;
  options?: CrudOption[];
  /** 动态选项接口（GET，返回数组或 { list: [] }） */
  optionsUrl?: string;
  optionsLabel?: string;
  optionsValue?: string;
  placeholder?: string;
  required?: boolean;
  span?: number;
  props?: Record<string, any>;
  visible?: 'edit' | 'form' | 'search' | 'table';
}

export interface CrudColumn {
  dataIndex: string;
  ellipsis?: boolean;
  key?: string;
  render?: (value: any, record: Record<string, any>) => VNodeChild;
  sorter?: boolean;
  title: string;
  width?: number;
}

export interface CrudConfig {
  /** 新增按钮文案 */
  addText?: string;
  /** 基础接口路径，例如 /admin */
  endpoint: string;
  /** 表单字段（默认取 fields 中 visible 包含 form/edit 的字段） */
  formFields?: CrudField[];
  /** 新增接口，默认 ${endpoint}/add */
  addUrl?: string;
  /** 批量删除接口，默认 ${endpoint}/batchDelete */
  batchDeleteUrl?: string;
  /** 列表接口，默认 ${endpoint}/list */
  listUrl?: string;
  /** 编辑接口，默认 ${endpoint}/edit/:id */
  editUrl?: string;
  /** 删除接口，默认 ${endpoint}/delete/:id */
  deleteUrl?: string;
  /** 弹窗宽度 */
  modalWidth?: number;
  /** 页面说明 */
  description?: string;
  /** 页面标题 */
  title: string;
  /** 表格列 */
  columns: CrudColumn[];
  /** 是否可多选（用于批量删除） */
  rowSelection?: boolean;
  /** 行主键 */
  rowKey?: string;
  /** 编辑/删除将主键放在请求体中（部分微信接口使用 { id } 而非 /:id） */
  idInBody?: boolean;
  /** 搜索字段 */
  searchFields?: CrudField[];
  /** 提交前转换表单数据 */
  beforeSubmit?: (values: Record<string, any>, isEdit: boolean) => Record<string, any>;
  /** 响应数据转换 */
  transformList?: (raw: any) => { list: Record<string, any>[]; total: number };
  /** 额外请求参数 */
  fixedParams?: Record<string, any>;
  /** 是否显示新增按钮 */
  showAdd?: boolean;
  /** 是否显示删除按钮 */
  showDelete?: boolean;
  /** 操作列额外按钮（返回 VNode 数组） */
  extraActions?: (record: Record<string, any>, reload: () => Promise<void>) => any[];
}

export const STATUS_OPTIONS: CrudOption[] = [
  { label: '启用', value: 1 },
  { label: '禁用', value: 0 },
];
