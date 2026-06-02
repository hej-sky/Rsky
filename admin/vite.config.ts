import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import { fileURLToPath, URL } from 'node:url'

export default defineConfig(({ command, mode }) => {
    const env = loadEnv(mode, process.cwd(), '')
    const dropConsole = env.VITE_DROP_CONSOLE === 'true'
    
    return {
        plugins: [vue()],
        base: env.VITE_BASE_PATH || '/',
        resolve: {
            alias: {
                '@': fileURLToPath(new URL('./src', import.meta.url))
            }
        },
        build: {
            outDir: 'dist',
            assetsDir: './static',
            sourcemap: false,
            minify: 'terser',
            terserOptions: {
                compress: {
                    drop_console: dropConsole,
                    drop_debugger: dropConsole
                }
            },
            rollupOptions: {
                output: {
                    manualChunks: (id) => {
                        if (id.includes('element-plus')) {
                            return 'element-plus'
                        }
                        if (id.includes('node_modules')) {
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
                        proxy.on('proxyRes', (proxyRes, req, res) => {
                            // 确保后端响应的CORS头正确传递给浏览器
                            proxyRes.headers['Access-Control-Allow-Origin'] = proxyRes.headers['Access-Control-Allow-Origin'] || '*'
                            proxyRes.headers['Access-Control-Allow-Methods'] = proxyRes.headers['Access-Control-Allow-Methods'] || 'GET,POST,PUT,DELETE,PATCH,OPTIONS'
                            proxyRes.headers['Access-Control-Allow-Headers'] = proxyRes.headers['Access-Control-Allow-Headers'] || 'Content-Type,Authorization,X-Requested-With'
                            proxyRes.headers['Access-Control-Allow-Credentials'] = 'true'
                        })
                    }
                }
            }
        }
    }
})
