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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des dernières inscriptions </h4>
                                            <div class="flex-shrink-0">
                                                <!-- <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                                 <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher..." />
                                                 <!-- <button class="btn btn-info" @click="getInscriptions()">OK</button> -->
                                            </div>
                                        </div>
                              
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-borderless table-centered ">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">Nom et prénoms</th>
                                                            <th scope="col">Identifiant</th>
                                                            <th scope="col">Email</th>
                                                            <th scope="col">Structure</th>
                                                            <td scope="col">Groupe</td>
                                                            <td scope="col">Date</td>  
                                                            <td scope="col">Statut</td>                                                         
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="assure in inscriptions" :key="assure.id">
                                                            <td>{{assure.name}}</td>
                                                            <td>{{assure.username}}</td>
                                                            <td>{{assure.email }}</td>
                                                            <td>{{assure.Nom}}</td>
                                                            <td>{{assure.Teamdescription }}</td>
                                                            <td>{{ formatDate(assure.created_at)}}</td>
                                                             <td><span class="badge badge-soft-success"> {{ assure.nomstatut }}</span></td>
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
import Pagination from 'vue-pagination-2'
import Footer from "../../components/layouts/Footer.vue"
import useInscriptions from '../../composables/inscriptions'
//import VuePagination from 'laravel-vue-pagination';
//const pagination = ref({});
let debounceTimer = null;
const { loading, searchQuery, errors, inscriptions, getInscriptions, totalRecords } = useInscriptions()

onMounted(() => {
    getInscriptions();
});

// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getInscriptions();
  }, 800); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

// Récupérer les enregistrements avec la nouvelle recherche
watch(searchQuery, () => {
  handleInput();
});

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

</script>
