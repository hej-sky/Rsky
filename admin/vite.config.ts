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
                }
            }
        }
    }
})
