import { ref, onMounted } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePrints() {
    const stats = ref([])
    const users = ref('');
    const onligne = ref('');
    const connect = ref('');
    const nombres = ref('');
    const contrats = ref('');
    const certificats = ref('');
    const nbrsessions = ref('');
    const router = useRouter()
    const assureur = ref('');
    const intermediaires = ref('');
    const userActivity = ref(null);
    const toast = useToast()
    const loading = ref(true)
    const dateDebut = ref('');
    const dateFin = ref('');
    const inter = ref('');
    const assurances = ref([]);
    const statut = ref([]);
    const statuts = ref([]);
    const parts = ref([]);

  


    const getStats = async () => {
        try {
            let {data} = await server.get('/api/getstats')
            stats.value = data.stats;
            users.value = data.users;
            parts.value = data.parts;
            nombres.value = data.nombres;
            contrats.value = data.contrats;
            onligne.value = data.onligne;
            connect.value = data.connect;
            nbrsessions.value = data.nbrsessions;
            certificats.value = data.certificats;
            //loading.value =false;
        } catch (error) {
            console.error('Erreur lors de la récupération des statistiques:', error);
            // Ne pas afficher d'erreur si c'est une erreur 401 (non authentifié)
            if (error.response?.status !== 401) {
                toast.error('Erreur lors du chargement des statistiques');
            }
        }
    }

    const fetchUserActivity = async () => {
    try {
      const response = await server.get('/api/useractivity');
      userActivity.value = response.data;
    } catch (error) {
      console.error('Erreur lors de la récupération de l\'activité de l\'utilisateur', error);
      // Ne pas afficher d'erreur si c'est une erreur 401 (non authentifié)
      if (error.response?.status !== 401) {
        toast.error('Erreur lors du chargement de l\'activité utilisateur');
      }
    }
  };

  const getAssurances = async () => {
  try {
    const response = await server.get('/api/assurances', {
      params: {
        dateDebut: dateDebut.value,
        dateFin: dateFin.value,
        statut: statuts.value,
        inter: inter.value,
        assureur: assureur.value
      }
    });
    assurances.value = response.data;
  } catch (error) {
    console.error(error);
  }
};

// Chargement des statuts depuis l'API lors du montage du composant
 const getStatuts = async () => {
  try {
    const response = await server.get('/api/statuts');
    statuts.value = response.data.data;
  } catch (error) {
    console.error(error);
  }
  };

  const getInters = async () => {
        let response = await server.get('/api/getintera')
        intermediaires.value = response.data;
        loading.value = false;
    };

 /*    const getContrat = async (id) => {
        let {data} = await server.get('/api/contrats/' + id)
            contrat.value = data.data.contrat;
            prime.value = data.data.prime;
            voyage.value = data.voyage;

            loading.value =false;
    }

    const getCertificat = async (id) => {
        let { data } = await server.get('/api/certificat/' +id)
        primecontrat.value = data.primecontrat;
        mode.value = data.mode;
        maprime.value = data.maprime;
        statut.value = data.statut;
    } */

    return {
        stats, 
        users,
        parts,
        inter,
        dateFin,
        statuts,
        onligne,
        connect,
        nombres,
        assureur,
        contrats,
        getStats,
        assurances,
        nbrsessions,
        intermediaires,
        certificats, 
        getStatuts,
        dateDebut,
        userActivity,
        getAssurances,
        fetchUserActivity,
        getInters
       
    }
}
