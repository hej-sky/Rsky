import type { CrudConfig } from '../components/types';

import { STATUS_OPTIONS } from '../components/types';

const timeCol = (title = '创建时间', dataIndex = 'create_time') => ({
  dataIndex,
  title,
  width: 180,
});

export const GOVERNANCE_CONFIGS: Record<string, CrudConfig> = {
  '/module/governance/standard/list': {
    columns: [
      { dataIndex: 'code', title: '条款编号', width: 140 },
      { dataIndex: 'title', title: '条款标题', width: 200 },
      { dataIndex: 'scope', title: '适用范围', width: 140 },
      { dataIndex: 'status', title: '状态', width: 100 },
      { dataIndex: 'creator_id', title: '创建人', width: 100 },
      timeCol(),
    ],
    description: '管理规范治理条款与标准',
    endpoint: '/governance/standards',
    formFields: [
      { component: 'input', field: 'code', label: '条款编号', required: true },
      { component: 'input', field: 'title', label: '条款标题', required: true },
      { component: 'input', field: 'scope', label: '适用范围' },
      { component: 'textarea', field: 'content', label: '条款内容' },
      { component: 'select', defaultValue: 1, field: 'status', label: '状态', options: STATUS_OPTIONS },
    ],
    title: '规范标准',
  },

  '/module/governance/defect/list': {
    columns: [
      { dataIndex: 'code', title: '缺陷编号', width: 140 },
      { dataIndex: 'title', title: '缺陷标题', width: 200 },
      { dataIndex: 'module', title: '所属模块', width: 140 },
      { dataIndex: 'severity', title: '严重程度', width: 120 },
      { dataIndex: 'status', title: '状态', width: 100 },
      timeCol(),
    ],
    description: '跟踪代码缺陷与修复验证',
    endpoint: '/governance/defects',
    formFields: [
      { component: 'input', field: 'code', label: '缺陷编号', required: true },
      { component: 'input', field: 'title', label: '缺陷标题', required: true },
      { component: 'input', field: 'module', label: '所属模块' },
      { component: 'input', field: 'location', label: '代码位置' },
      {
        component: 'select',
        field: 'severity',
        label: '严重程度',
        options: [
          { label: '严重', value: 'critical' },
          { label: '高', value: 'high' },
          { label: '中', value: 'medium' },
          { label: '低', value: 'low' },
        ],
      },
      { component: 'textarea', field: 'phenomenon', label: '现象描述' },
      { component: 'textarea', field: 'before_result', label: '修复前结果' },
      { component: 'textarea', field: 'after_result', label: '修复后结果' },
      { component: 'textarea', field: 'verify_steps', label: '验证步骤' },
      { component: 'select', defaultValue: 1, field: 'status', label: '状态', options: STATUS_OPTIONS },
    ],
    title: '缺陷管理',
  },

  '/module/governance/vulnerability/list': {
    columns: [
      { dataIndex: 'code', title: '漏洞编号', width: 140 },
      { dataIndex: 'title', title: '漏洞标题', width: 200 },
      { dataIndex: 'category', title: '漏洞类别', width: 140 },
      { dataIndex: 'risk_level', title: '风险等级', width: 120 },
      { dataIndex: 'status', title: '状态', width: 100 },
      timeCol(),
    ],
    description: '管理安全漏洞与风险扫描记录',
    endpoint: '/governance/vulnerabilities',
    formFields: [
      { component: 'input', field: 'code', label: '漏洞编号', required: true },
      { component: 'input', field: 'title', label: '漏洞标题', required: true },
      { component: 'input', field: 'category', label: '漏洞类别' },
      {
        component: 'select',
        field: 'risk_level',
        label: '风险等级',
        options: [
          { label: '严重', value: 'critical' },
          { label: '高危', value: 'high' },
          { label: '中危', value: 'medium' },
          { label: '低危', value: 'low' },
        ],
      },
      { component: 'input', field: 'location', label: '代码位置' },
      { component: 'textarea', field: 'description', label: '漏洞描述' },
      { component: 'select', defaultValue: 1, field: 'status', label: '状态', options: STATUS_OPTIONS },
    ],
    title: '漏洞管理',
  },

  '/module/governance/report/list': {
    columns: [
      { dataIndex: 'code', title: '报告编号', width: 140 },
      { dataIndex: 'scope', title: '检查范围', width: 160 },
      timeCol('检查时间', 'check_time'),
      { dataIndex: 'overall_result', title: '总体结论', width: 140 },
    ],
    deleteUrl: '/governance/delivery/reports/delete/:id',
    description: '查看规范治理交付报告',
    endpoint: '/governance/delivery/reports',
    listUrl: '/governance/delivery/reports',
    showAdd: false,
    title: '交付报告',
  },

  '/module/governance/quality-gate': {
    columns: [
      { dataIndex: 'code', title: '门禁编号', width: 140 },
      { dataIndex: 'title', title: '门禁名称', width: 200 },
      { dataIndex: 'status', title: '状态', width: 100 },
      timeCol(),
    ],
    description: '查看质量门禁检查结果',
    endpoint: '/governance/delivery',
    listUrl: '/governance/delivery/gate-result',
    showAdd: false,
    showDelete: false,
    title: '质量门禁',
  },

  '/module/governance/analysis-page': {
    columns: [
      { dataIndex: 'code', title: '条款编号', width: 140 },
      { dataIndex: 'title', title: '条款标题', width: 200 },
      { dataIndex: 'scope', title: '适用范围', width: 140 },
      { dataIndex: 'status', title: '状态', width: 100 },
    ],
    description: '查看规范条款差距分析',
    endpoint: '/governance/standards',
    listUrl: '/governance/standards/gaps',
    showAdd: false,
    showDelete: false,
    title: '规范分析',
  },
};
