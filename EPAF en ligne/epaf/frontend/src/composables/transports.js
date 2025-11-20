import { ref } from 'vue'
import server from '../axios'
import axios from 'axios'
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
import Theloader from "../components/Theloader.vue";
export default function useAssures() {
    const pays = ref([])
    const ports = ref([])
    const fleuves = ref([])
    const corridors = ref([])
    const Paysdepart = ref('');
    const aeroports = ref([])
    const routenationales = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getPays = async () => {
        let response = await server.get('/api/pays')
        pays.value = response.data.data;
        //loading.value =false;
    }

    const getAeroports = async (Paysdepart) => {
        server.get('/api/get_aeroports', {
             params: {
            Paysdepart: Paysdepart
            }
        }).then(response => {
           aeroports.value = response.data.data;
        })
    }

    const getPorts = (Paysdepart) => {
        server.get('/api/get_ports', {
            params: {
            Paysdepart: Paysdepart
            }
        }).then(response => {
            ports.value = response.data.data;
        })
        }
     const getFleuves = (Paysdepart) => {
        server.get('/api/get_fleuves', {
            params: {
            Paysdepart: Paysdepart
            }
        }).then(response => {
            fleuves.value = response.data.data;
        })
        }
    const getCorridors = (Paysdepart) => {
        server.get('/api/get_corridors', {
            params: {
            Paysdepart: Paysdepart
            }
        }).then(response => {
            corridors.value = response.data.data;
        })
        }

    return {
        pays,
        ports,
        fleuves,
        corridors,
        aeroports,
        getPays,
        Paysdepart,
        getPorts,
        getFleuves,
        getAeroports,
        getCorridors
    }
}
