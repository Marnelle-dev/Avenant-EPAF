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

    const getContrats = async (page = 1) => {
        let response = await server.get('/api/contrats',{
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
    // Rediriger vers la page des primes
   // Récupérer l'ID du contrat créé
    const contratId = response.data.id;

// Rediriger vers la page des primes avec l'ID du contrat dans l'URL
  
   router.push('/primes'); 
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

  const updateVoyage = async (id) => {
        errors.value = ''
        try {
            await server.put('/api/voyages/' + id, contrat.value)
            toast.success("Voyage mis à jour avec succès!");
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const updateMarchandise = async (id) => {
        errors.value = ''
        try {
            await server.put('/api/marchandises/' + id, contrat.value)
            toast.success("Marchandise mis à jour avec succès!");
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

 async function storeFacture(formData){
  errors.value = '';

  try {
    await server.post('/api/contrat-documents', formData); 
    toast.success("Facture Mise à jour avec succès!");
   } catch (error) {
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors;
    } else {
      console.error('Erreur lors de l\'envoi du fichier :', error);
    }
  }
};

 async function updateConfirm(data){
  errors.value = '';

  try {
    await server.post('/api/contrat', data); 
    toast.success("Mise à jour soumise avec succès!");
   } catch (error) {
    if (error.response && error.response.status === 422) {
      errors.value = error.response.data.errors;
    } else {
      console.error('Erreur lors de l\'envoi de la requette :', error);
    }
  }
};


    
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
        getContrats,
        getContrat,
        isSubmitting,
        updateVoyage,
        storeContrat,
        storeFacture,
        updateConfirm,
        updateContrat,
        destroyContrat,
        updateMarchandise
    }
}
