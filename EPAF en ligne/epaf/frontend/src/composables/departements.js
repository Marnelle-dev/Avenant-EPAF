import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useDepartements() {
    const departements = ref([])
    const departement = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getDepartements = async () => {
        let response = await server.get('/api/departements')
        departements.value = response.data.data;
        loading.value =false;
    }

    const getDepartement = async (id) => {
        let response = await server.get('/api/departements/' + id)
        departement.value = response.data.data;
    }

    const storeDepartement = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/departements', data)
            toast.success("Departement ajouté avec succès!");
            await router.push({name: 'Departement'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateDepartement = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/departements/' + id, departement.value)
            toast.success("Departement mis à jour avec succès!");
            await router.push({name: 'Departement'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyDepartement = async (id) => {
        await axios.delete('/api/departements/' + id)
        toast.success("Departement supprimé avec succès!");
    }


    return {
        departements,
        departement,
        errors,
        toast,
        loading,
        getDepartements,
        getDepartement,
        storeDepartement,
        updateDepartement,
        destroyDepartement
    }
}

