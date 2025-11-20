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
                                            <h4 class="card-title mb-0 flex-grow-1">
                                                 MISE A JOUR DES COTATIONS
                                            </h4>
                                            <div class="flex-shrink-0">
                                                <input type="text" class="form-control" v-model="searchQuery" @input="handInput" placeholder="Rechercher..." />
                                               
                                            </div>
                                        </div>
                                        
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">No CERTIFICAT</th>
                                                            <th scope="col">MANDATAIRE</th>  
                                                            <th scope="col">ASSURE</th>                                       
                                                            <th scope="col">GARANTIE</th>
                                                            <th scope="col">VALEUR MARCHANDISE</th>
                                                             <th scope="col">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="cotation in cotations" :key="cotation.id">
                                                            <td>{{ cotation.NumeroCert }} </td>
                                                            <td>{{ cotation.Nom }} </td>
                                                            <td>{{ cotation.NomAssure }} </td>
                                                            <td>{{ cotation.NomGarantie }} ({{  cotation.tauxprime }}) </td>
                                                            <td>{{ cotation.Montant }} XAF</td>
                                                           <td >
                                                            <form @submit.prevent="updatePrimeContrat(cotation)">
                                                            <input type="hidden" :value="cotation.contrat" name="contrat">
                                                            <input type="hidden" :value="cotation.Montant" name="Montant">
                                                            <input type="hidden" :value="cotation.garantie" name="garantie">
                                                            <button type="submit" class="btn btn-warning">Mettre à jour</button>
                                                            </form>
                                                            </td>
                                                        </tr><!-- end tr -->
                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->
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
import { reactive, onMounted, ref, toRefs, computed, watch } from 'vue';
import { UserStore } from '../../store/UserStore';

import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import useCotations from '../../composables/cotations'
import Footer from "../../components/layouts/Footer.vue"
const store = UserStore();
const role = computed(() => store.getRole)

let debounceTimer = null;

const cotation = ref({
      contrat: null, // Remplacez null par la valeur initiale de l'API si nécessaire
      Montant: null, // Remplacez null par la valeur initiale de l'API si nécessaire
      garantie: null, // Remplacez null par la valeur initiale de l'API si nécessaire
});


const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

const {Montant, garantie, contrat, cotations, loading, searchQuery, getCotations, updatePrimeContrat } = useCotations()

onMounted(getCotations)
  
 const handInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getPrimes();
   }, 600); // Délai de 300 millisecondes (ajustez selon vos besoins)
 };

 watch(searchQuery, () => {
  handInput();
 });
   
</script>
