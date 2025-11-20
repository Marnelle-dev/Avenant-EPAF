import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import dotenv from 'dotenv';

dotenv.config();

// https://vitejs.dev/config/
export default defineConfig({
  plugins: [vue()],
  server: {
    port: 3000,
    host: 'localhost',
    hmr: {
      overlay: false, // Désactiver l'overlay d'erreur qui peut causer des problèmes
      timeout: 5000, // Timeout plus long pour éviter les déconnexions
    },
    watch: {
      usePolling: false, // Éviter le polling qui peut causer des rechargements
      interval: 1000, // Intervalle plus long
    },
    proxy: {
      '/api': {
        target: process.env.VITE_API_URL,
        //target: 'https://epaf.guot.cg/api/public',
        changeOrigin: true,
        secure: false,      
        rewrite: (path) => path.replace(/^\/api/, ""),
      }
    }
  },
 
  optimizeDeps: {
    exclude: ['vue-select'],
    include: ['vue', 'vue-router', 'pinia'], // Inclure les dépendances principales
    force: false, // Éviter de forcer la pré-bundling
  },

  build: {
    rollupOptions: {
      output: {
        manualChunks: {
          vendor: ['vue', 'vue-router', 'pinia'],
          utils: ['axios']
        }
      }
    },
    chunkSizeWarningLimit: 1000, // Augmenter la limite d'avertissement
  },

  css: {
    modules: true, // si vous utilisez des modules CSS
    postcss: {},
  },

  // Optimisations pour le développement
  esbuild: {
    target: 'es2020',
  },

  // Désactiver les optimisations qui peuvent causer des problèmes
  minify: false,
  sourcemap: true,
})
