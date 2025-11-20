import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useRoutes() {
    const routes = ref([])
    const route = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getRoutes = async () => {
        let response = await server.get('/api/routes')
        routes.value = response.data.data;
        loading.value =false;
    }

    const getRoute = async (id) => {
        let response = await server.get('/api/routes/' + id)
        route.value = response.data.data;
    }

    const storeRoute = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/routes', data)
            toast.success("Route ajouté avec succès!");
            await router.push({name: 'Route'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateRoute = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/routes/' + id, route.value)
            toast.success("Route mis à jour avec succès!");
            await router.push({name: 'Route'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyRoute = async (id) => {
        await axios.delete('/api/routes/' + id)
        toast.success("Route supprimé avec succès!");
    }


    return {
        routes,
        route,
        errors,
        toast,
        loading,
        getRoutes,
        getRoute,
        storeRoute,
        updateRoute,
        destroyRoute
    }
}
