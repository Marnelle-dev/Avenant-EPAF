import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useContrats() {
    const totalRecords = ref('');
    const searchQuery = ref('');
    const contrats = ref([])
    const contrat = ref([])
    const prime = ref([])
    const form = ref([])
    const voyage = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getContrats = async () => {
        let response = await server.get('/api/contrats',{
            params: {
            search: searchQuery.value || 0
          }
      })
        contrats.value = response.data.data;
        totalRecords.value = response.data.data.length; // Mettez à jour le nombre total d'enregistrements
        loading.value =false;
    }

    const getContrat = async (id) => {
        let {data} = await server.get('/api/contrats/' + id)
            contrat.value = data.data.contrat;
            prime.value = data.data.prime;
            voyage.value = data.voyage;
            loading.value =false;
    };

    async function storeContrat(data){
        errors.value = '';
        const url = '/api/contrats';
        const config = {
        headers: {
        'Content-Type': 'multipart/form-data'
            }
        };
      try {
        await server.post(url, data, config);
        toast.success('Contrat ajouté avec succès !');
       // await router.push({ name: 'Prime' });
      } catch (e) {
        if (e.response.status === 422) {
          errors.value = e.response.data.errors;
        }
      }
    };
    const updateContrat = async (id) => {
        errors.value = ''
        try {
            await server.put('/api/contrats/' + id, contrat.value)
            toast.success("Contrat mis à jour avec succès!");
           // await router.push({name: 'Contrat'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyContrat = async (id) => {
        await axios.delete('/api/contrats/' + id)
        toast.success("Contrat supprimé avec succès!");
    }

    return {
        contrats,
        contrat,
        errors,
        prime,
        form,    
        voyage,
        toast,
        loading,
        searchQuery,
        totalRecords,
        getContrats,
        getContrat,
        storeContrat,
        updateContrat,
        destroyContrat
    }
}
