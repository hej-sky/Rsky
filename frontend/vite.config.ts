import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import AutoImport from 'unplugin-auto-import/vite'
import Components from 'unplugin-vue-components/vite'
import { ElementPlusResolver } from 'unplugin-vue-components/resolvers'
import { fileURLToPath, URL } from 'node:url'
import compression from 'vite-plugin-compression'
import { visualizer } from 'rollup-plugin-visualizer'

/**
 * Frontend 前端 Vite 配置
 *
 * 修复点：
 * - P1-23: Element Plus 按需引入
 * - P1-17: manualChunks 细粒度分包（vue / element-plus / vendor）
 * - P1-20: 生产模式移除 console.log/warn/error
 * - P1-26: 生产模式生成 .gz 文件
 * - P1-15: API baseURL 不硬编码，由环境变量注入
 */
export default defineConfig(({ command, mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const isProd = mode === 'production'
  const dropConsole = env.VITE_DROP_CONSOLE === 'true' || isProd

  return {
    plugins: [
      vue(),
      // 修复 P1-23: Element Plus 按需引入
      AutoImport({
        resolvers: [ElementPlusResolver()],
        imports: ['vue', 'vue-router', 'pinia'],
        dts: 'src/auto-imports.d.ts'
      }),
      Components({
        resolvers: [ElementPlusResolver()],
        dts: 'src/components.d.ts'
      }),
      isProd && compression({
        algorithm: 'gzip',
        ext: '.gz',
        threshold: 1024,
        deleteOriginFile: false
      }),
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
          pure_funcs: isProd ? ['console.log', 'console.warn', 'console.info', 'console.debug'] : []
        }
      },
      rollupOptions: {
        output: {
          // 修复 P1-17: 细粒度分包
          manualChunks: (id) => {
            if (id.includes('node_modules')) {
              if (id.includes('element-plus')) return 'element-plus'
              if (id.includes('@vue') || id.includes('/vue/') || id.includes('vue-router') || id.includes('pinia') || id.includes('vue-demi')) return 'vue'
              if (id.includes('axios')) return 'axios'
              if (id.includes('dompurify')) return 'dompurify'
              return 'vendor'
            }
          }
        }
      },
      chunkSizeWarningLimit: 1000
    },
    server: {
      port: 5174,
      proxy: {
        '/api/v1': {
          target: env.VITE_PROXY_TARGET || 'http://localhost:8000',
          changeOrigin: true
        }
      }
    },
    define: {
      __VITE_API_BASE_URL__: JSON.stringify(env.VITE_API_BASE_URL || '')
    }
  }
})
