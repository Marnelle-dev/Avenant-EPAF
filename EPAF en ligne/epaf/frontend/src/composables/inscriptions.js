import { ref } from 'vue'
import server from '../axios'
import axios from 'axios'
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
export default function useInscriptions() {
    const inscriptions = ref([]);
    const inscription = ref([]);
    const pays = ref([]);
    const router = useRouter();
    const errors = ref('');
    const usagerId = ref(''); 
    const usager = ref(''); 
    const totalRecords = ref('');
    const donne = ref('');
    const searchQuery = ref('');
    const toast = useToast();
    const typeassures = ref([]);
    const departements = ref([]);
    const loading = ref(true);

    const getInscriptions = async () => {
        try {
            const response = await server.get('/api/inscription', {
                params: {
                    search: searchQuery.value || 0
                }
            });
            inscriptions.value = response.data;
            totalRecords.value = response.data.length; // Mettez à jour le nombre total d'enregistrements
            loading.value = false
        } catch (error) {
            console.error(error);
        }
    };

    const getInscription = async (id) => {
        let response = await server.get('/api/inscription/' + id)
        inscription.value = response.data;
    }

    const storeAssure = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/inscription', data)
            toast.success("Votre enrollement a été effectué avec succès!");
            await router.push({name: 'Login'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    
    const destroyAssure = async (id) => {
        await server.delete('/api/assures/' + id)
        toast.success("Assure supprimé avec succès!");
    }

    const getTypeassures = async () => {
        let response = await axios.get('/api/typeassures')
        typeassures.value = response.data.data;
        //loading.value =false;
    }

    const getUsagers = async () => {
        try {
        let response = await server.get('/api/listusagers', {
            params: {
                search: searchQuery.value || 0
                }
            });
            usager.value = response.data;
            form.usagerId = response.data.id;
            //form.assure_id = usagerId.value;
            
        } catch (error) {
            console.error(error);
        }
    };

    const getPays = async () => {
        let response = await server.get('/api/pays')
        pays.value = response.data.data;
        //loading.value =false;
    }

    const getDepartements = async () => {
        let response = await server.get('/api/departements')
        departements.value = response.data.data;
        //loading.value =false;
    }

    return {
        pays,
        inscriptions,
        inscription,
        errors,
        toast,
        donne, 
        usager,
        usagerId,
        loading,
        getPays,
        searchQuery,
        totalRecords,
        getUsagers,
        getInscriptions,
        getInscription,
        typeassures,
        departements,
        storeAssure,
        destroyAssure,
        getTypeassures,
        getDepartements
    }
}
