import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useModules() {
    const modules = ref([])
    const module = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getModules = async () => {
        let response = await server.get('/api/modules')
        modules.value = response.data.data;
       // loading.value =false;
    }

    const getModule = async (id) => {
        let response = await server.get('/api/modules/' + id)
        module.value = response.data.data;
    }

    const storeModule = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/modules', data)
            toast.success("Module ajouté avec succès!");
            await router.push({name: 'Module'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateModule = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/modules/' + id, module.value)
            toast.success("Module mis à jour avec succès!");
            await router.push({name: 'Module'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyModule = async (id) => {
        await axios.delete('/api/modules/' + id)
        toast.success("Module supprimé avec succès!");
    }


    return {
        modules,
        module,
        errors,
        toast,
        loading,
        getModules,
        getModule,
        storeModule,
        updateModule,
        destroyModule
    }
}
