import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useAdmins() {
    const admins = ref([])
    const admin = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getAdmins = async () => {
        let response = await server.get('/api/admins')
        admins.value = response.data.data;
        loading.value =false;
    }

    const getAdmin = async (id) => {
        let response = await server.get('/api/admins/' + id)
        admin.value = response.data.data;
    }

    const storeAdmin = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/admins', data)
            toast.success("Admin ajouté avec succès!");
            await router.push({name: 'Admin'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateAdmin = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/admins/' + id, admin.value)
            toast.success("Admin mis à jour avec succès!");
            await router.push({name: 'Admin'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyAdmin = async (id) => {
        await axios.delete('/api/admins/' + id)
        toast.success("Admin supprimé avec succès!");
    }


    return {
        admins,
        admin,
        errors,
        toast,
        loading,
        getAdmins,
        getAdmin,
        storeAdmin,
        updateAdmin,
        destroyAdmin
    }
}
