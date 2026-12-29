import type { Locale } from 'ant-design-vue/es/locale';

import type { App } from 'vue';

import type { LocaleSetupOptions } from '@vben/locales';

import {
  $t,
  setupI18n as coreSetup,
  createDayjsLocale,
  createMessageLoader,
  createUiLocale,
  defineLocaleConfig,
} from '@vben/locales';
import { vxeLocaleAdapter, vxeLocales } from '@vben/plugins/vxe-table/locales';
import {
  preferences,
  preferencesManager,
  updatePreferences,
} from '@vben/preferences';

import dayjs from 'dayjs';

const { adapter: ui, locale: antdLocale } = createUiLocale<Locale>();

const localeConfig = defineLocaleConfig({
  adapters: {
    dayjs: createDayjsLocale(dayjs.locale),
    ui,
    vxe: vxeLocaleAdapter,
  },
  languages: {
    'zh-CN': {
      label: '简体中文',
      resources: {
        dayjs: () => import('dayjs/locale/zh-cn'),
        ui: () => import('ant-design-vue/es/locale/zh_CN'),
        vxe: vxeLocales['zh-CN'],
      },
    },
    'en-US': {
      label: 'English',
      resources: {
        dayjs: () => import('dayjs/locale/en'),
        ui: () => import('ant-design-vue/es/locale/en_US'),
        vxe: vxeLocales['en-US'],
      },
    },
  },
  loadMessages: createMessageLoader(import.meta.glob('./langs/**/*.json')),
});

export type AppLocale = keyof typeof localeConfig.languages;

async function setupI18n(app: App, options: LocaleSetupOptions = {}) {
  await coreSetup(app, {
    ...localeConfig,
    defaultLocale: preferencesManager.getInitialPreferences().app.locale,
    initialLocale: preferences.app.locale,
    // 后端菜单标题（如「友情链接」「模块配置」）是中文原文而非 i18n key，
    // Vben 的侧栏/标签页/面包屑都会对标题调用 $t，缺失词条时直接展示原文即可；
    // 这里只静默这类中文原文，真正的翻译键缺失仍保留开发期告警。
    missingWarn: import.meta.env.PROD
      ? false
      : /^(?![^.]*[\u3400-\u9fff])/,
    ...options,
    onLocaleChanged(locale) {
      if (preferences.app.locale !== locale) {
        updatePreferences({ app: { locale } });
      }
      return options.onLocaleChanged?.(locale);
    },
  });
}

export { $t, antdLocale, setupI18n };
