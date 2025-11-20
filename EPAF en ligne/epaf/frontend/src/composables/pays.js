import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePayss() {
    const payss = ref([])
    const pays = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getPayss = async () => {
        let response = await server.get('/api/pays')
        payss.value = response.data;
        //loading.value =false;
    }

    const getPays = async (id) => {
        let response = await server.get('/api/pays/' + id)
        pays.value = response.data.data;
    }

    const getPorts = async (id) => {
        let response = await server.get('/api/pays/' + Paysdepart.value + 'ports')
        ports.value = response.data.data;
    }

    const getAeroports = async (id) => {
        let response = await server.get('/api/pays/' + id)
        pays.value = response.data.data;
    }

    const storePays = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/pays', data)
            toast.success("Pays ajouté avec succès!");
            await router.push({name: 'Pays'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updatePays = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/pays/' + id, pays.value)
            toast.success("Pays mis à jour avec succès!");
            await router.push({name: 'Pays'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyPays = async (id) => {
        await axios.delete('/api/pays/' + id)
        toast.success("Pays supprimé avec succès!");
    }


    return {
        pays,
        payss,
        errors,
        toast,
        loading,
        getPayss,
        getPays,
        storePays,
        updatePays,
        destroyPays
    }
}
