/**
 * admin-cdn 页面移植构建脚本
 *
 * 目标：把 /admin/（admin/src/views 下的 Vue 页面）编译成 admin-cdn 可直接加载的
 * ES Module 页面组件，让 /admin-cdn/ 的每个菜单页与 /admin/ 保持同一份模板、样式与功能。
 *
 * 产物（提交入库）：
 *   backend/public/admin-cdn/js/admin-port/
 *     views/<ViewName>.js          每个页面的入口模块（默认导出 Vue 组件）
 *     chunks/*.js                  共享代码块（composables / api / 组件 / 富文本等）
 *     style.css                    所有页面样式的合集
 *     shims/vue.js|element-plus.js|icons.js|vue-router.js   运行时垫片（importmap 目标）
 *     admin.css                    admin/src/styles/index.css 的拷贝（全局设计规范）
 *
 * 用法： node tool/admin-port/build.mjs
 * 依赖： admin/node_modules（vite、@vitejs/plugin-vue、unplugin-* 等）
 */
import fs from 'node:fs'
import path from 'node:path'
import vm from 'node:vm'
import { fileURLToPath, pathToFileURL } from 'node:url'

const here = path.dirname(fileURLToPath(import.meta.url))
const repoRoot = path.resolve(here, '..', '..')
const adminDir = path.join(repoRoot, 'admin')
const publicDir = path.join(repoRoot, 'backend', 'public')
const libsDir = path.join(publicDir, 'static', 'libs')
const outDir = path.join(publicDir, 'admin-cdn', 'js', 'admin-port')
const shimsSrcDir = path.join(here, 'shims')

const log = (...args) => console.log('[admin-port]', ...args)

/* ------------------------------------------------------------------ *
 * 1. 生成「全局对象再导出」垫片（vue / element-plus / icons）
 * ------------------------------------------------------------------ */

function collectVueKeys() {
  const code = fs.readFileSync(path.join(libsDir, 'vue', '3.5.34', 'vue.global.prod.js'), 'utf8')
  const ctx = { console, navigator: { userAgent: '' }, setTimeout, clearTimeout }
  ctx.self = ctx
  ctx.globalThis = ctx
  vm.createContext(ctx)
  vm.runInContext(code, ctx)
  return Object.keys(ctx.Vue || {})
}

function collectIconKeys() {
  const vueCode = fs.readFileSync(path.join(libsDir, 'vue', '3.5.34', 'vue.global.prod.js'), 'utf8')
  const iconCode = fs.readFileSync(path.join(libsDir, 'element-plus-icons', 'index.iife.min.js'), 'utf8')
  const ctx = { console, navigator: { userAgent: '' }, setTimeout, clearTimeout }
  ctx.self = ctx
  ctx.globalThis = ctx
  vm.createContext(ctx)
  vm.runInContext(vueCode, ctx)
  vm.runInContext(iconCode, ctx)
  return Object.keys(ctx.ElementPlusIconsVue || {})
}

