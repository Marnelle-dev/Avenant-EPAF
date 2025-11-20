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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des utilisateurs</h4>
                                            <div class="flex-shrink-0">
                                               <!--  <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                                <button 
                                                    type="button" 
                                                    class="btn btn-info" data-bs-toggle="modal" 
                                                    data-bs-target=".createUser   ">
                                                    Nouveau utilisateur
                                                </button>
                                            </div>
                                        </div>
                                        <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div class="table-responsive table-card">
                                                
                                                <table id="example" class="table table-bordered dt-responsive nowrap table-striped align-middle" style="width:100%">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">NOMS</th>
                                                            <th scope="col">IDENTIFIANT</th>
                                                            <th scope="col">EMAIL</th>
                                                            <th scope="col">MOBILE</th>
                                                            <!-- <th scope="col">ROLE</th> -->
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="user in users" :key="user.id">
                                                            <td>{{ user.name }}</td>
                                                            <td>{{ user.username }}</td>
                                                            <td>{{ user.email }}</td>
                                                            <td>{{ user.mobile }}</td>
                                                            <!-- <td>{{ role }}</td> -->
                                                            <td>
                                                                <!-- <span class="badge badge-soft-success">{{ user.statut.nomstatut }}</span> -->
                                                                <span v-if="user.statut_id === 1" class="badge badge-soft-success">Actif</span>
                                                                 <span v-else class="badge badge-soft-danger">Inactif</span>
                                                            </td>
                                                            <td><button @click="toggleUser(user)"
                                                                    :class="user.active === 1 ? 'btn btn-soft-success fs-14 fw-medium mb-0' : 'btn btn-info fs-14 fw-medium mb-0'">
                                                                {{ user.active === 1 ? 'Désactiver' : 'Activer/Désactiver' }}
                                                                </button>
                                                                                                                                <!--   <h5 class="btn btn-soft-warning fs-14 fw-medium mb-0"><span class="text-muted fs-11 ms-1">Modifier</span></h5>
                                                                <h5 class="btn btn-soft-success fs-14 fw-medium mb-0"><span class="text-muted fs-11 ms-1">Acitver</span></h5>
                                                                <h5 class="btn btn-soft-danger fs-14 fw-medium mb-0"><span class="text-muted fs-11 ms-1">Désactiver</span></h5> -->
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
        <div class="modal fade createUser" id="myModal" tabindex="-1" aria-labelledby="createUser" aria-hidden="true" ref="modal">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createUser">Nouvel utilisateur</h5>
                    <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                    <button type="button" class="btn-close"  data-bs-dismiss="modal" @click="closeModal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form @submit.prevent="saveUser">
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Noms et prénoms<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="name" v-model="form.name" placeholder="Noms de prénoms ...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Identifiant<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="username" v-model="form.username" placeholder="Identifiant...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">E-mail<span class="text-danger">*</span></label>         
                        <input class="form-control" type="email" name="email" v-model="form.email" placeholder="E-mail...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Mobile<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="email" v-model="form.mobile">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Mot de passe<span class="text-danger">*</span></label>         
                        <input class="form-control" type="password" name="email" v-model="form.password">
                    </div>
                    <div class="col-xl-12 mb-3">
                        <label for="role">Role utilisateur:</label>
                        <div v-for="role in roles" :key="role.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input" type="checkbox" v-bind:id="role.id"
                                v-bind:value="role.id" v-model="form.roles" checked>
                                    <label class="form-check-label" v-bind:for="role.id">
                                    {{ role.name }}
                                </label>
                            </div>
                    </div><hr>
                    <div class="modal-footer">
                     <button type="button" class="btn btn-danger" @click="closeModal">Fermer</button>
                    
                    <!-- <button type="submit" class="btn btn-success">Enregistrer</button> -->
                    <button type="submit" class="btn btn-success" :disabled="isSubmitting">
                    <span v-if="isSubmitting">Envoi en cours...</span>
                    <span v-else>Enregistrer</span>
                    </button>
                </div>
                   </form> 
                </div> 
                </div>
            </div>
        </div>

        <div class="modal fade EditUser" tabindex="-1" aria-labelledby="EditUser" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createUser">Etditer l'utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div v-if="errors">
                        <div v-for="(v, k) in errors" :key="k" class="text-red rounded font-bold">
                            <p v-for="error in v" :key="error" class="text-sm">
                                {{ error }}
                            </p>
                        </div>
                    </div>
                <form @submit.prevent="saveUser">
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Noms et prénoms<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="name" v-model="form.name" placeholder="Noms de prénoms ...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Identifiant<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="username" v-model="form.username" placeholder="Identifiant...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">E-mail<span class="text-danger">*</span></label>         
                        <input class="form-control" type="email" name="email" v-model="form.email" placeholder="E-mail...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Mobile<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="email" v-model="form.mobile">
                    </div>
                    <!-- <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Mot de passe<span class="text-danger">*</span></label>         
                        <input class="form-control" type="password" name="email" v-model="form.password">
                    </div> -->
                    <!-- <div class="col-xl-12 mb-3">
                        <label for="role">Role utilisateur:</label>
                        <div v-for="role in roles" :key="role.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input" type="checkbox" v-bind:id="role.id"
                                v-bind:value="role.id" v-model="form.roles" checked>
                                    <label class="form-check-label" v-bind:for="role.id">
                                    {{ role.name }}
                                </label>
                            </div>
                    </div> -->
                    <hr>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-danger" @click="closeModal">Fermer</button>
                    <button type="submit" class="btn btn-success">Enregistrer</button>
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
import useUsers from '../../composables/users'

const form = reactive({
    name: '',
    username: '',
    email: '',
    mobile: '',
    password: '',
    roles:[],
})



const { errors, toggleUser, loading, isSubmitting, roles, users, getUsers, storeUser } = useUsers()

onMounted(getUsers)

const saveUser = async () => {
    await storeUser({ ...form});
    await getUsers();

    resetForm();
}

 const resetForm = () => {
    form.name = '';
    form.username = '';
    form.email = '';
    form.mobile = '';
    // Réinitialisez les autres champs de formulaire
};

  const closeModal = () => {
     this.$bvModal.hide('myModal');
  };
</script>
