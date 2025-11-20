import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePrimes() {

    const Montant = ref([])
    const contrat = ref(0);
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)
    const cotations = ref([])
    const cotation = ref([]);
    const garantie = ref([])

  const updatePrimeContrat = async (cotation) => {
    try {
    const data = { 
      Montant: cotation.Montant,
      contrat: cotation.contrat,
      garantie: cotation.garantie,
    };
 console.log(data);
  const response = await server.post('/api/primecotation', data);
    console.log(response.data);
    toast.success("Cotation mise à jour avec succès!");
    await router.push({ name: 'Cotation' });
    location.reload();
  } catch (error) {
    console.error(error);
    toast.error("Une erreur est survenue lors de l'envoi de la requête");
  }
};

  const getCotations = async () => {
        let response = await server.get('/api/primecotations')
        cotations.value = response.data.data;
        loading.value = false;
  };


    return {
      
        errors,
        toast,
        cotations,
        contrat,
        cotation,  
        Montant,     
        getCotations,
        updatePrimeContrat
    }
}