function collectElementPlusKeys() {
  const raw = fs.readFileSync(path.join(libsDir, 'element-plus', 'index.full.js'), 'utf8')
  const names = new Set()
  for (const m of raw.matchAll(/exports\.([A-Za-z_$][A-Za-z0-9_$]*)\s*=/g)) names.add(m[1])
  for (const m of raw.matchAll(/exports\[['"]([A-Za-z_$][A-Za-z0-9_$]*)['"]\]/g)) names.add(m[1])
  return [...names]
}

function writeGlobalShim(file, globalName, keys, extra = '') {
  const lines = []
  lines.push(`/* 自动生成（tool/admin-port/build.mjs）—— 把全局对象 ${globalName} 以 ESM 具名导出 */`)
  lines.push(`const __g = (typeof window !== 'undefined' ? window.${globalName} : undefined) || {}`)
  lines.push(`export default __g`)
  const RESERVED = new Set(
    'break case catch class const continue debugger default delete do else enum export extends false finally for function if import in instanceof new null return super switch this throw true try typeof var void while with yield let static await implements interface package private protected public'.split(' ')
  )
  for (const k of keys) {
    if (!/^[A-Za-z_$][A-Za-z0-9_$]*$/.test(k)) continue
    if (RESERVED.has(k)) continue
    lines.push(`export const ${k} = __g.${k}`)
  }
  if (extra) lines.push(extra)
  fs.writeFileSync(file, lines.join('\n') + '\n', 'utf8')
}

function generateRuntimeShims() {
  const dir = path.join(outDir, 'shims')
  fs.mkdirSync(dir, { recursive: true })
  const vueKeys = collectVueKeys()
  const iconKeys = collectIconKeys()
  const epKeys = collectElementPlusKeys()
  writeGlobalShim(path.join(dir, 'vue.js'), 'Vue', vueKeys)
  writeGlobalShim(path.join(dir, 'element-plus.js'), 'ElementPlus', epKeys)
  writeGlobalShim(path.join(dir, 'icons.js'), 'ElementPlusIconsVue', iconKeys)
  log(`runtime shims: vue ${vueKeys.length} keys, element-plus ${epKeys.length} keys, icons ${iconKeys.length} keys`)

  // admin 全局设计规范样式
  fs.copyFileSync(path.join(adminDir, 'src', 'styles', 'index.css'), path.join(outDir, 'admin.css'))
}

/* ------------------------------------------------------------------ *
 * 2. 收集页面入口
 * ------------------------------------------------------------------ */

const BASE_VIEWS = [
  'Dashboard',
  'AdminList',
  'AdminProfile',
  'RoleList',
  'MenuList',
  'ConfigList',
  'ModuleList',
  'NavList',
  'UserList',
  'OperationLogList',
]
// 子组件（不是独立页面）
const EXCLUDE_FILES = [
  'FieldConfigEditor',
  'FilterConfigEditor',
  'GapTable',
  'ApiRuleForm',
  'CustomApiRuleForm',
  'UserGroupAssignDialog',
  'MiniappPageConfig',
]

function walkVue(dir, out = []) {
  for (const name of fs.readdirSync(dir)) {
    const full = path.join(dir, name)
    const stat = fs.statSync(full)
    if (stat.isDirectory()) walkVue(full, out)
    else if (name.endsWith('.vue')) out.push(full)
  }
  return out
}

function collectEntries() {
  const entries = {}
  for (const name of BASE_VIEWS) {
    const file = path.join(adminDir, 'src', 'views', name + '.vue')
    if (!fs.existsSync(file)) {
      log(`WARN: base view missing: ${name}`)
      continue
    }
    entries[name] = file
  }
  const moduleFiles = walkVue(path.join(adminDir, 'src', 'views', 'modules'))
  for (const file of moduleFiles) {
    const name = path.basename(file, '.vue')
    if (EXCLUDE_FILES.includes(name)) continue
    if (entries[name]) {
      log(`WARN: duplicate view name ${name}, skipped ${file}`)
      continue
    }
    entries[name] = file
  }
  return entries
}

/* ------------------------------------------------------------------ *
 * 3. 调 vite 打包
 * ------------------------------------------------------------------ */

async function runBuild() {
  const vite = await import(pathToFileURL(path.join(adminDir, 'node_modules', 'vite', 'dist', 'node', 'index.js')).href)
  const vuePlugin = (await import(pathToFileURL(path.join(adminDir, 'node_modules', '@vitejs', 'plugin-vue', 'dist', 'index.mjs')).href)).default
  const AutoImport = (await import(pathToFileURL(path.join(adminDir, 'node_modules', 'unplugin-auto-import', 'dist', 'vite.mjs')).href)).default
  const Components = (await import(pathToFileURL(path.join(adminDir, 'node_modules', 'unplugin-vue-components', 'dist', 'vite.mjs')).href)).default
  const { ElementPlusResolver } = await import(
    pathToFileURL(path.join(adminDir, 'node_modules', 'unplugin-vue-components', 'dist', 'resolvers.mjs')).href
  )

  const entries = collectEntries()
  log(`entries: ${Object.keys(entries).length}`)

  const alias = [
    { find: /^@\/utils\/request$/, replacement: path.join(shimsSrcDir, 'request.js') },
    { find: /^@\/stores\/user$/, replacement: path.join(shimsSrcDir, 'user-store.js') },
    { find: /^@\//, replacement: path.join(adminDir, 'src').split(path.sep).join('/') + '/' },
  ]

  const external = ['vue', 'vue-router', 'element-plus', '@element-plus/icons-vue']

  await vite.build({
    root: adminDir,
    configFile: false,
    publicDir: false,
    mode: 'production',
    plugins: [
      vuePlugin(),
      AutoImport({
        imports: ['vue', 'vue-router', 'pinia'],
        resolvers: [ElementPlusResolver()],
        dts: false,
      }),
      Components({
        resolvers: [ElementPlusResolver()],
        dts: false,
      }),
    ],
    resolve: { alias },
    logLevel: 'warn',
    build: {
      outDir,
      emptyOutDir: false,
      cssCodeSplit: false,
      sourcemap: false,
      minify: false,
      target: 'es2020',
      rollupOptions: {
        input: entries,
        external,
        preserveEntrySignatures: 'exports-only',
        output: {
          format: 'es',
          // 把几十个碎 chunk 合并成少数几个聚合包（quill/分享弹窗/vendor/应用代码），
          // 每页只需加载 3-5 个 JS。此前每页 15+ 个小 chunk 并发请求，PHP 内置服务器
          // 并发能力有限，Windows 下会出现 net::ERR_NO_BUFFER_SPACE 导致模块加载失败。
          codeSplitting: {
            groups: [
              { name: 'quill', test: /[\/](@vueup[\/]vue-quill|quill)[\/]/ },
              { name: 'share-dialog', test: /[\/]ShareQrcodeDialog/ },
              { name: 'vendor', test: /[\/]node_modules[\/]/ },
              { name: 'app' },
            ],
          },
          entryFileNames: 'views/[name].js',
          chunkFileNames: 'chunks/[name]-[hash].js',
          assetFileNames: (info) => {
            const n = info.name || info.names?.[0] || ''
            if (n.endsWith('.css')) return 'style.css'
            return 'assets/[name]-[hash][extname]'
          },
        },
      },
    },
  })
  log('vite build done')
}

function cleanOutput() {
  // 清掉上一次构建产物（保留 runtime.js 与 shims 目录：前者手写，后者由 generateRuntimeShims 重写）
  for (const name of ['views', 'chunks']) {
    fs.rmSync(path.join(outDir, name), { recursive: true, force: true })
  }
  fs.rmSync(path.join(outDir, 'style.css'), { force: true })
}

generateRuntimeShims()
cleanOutput()
await runBuild()