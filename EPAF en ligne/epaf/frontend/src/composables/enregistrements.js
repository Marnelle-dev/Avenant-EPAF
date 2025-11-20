import { ref } from 'vue'
import server from '../axios'
import openapi from '../axios/openapi'
//import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useEnregistrements() {
    const enregistrements = ref([])
    const enregistrement = ref([])
    const listeparts = ref([])
    const router = useRouter()
    const errors = ref('')
    //const toast = useToast()
    //const loading = ref(true)


    const getEnregistrements = async () => {
        let response = await server.get('/api/enregistrements')
        enregistrements.value = response.data.data;
        //loading.value =false;
    }

    const getEnregistrement = async (id) => {
        let response = await server.get('/api/enregistrements/' + id)
        enregistrement.value = response.data.data;
    }

    const storeEnregistrement = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/enregistrements', data)
           // toast.success("Enregistrement ajouté avec succès!");
            await router.push({name: 'Enregistrement'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateEnregistrement = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/enregistrements/' + id, enregistrement.value)
            //toast.success("Enregistrement mis à jour avec succès!");
            await router.push({name: 'Enregistrement'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyEnregistrement = async (id) => {
        await axios.delete('/api/enregistrements/' + id)
      //  toast.success("Enregistrement supprimé avec succès!");
    }


       

    return {
        enregistrements,
        enregistrement,
        errors,
        //toast,
        //loading,
        getEnregistrements,
        getEnregistrement,
        storeEnregistrement,
        updateEnregistrement,
        destroyEnregistrement
    }
}
