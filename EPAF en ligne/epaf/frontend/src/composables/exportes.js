// useContrats.js
import { ref, onMounted } from 'vue';
import server from '../axios'
import axios from 'axios';

export const dateDebut = ref('');
export const dateFin = ref('');
export const selectedStatut = ref('');
export const contrats = ref([]);
export const statuts = ref(10);

export const fetchContrats = async () => {
  try {
    const response = await server.get('/api/contrats', {
      params: {
        dateDebut: dateDebut.value,
        dateFin: dateFin.value,
        statut: selectedStatut.value,
      },
    });
    contrats.value = response.data;
    return response.data; // Renvoyez les données pour une utilisation ultérieure si nécessaire
  } catch (error) {
    console.error(error);
  }
};

export const loadStatuts = async () => {
  try {
    const response = await server.get('/api/statuts');
    statuts.value = response.data;
  } catch (error) {
    console.error(error);
  }
};

// Chargez les statuts lors du montage du composant
onMounted(loadStatuts);
