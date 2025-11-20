import axios from 'axios';
import env from '../../env';
import { UserStore } from '../store/UserStore';

const server = axios.create({
  baseURL: env.apiUrl,
 //baseURL: 'https://epaf.guot.cg/api/public'
 
})
axios.defaults.withCredentials = true
server.interceptors.request.use((config) => {
  const userStore = UserStore()
  config.headers.Authorization = `Bearer ${userStore.token}`
  //console.log('Adding token to header', userStore.token)

  return config;
})

export default server;
