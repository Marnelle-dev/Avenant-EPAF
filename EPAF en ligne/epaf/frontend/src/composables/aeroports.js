import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useAeroports() {
    const aeroports = ref([])
    const aeroport = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getAeroports = async () => {
        let response = await server.get('/api/aeroports')
        aeroports.value = response.data.data;
        loading.value =false;
    }

    const getAeroport = async (id) => {
        let response = await server.get('/api/aeroports/' + id)
        aeroport.value = response.data.data;
    }

    const storeAeroport = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/aeroports', data)
            toast.success("Aeroport ajouté avec succès!");
            await router.push({name: 'Aeroport'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateAeroport = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/aeroports/' + id, aeroport.value)
            toast.success("Aeroport mis à jour avec succès!");
            await router.push({name: 'Aeroport'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyAeroport = async (id) => {
        await axios.delete('/api/aeroports/' + id)
        toast.success("Aeroport supprimé avec succès!");
    }


    return {
        aeroports,
        aeroport,
        errors,
        toast,
        loading,
        getAeroports,
        getAeroport,
        storeAeroport,
        updateAeroport,
        destroyAeroport
    }
}
