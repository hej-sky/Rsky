import { defineConfig } from '@vben/vite-config';

export default defineConfig(async () => {
  return {
    application: {},
    vite: {
      resolve: {
        dedupe: ['vue-router'],
      },
      server: {
        // 开发服务器以 /vben-admin/ 访问，与后端静态托管路径一致
        proxy: {
          '/api/admin/v1': {
            changeOrigin: true,
            target: 'http://localhost:8000',
            ws: true,
          },
        },
      },
    },
  };
});
