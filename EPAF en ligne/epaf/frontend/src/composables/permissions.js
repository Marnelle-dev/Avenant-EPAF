import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePostes() {
    const permissions = ref([])
    const permission = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getPermissions = async () => {
        let response = await server.get('/api/permissions')
        permissions.value = response.data.data;
        loading.value =false;
    }

    const getPermission = async (id) => {
        let response = await server.get('/api/permissions/' + id)
        permission.value = response.data.data;
    }

    const storePermission = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/permissions', data)
            toast.success("permission ajouté avec succès!");
            await router.push({name: 'Permission'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updatePermission = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/permissions/' + id, permission.value)
            toast.success("permission mis à jour avec succès!");
            await router.push({name: 'permission'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyPermission = async (id) => {
        await axios.delete('/api/permissions/' + id)
        toast.success("permission supprimé avec succès!");
    }


    return {
        permissions,
        permission,
        errors,
        toast,
        loading,
        getPermissions,
        getPermission,
        storePermission,
        updatePermission,
        destroyPermission
    }
}
