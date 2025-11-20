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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des messages</h4>
                                            <div class="flex-shrink-0">
                                               <!--  <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                                <button 
                                                    type="button" 
                                                    class="btn btn-info" data-bs-toggle="modal" 
                                                    data-bs-target=".createMessage   ">
                                                    Nouveau message
                                                </button>
                                            </div>
                                        </div>
                                        <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div class="table-responsive table-card">
                                                
                                                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">ID</th>
                                                            <th scope="col">MESSAGE</th>
                                                            <th scope="col">Utilisateur</th>
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="mess in messages" :key="mess.id">
                                                            <td>{{ mess.id }}</td>
                                                            <td>{{ mess.flashinfo }}</td>
                                                             <td>{{ mess.user }}</td>
                                                            <td>
                                                                <span v-if="mess.etat == 1" class="badge badge-soft-success">Actif</span>
                                                                 <span v-else class="badge badge-soft-danger">Inactif</span>
                                                            </td>
                                                            <td>
                                                                <button @click="toggleUser(user)"
                                                                    :class="mess.etat == 0 ? 'btn btn-soft-success fs-14 fw-medium mb-0' : 'btn btn-danger fs-14 fw-medium mb-0'">
                                                                {{ mess.etat == 1 ? 'Désactiver' : 'Activer' }}
                                                                </button>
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
        <div class="modal fade createMessage" id="myModal" tabindex="-1" aria-labelledby="createMessage" aria-hidden="true" ref="modal">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createMessage">Nouveau Message</h5>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                    <button type="button" class="btn-close"  data-bs-dismiss="modal" @click="closeModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form @submit.prevent="saveMessage">
                    
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Message<span class="text-danger">*</span></label>         
                        <textarea class="form-control" cols="5" rows="10" type="text" name="message" v-model="form.flashinfo" placeholder="Tapez votre message ici..."></textarea>
                    </div>
                   
                    <div class="col-xl-12 mb-3">
                        
                    </div><hr>
                    <div class="modal-footer">
                     <button type="button" class="btn btn-danger" @click="closeModal">Fermer</button>
                    
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                    <!-- <button type="submit" class="btn btn-success" :disabled="isSubmitting">
                    <span v-if="isSubmitting">Envoi en cours...</span>
                    <span v-else>Enregistrer</span>
                    </button> -->
                </div>
                   </form> 
                </div> 
                </div>
            </div>
        </div>


         <Footer/>
    </div>
</div>
</template>
<script setup>
import { reactive, onMounted, computed} from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import Footer from "../../components/layouts/Footer.vue"
import useMessages from '../../composables/messages'

const form = reactive({
    flashinfo: '',

})



const { errors, message, loading,  messages, getMessages, storeMessage } = useMessages()

onMounted(getMessages)

const saveMessage = async () => {
    await storeMessage({ ...form});
    await getMessages();

    resetForm();
}

 const resetForm = () => {
    form.flashinfo = '';

};

  const closeModal = () => {
     this.$bvModal.hide('myModal');
  };
</script>
