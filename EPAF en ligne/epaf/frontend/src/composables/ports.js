import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePorts() {
    const ports = ref([])
    const port = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getPorts = async () => {
        let response = await server.get('/api/ports')
        ports.value = response.data.data;
        loading.value =false;
    }

    const getPort = async (id) => {
        let response = await server.get('/api/ports/' + id)
        port.value = response.data.data;
    }

    const storePort = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/ports', data)
            toast.success("Port ajouté avec succès!");
            await router.push({name: 'Port'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updatePort = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/ports/' + id, port.value)
            toast.success("Port mis à jour avec succès!");
            await router.push({name: 'Port'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyPort = async (id) => {
        await axios.delete('/api/ports/' + id)
        toast.success("Port supprimé avec succès!");
    }


    return {
        ports,
        port,
        errors,
        toast,
        loading,
        getPorts,
        getPort,
        storePort,
        updatePort,
        destroyPort
    }
}
