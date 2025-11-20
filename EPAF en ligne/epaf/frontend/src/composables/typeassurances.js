import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useTypeassurances() {
    const typeassurances = ref([])
    const typeassurance = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getTypeassurances = async () => {
        let response = await server.get('/api/typeassurances')
        typeassurances.value = response.data.data;
        loading.value =false;
    }

    const getTypeassurance = async (id) => {
        let response = await server.get('/api/typeassurances/' + id)
        typeassurance.value = response.data.data;
    }

    const storeTypeassurance = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/typeassurances', data)
            toast.success("Typeassurance ajouté avec succès!");
            await router.push({name: 'Typeassurance'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateTypeassurance = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/typeassurances/' + id, typeassurance.value)
            toast.success("Typeassurance mis à jour avec succès!");
            await router.push({name: 'Typeassurance'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyTypeassurance = async (id) => {
        await axios.delete('/api/typeassurances/' + id)
        toast.success("Typeassurance supprimé avec succès!");
    }


    return {
        typeassurances,
        typeassurance,
        errors,
        toast,
        loading,
        getTypeassurances,
        getTypeassurance,
        storeTypeassurance,
        updateTypeassurance,
        destroyTypeassurance
    }
}
