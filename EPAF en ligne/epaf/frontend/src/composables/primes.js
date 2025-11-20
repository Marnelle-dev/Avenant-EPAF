import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePrimes() {
    const totalRecords = ref('');
    const searchQuery = ref('');
    const primes = ref([])
    const primecontrat = ref([])
    const contrat = ref([])
    const prime = ref([])
    const mode = ref([])
    const assures = ref([])
    const assureId = ref([])
    const statutId = ref([])
    const auserId = ref([])
    const devises = ref([]);
    const comment = ref([])
    const currentPage = ref(1);
    const totalPages = ref(0);
    const search = ref('');
    const partenaires = ref([])
    const montant = ref([])
    const taux = ref([])
    const Accessoires = ref([])
    const contratId = ref(0);
    const partenaireId = ref([]);
    const statut = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)
    const change = ref([])
    const cotations = ref([])
    const cotation = ref({});

    const getPrimes = async (page = 1) => {
        let response = await server.get('/api/primecontrats', {
            params: {
            search: searchQuery.value || 0,
            page: page
          }
        })
        primes.value = response.data.data;
        totalPages.value = response.data.last_page;
        loading.value =false;
  }

    const getPrime = async (id) => {
        let { data } = await server.get('/api/primecontrats/' +id)
        primecontrat.value = data.data.primecontrat;
        mode.value = data.data.mode;
        prime.value = data.data.prime;
        statut.value = data.data.statut;
        comment.value = data.data.comment;
    }

    const storePrime = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/primecontrats', data)
            toast.success("Prime ajouté avec succès!");
            location.reload();
            //await router.push({name: 'Prime'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

  const priceQuote = async () => {
     if (partenaireId.value.length === 0) {
    toast.error("Veuillez sélectionner un partenaire");
    return;
  }
    const data = { 
      montant: montant.value._value,
      contratId: contratId.value._value,
      partenaireId: partenaireId.value,
      Taux: taux.value,
      Accessoires: Accessoires.value,
     };
    
    server.post('/api/primecontrats', data)
    .then(response => {
        console.log(response.data);
        toast.success("Offre de cotation envoyée avec succès!"); 
        location.reload();
      })
      .catch(error => {
        console.error(error);
         
        toast.error("Une erreur est survenue lors de l\'envoi de la requête");
      });
             
    }

    const QuoteToAssure = async () => {
    const data = { 
      assureId: assureId.value._value,
      contratId: contratId.value._value,
      auserId: auserId.value._value
     };
    server.post('/api/cotationtoassure', data)
    .then(response => {
        console.log(response.data);
        toast.success("Offre de cotation envoyée avec succès!"); 
        location.reload();
      })
      .catch(error => {
          console.error(error);
         alert('Une erreur est survenue lors de l\'envoi de la requête');
      });
             
    }


    const updatePrime = async (id) => {
        errors.value = ''
        try {
            await server.put('/api/primecontrats/' + id, primecontrat.value)
            toast.success("Prime mis à jour avec succès!");
            this.primeData = { ...this.primeData, ...primecontrat.value };
            location.reload();
            //await router.push({ name: 'Prime' })
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyPrime = async (id) => {
        await axios.delete('/api/primecontrats/' + id)
        toast.success("Prime supprimé avec succès!");
    }

    const PartConfirme = async () => {
    const data = { 
      partenaireId: partenaireId.value,
      contratId: contratId.value._value,
      statutId: 8,
      primestatut:16,
     };
    server.post('/api/partconfirme', data)
    .then(response => {
        console.log(response.data);
        toast.success("Partenaire confirmé avec succès!"); 
       
        location.reload();
        //router.push({name: 'PrimeEdit'})
      })
      .catch(error => {
        console.error(error);
          toast.error("Une erreur est survenue lors de l'envoi de la requête");
        // alert('Une erreur est survenue lors de l\'envoi de la requête');
      });
             
    }

    const getPartenaires = async () => {
        let response = await server.get('/api/inter-assurances')
        partenaires.value = response.data.data;
        loading.value = false;
  };

  const getDevises = async () => {
  try {
    let response = await server.get('/api/getdevises');
    devises.value = response.data;
    // loading.value = false;
  } catch (error) {
    console.error('Erreur lors de la récupération des devises :', error);
  }
  };

  const getChanges = async (id) => {
        let response = await server.get('/api/tauxchanges/' + change.value + 'taux')
        taux.value = response.data.data;
    }

  const getCotations = async () => {
        let response = await server.get('/api/primecotations')
        cotations.value = response.data.data;
        loading.value = false;
  };

  const updatePrimeContrat = async (cotation) => {
        errors.value = ''
        try {
            await server.patch('/api/primecotations/' + cotation.id, cotation)
            toast.success("Cotation mise à jour avec succès!");
            await router.push({name: 'Cotation'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

  const getAssureList = async (search) => {
    const response = await server.get('/api/getAssureList', {
          params: {
            search: search || ''
          }
      })
    assures.value = response.data.data;
    loading.value = false
    }

    const goToPage = (page) => {
      currentPage.value = page;
      getPrimes(page);
      };

    return {
        primes,
        contrat,
        errors,
        toast,
        mode,
        prime,
        change,
        statut,
        loading,
        devises,
        cotations,
        contratId,
        assureId,
        statutId,
        taux,
        cotation,
        getDevises,
        Accessoires,
        auserId,
        assures,
        montant,
        comment,
        search,
        currentPage,
        totalPages,
        goToPage,
        getChanges,
        partenaires,
        primecontrat,
        getPrimes,
        priceQuote,
        getPrime, 
        getCotations,
        getAssureList,
        storePrime,
        searchQuery,
        totalRecords,
        QuoteToAssure,
        partenaireId,
        updatePrime,
        PartConfirme,
        getPartenaires,
        destroyPrime,
        updatePrimeContrat
    }
}
