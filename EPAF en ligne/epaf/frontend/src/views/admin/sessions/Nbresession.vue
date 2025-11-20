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
                                            <h4 class="card-title mb-0 flex-grow-1">statistiques de nombre de session par jour</h4>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button>
                                                <button 
                                                    type="button" 
                                                    class="btn btn-primary" 
                                                    @click="openModal">
                                                    
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">JOUR</th>
                                                            <th scope="col">SESSIONS</th>
                                                            <th scope="col">PREMIERE CONNEXION</th>
                                                            <th scope="col">DERNIERE CONNEXION</th>
                                                           
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="row in nbrsessions" :key="row.id">
                                                            <td>{{ formatDateInLetters(row.date) }}</td>
                                                            <td><span class="badge badge-soft-success">{{ row.connex }}</span></td>
                                                            <td>{{ formatDate(row.created_at) }}</td>
                                                            <td>{{ formatDate(row.updated_at) }}</td>
                                                    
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
import Topbar from "../../../components/layouts/Topbar.vue";
import Sidebar from "../../../components/layouts/Sidebar.vue";
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../../components/layouts/Footer.vue"
import useStats from '../../../composables/stats'

const { nbrsessions,  getStats } = useStats()
onMounted(getStats)


const formatDate = (dateTimeString) => {
  const dateTime = new Date(dateTimeString);
  const options = {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
  };

  return new Intl.DateTimeFormat('fr-FR', options).format(dateTime);
};

const formatDateInLetters = (dateTimeString) => {
  const dateTime = new Date(dateTimeString);
  const options = {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  };

  return new Intl.DateTimeFormat('fr-FR', options).format(dateTime);
};

</script>
