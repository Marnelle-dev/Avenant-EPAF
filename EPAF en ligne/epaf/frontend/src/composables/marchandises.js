import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useMarchandises() {
    const marchandises = ref([])
    const marchandise = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getMarchandises = async () => {
        let response = await server.get('/api/marchandises')
        marchandises.value = response.data.data;
        //loading.value =false;
    }

    const getMarchandise = async (id) => {
        let response = await server.get('/api/marchandises/' + id)
        marchandise.value = response.data.data;
    }

    const storeMarchandise = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/marchandises', data)
            toast.success("Marchandise ajouté avec succès!");
            await router.push({name: 'Marchandise'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateMarchandise = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/marchandises/' + id, marchandise.value)
            toast.success("Marchandise mis à jour avec succès!");
            await router.push({name: 'Marchandise'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyMarchandise = async (id) => {
        await axios.delete('/api/marchandises/' + id)
        toast.success("Marchandise supprimé avec succès!");
    }


    return {
        marchandises,
        marchandise,
        errors,
        toast,
        loading,
        getMarchandises,
        getMarchandise,
        storeMarchandise,
        updateMarchandise,
        destroyMarchandise
    }
}
