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
                                            <h4 class="card-title mb-0 flex-grow-1">Liest des importateurs</h4>
                                            <div class="flex-shrink-0">
                                                <!-- <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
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
                                                            <th scope="col">Rccm</th>
                                                            <th scope="col">Niu</th>
                                                            <td scope="col">Ville</td>
                                                            <th scope="col">Adresse</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="ass in assures" :key="ass.id">
                                                            <td>{{ass.Code}}</td>
                                                            <td>{{ass.Nom}}</td>
                                                            <td>{{ass.NoRC}}</td>
                                                            <td>{{ass.NIU}}</td>
                                                            <td>{{ass.Ville}}</td>
                                                            <td>{{ass.Adresse}}</td>
                                                            <td>{{ass.Ville}}</td>
                                                            <td>
                                                                <span class="btn btn-success">Afficher</span>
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
import { reactive, onMounted } from 'vue'
import Theloader from "../../components/Theloader.vue";
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Pagination from 'vue-pagination-2'
import Footer from "../../components/layouts/Footer.vue"
import useAssures from '../../composables/assures'

const { loading, errors, currentPage, perPage,
        totalItems, assures, getAssures } = useAssures()
onMounted(getAssures)
</script>
