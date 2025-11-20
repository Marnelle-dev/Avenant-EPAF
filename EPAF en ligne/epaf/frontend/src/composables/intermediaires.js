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
    const currentPage = ref(1);
    const totalPages = ref(0);
    const voyage = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)
    const isSubmitting = ref(false);

    const getCourtierContrats = async (page = 1) => {
        let response = await server.get('/api/getcouriercontrats',{
            params: {
            search: searchQuery.value || 0,
            page: page
          }
      })
      contrats.value = response.data.data;
      totalPages.value = response.data.last_page;
      loading.value =false;
    }

    const getAgentGContrats = async (page = 1) => {
        let response = await server.get('/api/getaggcontrats',{
            params: {
            search: searchQuery.value || 0,
            page: page
          }
      })
      contrats.value = response.data.data;
      totalPages.value = response.data.last_page;
      loading.value =false;
    }

    const getContrat = async (id) => {
        let {data} = await server.get('/api/contrats/' + id)
            contrat.value = data.data.contrat;
            prime.value = data.data.prime;
            voyage.value = data.voyage;
            loading.value =false;
    };

  const storeContrat = async (formData) => {
  errors.value = '';
  try {
    isSubmitting.value = true;
    const response = await server.post('/api/contrats', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });

    toast.success('Contrat ajouté avec succès !');
    console.log(response.data);
    // Réinitialiser les valeurs des champs du formulaire
    Object.keys(formData).forEach((field) => {
      formData[field] = '';
    });
    
  } catch (error) {
    if (error.response.status === 422) {
      const { errors } = error.response.data;

      // Afficher les messages d'erreur des champs requis non remplis
      Object.values(errors).forEach((errorMessages) => {
        errorMessages.forEach((errorMessage) => {
          toast.error(errorMessage);
        });
      });
    } else {
      console.error(error);
    }
  }finally {
    isSubmitting.value = false;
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

  const goToPage = (page) => {
      currentPage.value = page;
      getContrats(page);
      };

    return {
        contrats,
        contrat,
        errors,
        prime,
        form,    
        voyage,
        toast,
        loading,
        currentPage,
        totalPages,
        goToPage,
        searchQuery,
        totalRecords,
        getCourtierContrats,
        getAgentGContrats,
        getContrat,
        isSubmitting,
        storeContrat,
        updateContrat,
        destroyContrat
    }
}
