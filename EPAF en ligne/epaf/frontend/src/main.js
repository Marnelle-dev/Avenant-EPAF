import { createApp } from 'vue'
import App from "./App.vue";
import Pagination from 'vue3-pagination-component'
import Router from './router'
import axios from 'axios';
import env from '../env';
import { createPinia } from 'pinia';
import Toast from "vue-toastification";
import vSelect from 'vue-select'

import 'popper.js';
import '@vueform/slider/themes/default.css';
import './assets/scss/mermaid.min.css';

import "vue-toastification/dist/index.css";
import './assets/libs/jsvectormap/css/jsvectormap.min.css';
import './assets/libs/swiper/swiper-bundle.min.css';
import './assets/js/layout.js';

//import './assets/libs/node-waves/waves.min.js';
import './assets/css/bootstrap.min.css';
import './assets/css/icons.min.css';
import './assets/css/app.min.css';
import './assets/css/custom.min.css';

axios.defaults.baseURL = env.apiUrl;
//axios.defaults.baseURL = "https://epaf.guot.cg/api/public"


const pinia = createPinia()
const app = createApp(App)
app.config.compilerOptions.isCustomElement = (tag) => ['marquee'].includes(tag);
//app.provide('authStore', authStore)
app.component('Pagination', Pagination)
app.component('v-select', vSelect)
app.use(pinia)
app.use(Toast);
app.use(Router)
app.mount('#app')
