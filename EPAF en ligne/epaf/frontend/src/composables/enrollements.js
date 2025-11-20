import { ref } from 'vue'
import server from '../axios'
import openapi from '../axios/openapi'
//import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useEnrollements() {
    const listtassures = ref([])
    const departs = ref([])
    const listeparts = ref([])
    const router = useRouter()
    const errors = ref('')
    //const toast = useToast()
    //const loading = ref(true)
    

      const storePartner = async (data) => {
        errors.value = ''
        try {
            await openapi.post('/api/partners', data)
            console.log(data);
            await router.push({name: 'Home'})
        } catch (e) {
            if (e.response.status === 422) {
                for (const key in e.response.data.errors) {
                    errors.value = e.response.data.errors;
                }
            }
        }
    }

    const storeClient = async (data) => {
        errors.value = ''
        try {
            await openapi.post('/api/clients', data)
            await router.push({name: 'Home'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const getTypeparts = async () => {
        let response = await axios.get('/api/listeparts')
        listeparts.value = response.data.data;
       
        //loading.value =false;
    }


    const getTypea = async () => {
        let response = await openapi.get('/api/listtassures')
        listtassures.value = response.data.data;
       // loading.value =false;
    }
    const getDeparts = async () => {
        let response = await openapi.get('/api/departs')
        departs.value = response.data.data;
       // loading.value =false;
    }

    return {

        departs,
        listeparts,
        getTypea,
        getDeparts,
        storeClient,
        storePartner,
        getTypeparts,
        listtassures,
        errors,
        //toast,
        //loading,
       
    }
}