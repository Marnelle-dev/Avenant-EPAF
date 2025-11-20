import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useTypepartenaires() {
    const typepartenaires = ref([])
    const typepartenaire = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getTypepartenaires = async () => {
        let response = await axios.get('/api/typepartenaires')
        typepartenaires.value = response.data.data;
        loading.value =false;
    }

    const getTypepartenaire = async (id) => {
        let response = await server.get('/api/typepartenaires/' + id)
        typepartenaire.value = response.data.data;
    }

    const storeTypepartenaire = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/typepartenaires', data)
            toast.success("Typepartenaire ajouté avec succès!");
            await router.push({name: 'Typepartenaire'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateTypepartenaire = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/typepartenaires/' + id, typepartenaire.value)
            toast.success("Typepartenaire mis à jour avec succès!");
            await router.push({name: 'Typepartenaire'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyTypepartenaire = async (id) => {
        await axios.delete('/api/typepartenaires/' + id)
        toast.success("Typepartenaire supprimé avec succès!");
    }


    return {
        typepartenaires,
        typepartenaire,
        errors,
        toast,
        loading,
        getTypepartenaires,
        getTypepartenaire,
        storeTypepartenaire,
        updateTypepartenaire,
        destroyTypepartenaire
    }
}
