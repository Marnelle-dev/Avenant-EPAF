import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useFacturations() {
    const facturations = ref([])
    const facturation = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getFacturations = async () => {
        let response = await server.get('/api/facturations')
        facturations.value = response.data.data;
        loading.value =false;
    }

    const getFacturation = async (id) => {
        let response = await server.get('/api/facturations/' + id)
        facturation.value = response.data.data;
    }

    const storeFacturation = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/facturations', data)
            toast.success("Facturation ajouté avec succès!");
            await router.push({name: 'Facturation'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateFacturation = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/facturations/' + id, facturation.value)
            toast.success("Facturation mis à jour avec succès!");
            await router.push({name: 'Facturation'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyFacturation = async (id) => {
        await axios.delete('/api/facturations/' + id)
        toast.success("Facturation supprimé avec succès!");
    }


    return {
        facturations,
        facturation,
        errors,
        toast,
        loading,
        getFacturations,
        getFacturation,
        storeFacturation,
        updateFacturation,
        destroyFacturation
    }
}
