<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des factures</h4>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <div>
    <form @submit.prevent="fetchContrats">
      <div class="mb-3">
        <label for="dateDebut">Date de début :</label>
        <input type="date" v-model="dateDebut" required>
      </div>

      <div class="mb-3">
        <label for="dateFin">Date de fin :</label>
        <input type="date" v-model="dateFin" required>
      </div>

      <div class="mb-3">
        <label for="statut">Statut :</label>
        <select v-model="selectedStatut">
          <option value="">Tous les statuts</option>
          <option v-for="statut in statuts" :key="statut.id" :value="statut.id">{{ statut.nom }}</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <div v-if="contrats.length > 0">
      <h2>Résultats des contrats :</h2>
      <ul>
        <li v-for="contrat in contrats" :key="contrat.id">
          {{ contrat.nom }} - {{ contrat.date }} - {{ contrat.statut }}
        </li>
      </ul>
    </div>
  </div>





                                            </div>
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                            </div> <!-- end row-->
                        </div> <!-- end .h-100-->
                    </div>
                </div>
            </div>
        </div>
         <Footer/>
    </div>
</div>
</template>
<script setup>
import { ref } from 'vue';
import { dateDebut, dateFin, selectedStatut, contrats, statuts, fetchContrats } from '../../composables/exportes';
import { createExcelFile } from '../../composables/composables/excel'; // Importez la fonction pour générer le fichier Excel
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../components/layouts/Footer.vue"
</script>

</template>

<script setup>
import { ref } from 'vue';
import axios from 'axios';

const dateDebut = ref('');
const dateFin = ref('');
const selectedStatut = ref('');
const contrats = ref([]);
const statuts = ref([]);

const fetchContrats = async () => {
  try {
    const response = await axios.get('/api/contrats', {
      params: {
        dateDebut: dateDebut.value,
        dateFin: dateFin.value,
        statut: selectedStatut.value
      }
    });
    contrats.value = response.data;
    const apiData = response.data;
    createExcelFile(apiData);
  } catch (error) {
    console.error(error);
  }
};

// Chargement des statuts depuis l'API lors du montage du composant
onMounted(async () => {
  try {
    const response = await axios.get('/api/statuts');
    statuts.value = response.data;
  } catch (error) {
    console.error(error);
  }
});
</script>
