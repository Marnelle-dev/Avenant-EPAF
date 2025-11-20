import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePostes() {
    const postes = ref([])
    const poste = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getPostes = async () => {
        let response = await server.get('/api/postes')
        postes.value = response.data.data;
        loading.value =false;
    }

    const getPoste = async (id) => {
        let response = await server.get('/api/postes/' + id)
        poste.value = response.data.data;
    }

    const storePoste = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/postes', data)
            toast.success("Poste ajouté avec succès!");
            await router.push({name: 'Poste'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updatePoste = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/postes/' + id, poste.value)
            toast.success("Poste mis à jour avec succès!");
            await router.push({name: 'Poste'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyPoste = async (id) => {
        await axios.delete('/api/postes/' + id)
        toast.success("Poste supprimé avec succès!");
    }


    return {
        postes,
        poste,
        errors,
        toast,
        loading,
        getPostes,
        getPoste,
        storePoste,
        updatePoste,
        destroyPoste
    }
}
