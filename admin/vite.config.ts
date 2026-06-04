import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import AutoImport from 'unplugin-auto-import/vite'
import Components from 'unplugin-vue-components/vite'
import { ElementPlusResolver } from 'unplugin-vue-components/resolvers'
import { fileURLToPath, URL } from 'node:url'
import compression from 'vite-plugin-compression'
import { visualizer } from 'rollup-plugin-visualizer'

/**
 * Admin 前端 Vite 配置
 *
 * 修复点：
 * - P1-14: 代理 CORS 不再无条件设置 `*` + credentials 非法组合
 * - P1-16: Element Plus 按需引入（通过 unplugin-vue-components）
 * - P1-17: manualChunks 细粒度（vue / vue-router / pinia / element-plus / vendor）
 * - P1-20: drop_console 模式由 VITE_DROP_CONSOLE 控制（生产模式默认 true）
 * - P1-26: Gzip 预压缩（生产模式开启 .gz）
 * - P1-15: API baseURL 不再硬编码，从 VITE_API_BASE_URL 读取
 */
export default defineConfig(({ command, mode }) => {
    const env = loadEnv(mode, process.cwd(), '')
    const isProd = mode === 'production'
    const dropConsole = env.VITE_DROP_CONSOLE === 'true' || isProd

    // 修复 P1-14: 代理 CORS 不允许 `*` + credentials 组合
    // 显式透传 origin（来自请求头），不强制覆盖
    const proxyOnProxyRes = (proxyRes: any) => {
        // 透传后端设置的 CORS 头，不要强行覆盖为 `*`（会与 credentials 冲突）
        if (!proxyRes.headers['access-control-allow-origin']) {
            proxyRes.headers['access-control-allow-origin'] = proxyRes.headers['origin'] || ''
        }
    }

    return {
        plugins: [
            vue(),
            // 修复 P1-16: Element Plus 按需引入
            AutoImport({
                resolvers: [ElementPlusResolver()],
                imports: ['vue', 'vue-router', 'pinia'],
                dts: 'src/auto-imports.d.ts'
            }),
            Components({
                resolvers: [ElementPlusResolver()],
                dts: 'src/components.d.ts'
            }),
            // 修复 P1-26: 生产模式生成 .gz 静态文件，配合 Nginx gzip_static 提升首屏速度
            isProd && compression({
                algorithm: 'gzip',
                ext: '.gz',
                threshold: 1024,
                deleteOriginFile: false
            }),
            // 打包分析（按需启用：ANALYZE=true npm run build:prod）
            env.ANALYZE === 'true' && visualizer({ filename: 'dist/stats.html', gzipSize: true })
        ].filter(Boolean),
        base: env.VITE_BASE_PATH || '/',
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url))
            }
        },
        build: {
            outDir: 'dist',
            assetsDir: './static',
            sourcemap: !isProd,
            minify: 'terser',
            terserOptions: {
                compress: {
                    drop_console: dropConsole,
                    drop_debugger: dropConsole,
                    // 修复 P1-20: 移除生产 console.log/warn/error
                    pure_funcs: isProd ? ['console.log', 'console.warn', 'console.info', 'console.debug'] : []
                }
            },
            rollupOptions: {
                output: {
                    // 修复 P1-17: 细粒度分包，减少首屏 JS 体积
                    manualChunks: (id) => {
                        if (id.includes('node_modules')) {
                            if (id.includes('element-plus')) return 'element-plus'
                            if (id.includes('@vue') || id.includes('/vue/') || id.includes('vue-router') || id.includes('pinia') || id.includes('vue-demi')) return 'vue'
                            if (id.includes('axios')) return 'axios'
                            if (id.includes('dompurify')) return 'dompurify'
                            if (id.includes('echarts') || id.includes('chart')) return 'chart'
                            return 'vendor'
                        }
                    }
                }
            },
            chunkSizeWarningLimit: 1000
        },
        server: {
            port: 5173,
            proxy: {
                '/api/admin/v1': {
                    target: env.VITE_PROXY_TARGET || 'http://localhost:8000',
                    changeOrigin: true,
                    configure: (proxy) => {
                        proxy.on('proxyRes', proxyOnProxyRes)
                    }
                }
            }
        },
        // 修复 P1-15: 修复缺省代理目标警告
        define: {
            // 通过 define 注入环境变量，避免代码内 hardcode
            __VITE_API_BASE_URL__: JSON.stringify(env.VITE_API_BASE_URL || '')
        }
    }
})
