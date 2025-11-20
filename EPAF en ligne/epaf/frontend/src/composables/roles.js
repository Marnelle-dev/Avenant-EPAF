import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useRoles() {
    const roles = ref([])
    const role = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getRoles = async () => {
        let response = await server.get('/api/roles')
        roles.value = response.data.data;
        loading.value =false;
    }

    const getRole = async (id) => {
        let response = await server.get('/api/roles/' + id)
        role.value = response.data.data;
    }

    const storeRole = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/roles', data)
            toast.success("Role ajouté avec succès!");
            await router.push({name: 'Role'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateRole = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/roles/' + id, role.value)
            toast.success("Role mis à jour avec succès!");
            await router.push({name: 'Role'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyRole = async (id) => {
        await axios.delete('/api/roles/' + id)
        toast.success("Role supprimé avec succès!");
    }

    return {
        roles,
        role,
        errors,
        toast,
        loading,
        getRoles,
        getRole,
        storeRole,
        updateRole,
        destroyRole
    }
}
