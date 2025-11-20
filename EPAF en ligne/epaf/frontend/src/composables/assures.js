import { ref, computed, onMounted } from 'vue'
import server from '../axios'
import axios from 'axios'
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
export default function useAssures() {
    const assures = ref([])
    const assure = ref([])
    const pays = ref([])
    const router = useRouter()
    const errors = ref('')
    const status = ref(null);
    const totalRecords = ref('');
    const searchQuery = ref('');
    const toast = useToast()
    const typeassures = ref([])
    const departements = ref([])
    const loading = ref(true)

    const getAssures = async () => {
    const response = await server.get('/api/assures', {
          params: {
            search: searchQuery.value || 0
          }
      })
    assures.value = response.data.data;
    totalRecords.value = response.data.data.length; // Mettez à jour le nombre total d'enregistrements
    loading.value = false
    }

    const getAssure = async (id) => {
        let response = await server.get('/api/assures/' + id)
        assure.value = response.data.data;
        status.value = assure.value.statut_id;
    }

    const storeAssure = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/assures', data)
            toast.success("Votre enrollement a été effectué avec succès!");
            await router.push({name: 'Assure'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateAssure = async (id) => {
        errors.value = ''
        try {
            await server.put('/api/assures/' + id, assure.value)
            toast.success("Assure mis à jour avec succès!");
            location.reload();
            //await router.push({ name: 'Assure' })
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

 const toggleAccountStatus = async (assureId) => {
  try {
    const response = await server.put(`/api/assureStatus/${assureId}`, {
      statut_id: status.value,
    });
      status.value = response.data.statut_id;

      await getAssure(assureId);
    // Mise à jour de l'ID du statut dans le frontend
     //window.location.reload(); // Recharger la page
  } catch (error) {
    console.error(error);
     }
    };

  const statusLabel = computed(() => {
    return status.value === 1 ? 'Actif' : 'Suspendu';
  });

    const actionLabel = computed(() => {
    return status.value === 1 ? 'Suspendre le compte' : 'Activer le compte';
  });

    return {
        pays,
        assures,
        assure,
        errors,
        toast,
        status,
        statusLabel,
        actionLabel,
        loading,
        getPays,
        getAssures,
        getAssure,
        searchQuery,
        totalRecords,
        typeassures,
        departements,
        storeAssure,
        updateAssure,
        destroyAssure,
        getTypeassures,
        getDepartements,
        toggleAccountStatus
    }
}
