import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useStatuts() {
    const statuts = ref([])
    const statut = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getStatuts = async () => {
        let response = await server.get('/api/statuts')
        statuts.value = response.data.data;
        loading.value =false;
    }

    const getStatut = async (id) => {
        let response = await server.get('/api/statuts/' + id)
        statut.value = response.data.data;
    }

    const storeStatut = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/statuts', data)
            toast.success("Statut ajouté avec succès!");
            await router.push({name: 'Statut'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateStatut = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/statuts/' + id, statut.value)
            toast.success("Statut mis à jour avec succès!");
            await router.push({name: 'Statut'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyStatut = async (id) => {
        await axios.delete('/api/statuts/' + id)
        toast.success("Statut supprimé avec succès!");
    }


    return {
        statuts,
        statut,
        errors,
        toast,
        loading,
        getStatuts,
        getStatut,
        storeStatut,
        updateStatut,
        destroyStatut
    }
}
