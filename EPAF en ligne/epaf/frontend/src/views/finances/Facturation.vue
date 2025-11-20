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
                                            <form @submit.prevent="getAssurances">
                                                <div class="row m-3">
                                                    <div class="col-xl-2 mb-3">
                                                        <label for="dateDebut">Date de début :</label>
                                                        <input type="date" class="form-control" v-model="dateDebut" required>
                                                    </div>
                                                    <div class="col-xl-2 mb-3">
                                                        <label for="dateFin">Date de fin :</label>
                                                        <input type="date" class="form-control" v-model="dateFin" required>
                                                    </div>
                                                    <div class="col-xl-3 mb-3">
                                                        <label for="statut">Intermediaire :</label>
                                                        <select v-model="selectedStatut"  class="form-control">
                                                        <option value="">Tous les statuts</option>
                                                        <option value="10">Validé</option>
                                                        <option value="8">Non Validé</option>
                                                        <!-- <option v-for="stat in statuts" :key="stat.id" :value="stat.id">{{ stat.nomstatut}}</option> -->
                                                        </select>
                                                    </div>
                                                    <div class="col-xl-2 mb-3">
                                                        <label for="statut">Statut :</label>
                                                        <select v-model="selectedStatut"  class="form-control">
                                                        <option value="">Tous les statuts</option>
                                                        <option value="10">Validé</option>
                                                        <option value="8">Non Validé</option>
                                                        <!-- <option v-for="stat in statuts" :key="stat.id" :value="stat.id">{{ stat.nomstatut}}</option> -->
                                                        </select>
                                                    </div>
                                                     <div class="col-xl-3 mb-3 mt-4">
                                                     <button type="submit" class="btn btn-primary">Rechercher</button>
                                                     <button @click="exportExcel" class="btn btn-primary">Exporter en Excel</button>
                                                     <!-- <button @click="exportToPDF" class="btn btn-primary">Exporter en PDF</button> -->
                                                    </div>
                                                </div>
                                            </form>
                                            <div v-if="assurances.length > 0">
                                                <p>Nombre total de contrats trouvés : {{ assurances.length }}</p>
                                            </div>
                                            <div class="table-responsive table-card m-3" v-if="assurances.length > 0">
                                              
                                                   <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                                                        <thead>
                                                        <tr>
                                                            <th>No POLICE</th>
                                                            <th>No CERTIFICAT </th>
                                                            <th>CREER PAR</th>
                                                            <th>ASSURE</th>
                                                            <th>NIU</th>
                                                            <th>VALIDER LE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="assurance in assurances" :key="assurance.id">
                                                            <td>{{ assurance.NoPolice }}</td>
                                                            <td>{{ assurance.NumeroCert }}</td>
                                                            <td>{{ assurance.Nom}}</td>
                                                            <td>{{ assurance.NomAssure }}</td>
                                                            <td>{{ assurance.NIUAssure }}</td>
                                                            <td>{{ formatDate(assurance.updated_at) }}</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div v-else>
                                                <p style="text-align:center;" >Aucun contrat trouvé.</p>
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
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import useStats from "../../composables/stats"
import Footer from "../../components/layouts/Footer.vue"

//import { exportToExcel, exportToPDF } from './exportHelpers';

// Fonction pour exporter en Excel
//const exportExcel = () => {
//  exportToExcel(assurances.value, 'export_assurances');
//};

// Fonction pour exporter en PDF
//const exportPDF = () => {
 // exportToPDF(assurances.value, 'export_assurances');
//};


const { users, selectedStatut, statut, contrats, assurances, dateFin, statuts, dateDebut, getAssurances, getStatuts } = useStats()
// Chargement des statuts depuis l'API lors du montage du composant
onMounted(getStatuts);
onMounted(getAssurances);

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};



</script>

