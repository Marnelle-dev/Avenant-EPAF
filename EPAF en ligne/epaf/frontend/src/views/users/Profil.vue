<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="h-100">
                            <div class="row">
                                <div class="col-xl-3">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1"><button class="btn w-100 mb-1 btn-success"
                                                    type="button" 
                                                    @click="openModal">
                                                    Télécharer ma photo de profil
                                                </button></h4>
                                            <div class="flex-shrink-0">
                                               
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                                <img v-bind:src="store.user?.profile_photo_path" :width="350" alt="Photo profil" class="round">
                                            </div>
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                                <div class="col-xl-5">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Mon profil</h4>
                                            <div class="flex-shrink-0">
                                                <!-- <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-borderless align-middle table-nowrap table-striped mb-0">
                                                    <tbody>
                                                        <tr  >
                                                    <th>NOM ET PRENOMS</th>
                                                    <td>{{ store.user?.name }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Identifiant</td>
                                                    <td>{{ store.user?.username }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Role</td>
                                                    <td>{{ store.role }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Mobile</td>
                                                    <td>{{ store.user?.mobile }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Email</td>
                                                    <td>{{ store.user?.email }}</td>
                                                    </tr> 
                                                    <tr>
                                                    <td>Inscris depuis:</td>
                                                    <td>{{ store.user?.created_at }}</td>
                                                    </tr>                                                 
                                                    </tbody>
                                                </table>
                                            </div>
                                            </div>
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                                 <div class="col-xl-4">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Changer mon mot de passe</h4>
                                            <div class="flex-shrink-0">
                                               
                                            </div>
                                        </div>
                                            <div class="card-body">
                                                 <form  @submit.prevent="PassChange">
                                                <div class="col-xl-12 mb-3">      
                                                    <input type="password" v-model="form.currentPassword" class="form-control" placeholder="Mot de passe actuel">
                                                </div> 
                                                <div class="col-xl-12 mb-3">      
                                                    <input type="password" v-model="form.newPassword" class="form-control" placeholder="Nouveau mot de passe">
                                                </div>
                                                <div class="col-xl-12 mb-3">      
                                                    <input type="password" v-model="form.confirmPassword" class="form-control" placeholder="Confirmer le nouveau mot de passe">
                                                </div>
                                                <div class="col-xl-12 mb-3">      
                                                    <button type="submit" class="btn w-100 mb-1 btn-danger">Changer le mot de passe</button>
                                                </div>
                                                 </form>    
                                            </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                            </div> <!-- end row-->
                </div> <!-- end .h-100-->
            </div>
        </div>
         <Footer/>
    </div>
</div>
 <div class="modal fade" id="create_contrat" tabindex="-1" aria-labelledby="create_contrat_label" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="create_contrat_label">Téléchargement de la photo du profil</h5>
                    <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">           
                        <div class="card-body p-0">                      
                        <form @submit.prevent="submitForm">
                            <div class="col-xl-12 mb-3">
                                <label for="logo">Photo de votre profil:</label>
                                <input type="file" class="form-control" id="photo" @change="onLogoChange" />
                            </div>                
                            <button class="btn w-100 mb-1 btn-success" type="submit">Enregistrer</button>
                        </form>
                        </div>
                    </div>                 
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import { reactive, onMounted, ref } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../components/layouts/Footer.vue";
import { UserStore } from '../../store/UserStore';
import useProfils from '../../composables/profils'

const store = UserStore();
onMounted(async () => {
    await store.setUser();
    await store.setRole();
});

const form = reactive({
    currentPassword:'',
    newPassword:'',
    confirmPassword:''
})

const state = reactive({
    create_contrat: null,
});

const photo = ref(null);
const organisationId = ref('');

    function onLogoChange(event) {
      photo.value = event.target.files[0];
    }

    async function submitForm() {
      const formData = new FormData();
      formData.append('photo', photo.value);
      await updateUser(formData);
}
    
const { errors, user, profil, updateUser, getUser, changePassword} = useProfils()
onMounted(getUser);

const PassChange = async () => {
    await changePassword({ ...form });
    await getUser();
}


</script>
