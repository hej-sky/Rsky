import {
  appCopyrightPreferences,
  defineOverridesPreferences,
  definePreferencesExtension,
} from '@vben/preferences';

interface WebAntdPreferencesExtension {
  defaultTableSize: number;
  enableFormFullscreen: boolean;
  reportTitle: string;
  tenantMode: 'multi' | 'single';
}

/**
 * RskyCMS Vben 后台偏好设置
 * 对齐 /admin/ 的品牌紫视觉与后端菜单驱动模式
 */
export const overridesPreferences = defineOverridesPreferences({
  app: {
    accessMode: 'backend',
    name: 'RskyCMS',
    defaultHomePath: '/dashboard',
    authPageLayout: 'panel-right',
    enableRefreshToken: false,
    loginExpiredMode: 'page',
    locale: 'zh-CN',
  },
  copyright: {
    ...appCopyrightPreferences,
    companyName: 'RskyCMS',
    companySiteLink: '',
    date: '2026',
    enable: false,
    icp: '京ICP备10039013号',
    icpLink: 'https://beian.miit.gov.cn/',
  },
  logo: {
    source: '/vben-admin/logo.svg',
    showText: true,
  },
  theme: {
    builtinType: 'default',
    colorPrimary: 'hsl(262 83% 58%)',
    mode: 'light',
    radius: '0.5',
  },
  navigation: {
    accordion: true,
  },
  sidebar: {
    width: 224,
  },
  tabbar: {
    enable: true,
    persist: true,
  },
});

export const preferencesExtension =
  definePreferencesExtension<WebAntdPreferencesExtension>({
    tabLabel: 'preferences.antd.tabLabel',
    title: 'preferences.antd.title',
    fields: [
      {
        component: 'switch',
        defaultValue: true,
        key: 'enableFormFullscreen',
        label: 'preferences.antd.fields.enableFormFullscreen.label',
        tip: 'preferences.antd.fields.enableFormFullscreen.tip',
      },
      {
        component: 'select',
        defaultValue: 'single',
        key: 'tenantMode',
        label: 'preferences.antd.fields.tenantMode.label',
        options: [
          {
            label: 'preferences.antd.fields.tenantMode.options.single.label',
            value: 'single',
          },
          {
            label: 'preferences.antd.fields.tenantMode.options.multi.label',
            value: 'multi',
          },
        ],
      },
      {
        component: 'number',
        componentProps: {
          max: 200,
          min: 10,
          step: 10,
        },
        defaultValue: 20,
        key: 'defaultTableSize',
        label: 'preferences.antd.fields.defaultTableSize.label',
      },
      {
        component: 'input',
        defaultValue: '',
        key: 'reportTitle',
        label: 'preferences.antd.fields.reportTitle.label',
        placeholder: 'preferences.antd.fields.reportTitle.placeholder',
      },
    ],
  });
