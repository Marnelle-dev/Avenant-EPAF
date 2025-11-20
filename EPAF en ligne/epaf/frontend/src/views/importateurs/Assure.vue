<template>
<Theloader v-if="loading"></Theloader>
<div v-else id="layout-wrapper">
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
                                            <h4 class="card-title mb-0 flex-grow-1"> <CreateA/></h4>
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
                                                <table id="example" class="table table-borderless table-centered ">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">Code</th>
                                                            <th scope="col">Nom</th>
                                                            <!-- <th scope="col">Rccm</th> -->
                                                            <th scope="col">NIU</th>
                                                            <td scope="col">VILLE</td>
                                                            <td scope="col">STATUT</td>                                                         
                                                            <th scope="col">ACTION</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="assure in assures" :key="assure.id">
                                                            <td>{{assure.Type }}</td>
                                                            <td>{{assure.Nom}}</td>
                                                            <!-- <td>{{assure.AssureRCCM}}</td> -->
                                                            <td>{{assure.NIU}}</td>
                                                            <td>{{assure.Ville}}</td>
                                                            <td><span class="badge badge-soft-success"> {{ assure.statut.nomstatut }}</span></td>
                                                            <td>
                                                            <router-link :to="{ name: 'assure.show', params: { id: assure.id }}" class="btn btn-success">
                                                                Afficher
                                                            </router-link>
                                                            </td>                         
                                                        </tr><!-- end tr -->

                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->  
                                                 <p class="m-2">{{ totalRecords }} enregistrements trouvés</p>
                                                <!-- <vue-pagination :pagination="pagination" @paginate="fetchAssures"></vue-pagination>   -->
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
import { reactive, onMounted, watch } from 'vue'
import Theloader from "../../components/Theloader.vue";
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue"
import useAssures from '../../composables/assures';
import CreateA from "./CreateA.vue"; 
/* const form = reactive({
        Nom:'',
        NIU:'',
        Email: '',
        mobile:'',
        Type:'',
        Telephone:'',
        Adresse: '',
        Ville:'',
        NoRC: '',
        BP:'',
}) */

let debounceTimer = null;

const { loading, errors, searchQuery, totalRecords, assures, getAssures, departements, getDepartements } = useAssures()
onMounted(getAssures)
onMounted(getDepartements)
/* 
const saveAssure = async () => {
    await storeAssure({ ...form });
}
 */
// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getAssures();
  }, 800); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

// Récupérer les enregistrements avec la nouvelle recherche
watch(searchQuery, () => {
  handleInput();
});

</script>
