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
                                            <h4 class="card-title mb-0 flex-grow-1">Interface d'extraction des statistiques au format Excel selon les besoins</h4>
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
                                                    <div v-if="store.user?.team_id == '1'" class="col-xl-3 mb-3">
                                                        <label for="statut">campagnies d'assurance :</label>
                                                        <select v-model="assureur"  class="form-control">
                                                        <option value="">Choisir la campagnie d'assurance</option>
                                                        <option value="">Toutes les campagnies d'assurance</option>
                                                        <option v-for="inter in intermediaires" :key="inter.id" :value="inter.id">{{ inter.NomPartenaire}}</option>
                                                        </select>
                                                    </div>
                                                    <div v-else-if="store.user?.team_id == '2'" class="col-xl-3 mb-3">
                                                        <label for="statut">Intermediaire :</label>
                                                        <select v-model="inter"  class="form-control">
                                                        <option value="">Choisir l'intérmediaire</option>
                                                        <option value="">Tous les intérmediaires</option>
                                                        <option v-for="inter in intermediaires" :key="inter.id" :value="inter.id">{{ inter.NomPartenaire}}</option>
                                                        </select>
                                                    </div>
                                                    <div v-else class="col-xl-3 mb-3">
                                                        <label for="statut">Intermediaire:</label>
                                                        <select v-model="inter"  class="form-control">
                                                        <option value="">Ma structure</option>
                                                       <!--  <option value="">Tous les intérmediaires</option>
                                                        <option v-for="inter in intermediaires" :key="inter.id" :value="inter.id">{{ inter.NomPartenaire}}</option> -->
                                                        </select>
                                                    </div>
                                                    <div class="col-xl-2 mb-3">
                                                        <label for="statut">Statut :</label>
                                                        <select v-model="statuts"  class="form-control">
                                                        <option value="">Tous les statuts</option>
                                                        <option value="10">Validé</option>
                                                        <option value="8">Non validé</option>
                                                        </select>
                                                    </div>
                                                     <div class="col-xl-3 mb-3 mt-4">
                                                     <button type="submit" class="btn btn-danger">Rechercher</button>
                                                     <button @click="exportExcel" class="btn btn-success">Exporter</button>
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
                                                            <th>TAUX </th>
                                                            <th>PRIME TOTALE</th>
                                                            <th>VALEUR MARCHANDISE</th>
                                                            <th>ASSUREUR</th>
                                                            <th>ASSURE</th>
                                                            <th>MANDATAIRE</th>
                                                            <th>MOBILE</th>
                                                            <th>TELEPHONE</th>
                                                            <th>VILLE</th>
                                                            <th>EMAIL</th>
                                                            <th>ADRESSE</th>
                                                            <th>INTERMEDIAIRE</th>
                                                            <th>DATE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="assurance in assurances" :key="assurance.id">
                                                            <td>{{ assurance.NoPolice }}</td>
                                                            <td>{{ assurance.Taux }} %</td>
                                                            <td>{{ assurance.PrimeTotale}} XAF</td>
                                                            <td>{{ assurance.ValeurAssurance }} XAF</td>
                                                            <td>{{ assurance.Assureur }}</td>
                                                            <td>{{ assurance.Assure }}</td>
                                                            <td>{{ assurance.Mandataire }}</td>
                                                            <td>{{ assurance.Mobile}}</td>
                                                            <td>{{ assurance.Telephone }}</td>
                                                            <td>{{ assurance.Ville }}</td>
                                                            <td>{{ assurance.Email }}</td>
                                                            <td>{{ assurance.Adresse }}</td>
                                                            <td>{{ assurance.intermediaire}}</td>
                                                            <td>{{ formatDate(assurance.Validation) }}</td>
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

import { ref, onMounted, computed  } from 'vue';

//import { createExcelFile } from '../../composables/excel'; // Importez la fonction pour générer le fichier Excel
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import xlsx from 'xlsx/dist/xlsx.full.min';
import Footer from "../../components/layouts/Footer.vue"
import useStats from "../../composables/stats"
import { UserStore } from '../../store/UserStore';

const store = UserStore();

const { assureur, intermediaires, assurances, dateFin, inter, statuts, dateDebut, getAssurances, getStatuts, getInters } = useStats()
// Chargement des statuts depuis l'API lors du montage du composant
onMounted(getInters);
onMounted(getAssurances);

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

const exportExcel = () => {
  const XLSX = xlsx;
  const workbook = XLSX.utils.book_new();
  const worksheet = XLSX.utils.json_to_sheet(assurances.value); // Utilisez contrats.value au lieu de framework.value
  XLSX.utils.book_append_sheet(workbook, worksheet, "assurances"); // Utilisez "contrats" comme nom de feuille
  XLSX.writeFile(workbook, "assurances.xlsx");
};
</script>
