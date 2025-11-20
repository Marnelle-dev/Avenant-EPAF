import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useVoyages() {
    const voyages = ref([])
    const voyage = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getVoyages = async () => {
        let response = await server.get('/api/voyages')
        voyages.value = response.data.data;
        loading.value =false;
    }

    const getVoyage = async (id) => {
        let response = await server.get('/api/voyages/' + id)
        voyage.value = response.data.data;
    }

    const storeVoyage = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/voyages', data)
            toast.success("Voyage ajouté avec succès!");
            await router.push({name: 'Voyage'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateVoyage = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/voyages/' + id, voyage.value)
            toast.success("Voyage mis à jour avec succès!");
            await router.push({name: 'Voyage'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyVoyage = async (id) => {
        await axios.delete('/api/voyages/' + id)
        toast.success("Voyage supprimé avec succès!");
    }


    return {
        voyages,
        voyage,
        errors,
        toast,
        loading,
        getVoyages,
        getVoyage,
        storeVoyage,
        updateVoyage,
        destroyVoyage
    }
}
