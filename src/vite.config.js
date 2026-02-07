import { defineConfig, loadEnv } from 'vite'
import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'

export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')

  return {
    server: {
      host: '0.0.0.0', // still needed inside Docker
      port: 5173,
      strictPort: true,
      watch: {
        usePolling: true,
      },
      // Remove the broken proxy block unless you really need it.
      // Vite already connects to Laravel over APP_URL.
    },
    plugins: [
      laravel({
        input: ['resources/css/app.css', 'resources/js/app.js'],
        refresh: true,
        devServer: {
          host: env.VITE_DEV_SERVER_HOST || 'localhost',
          port: 5173,
        },
      }),
      vue(),
    ],
  }
})