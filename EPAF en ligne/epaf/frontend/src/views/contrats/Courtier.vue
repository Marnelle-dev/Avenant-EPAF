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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des contrats</h4>
                                            <div class="flex-shrink-0">
                                                <!-- <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                                 <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher..." />
                                            </div>
                                        </div>
                                         <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">N° Police</th>
                                                            <th scope="col">Courtier</th>
                                                            <th scope="col">Assuré</th>
                                                            <th scope="col">Importateur/Transitaire</th>
                                                            <th scope="col">Valeur</th>
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="con in contrats" :key="con.id">
                                                            <td>{{ con.NoPolice }}</td>
                                                            <td>{{ con.intermediaire }}</td>
                                                             <td>{{ con.NomAssure }}</td>
                                                             <td>{{ con.Nom }}</td>
                                                            <td>{{ con.ValeurAssurance }} XAF</td>                                                        
                                                            <td><span class="badge badge-soft-success">{{ con.nomStatut }}</span></td>
                                                            <td>
                                                                <router-link :to="{ name: 'contrats.show', params: { id: con.id }}" class="btn btn-info">
                                                                    Afficher
                                                                </router-link>                                                               
                                                            </td>       
                                                        </tr><!-- end tr -->
                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->
                                                
                                                  <button class="btn btn-info m-2"  @click="goToPage(currentPage - 1)" :disabled="currentPage === 1">Précédent</button>
                                                    <span class="btn btn-primary btn-icon">{{ currentPage }}</span>
                                                    <button class="btn btn-info m-2" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages">Suivant</button>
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
import { UserStore } from '../../store/UserStore';
import { reactive, onMounted, ref, toRefs, defineComponent, computed, watch } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import useIntermediaires from '../../composables/intermediaires'
import Footer from "../../components/layouts/Footer.vue"


const store = UserStore();
const role = computed(() => store.getRole)
 let debounceTimer = null;

const { errors, loading, contrats, searchQuery, totalRecords, currentPage, totalPages, goToPage, getCourtierContrats, storeContrat } = useIntermediaires()

onMounted(getCourtierContrats)

// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getCourtierContrats();
  }, 800); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

// Récupérer les enregistrements avec la nouvelle recherche
watch(searchQuery, () => {
  handleInput();
});

</script>
