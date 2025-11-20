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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des utilisateurs
                                                <!--  <button 
                                                    type="button" 
                                                    class="btn btn-info" data-bs-toggle="modal" 
                                                    data-bs-target=".createUser">
                                                    Nouveau utilisateur
                                                </button> -->
                                            </h4>
                                            <div class="flex-shrink-0">
                                              <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher..." />
                                                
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
                                                             <th scope="col">GROUPE</th>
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
                                                            <td>{{ user.Teamdescription }}</td>
                                                            <!-- <td>{{ role }}</td> -->
                                                            <td>
                                                                <!-- <span class="badge badge-soft-success">{{ user.statut.nomstatut }}</span> -->
                                                                <span v-if="user.statut_id === 1" class="badge badge-soft-success">Actif</span>
                                                                 <span v-else class="badge badge-soft-danger">Inactif</span>
                                                            </td>
                                                            <td>
                                                                <button @click="toggleUser(user)"
                                                                    :class="user.active === 1 ? 'btn btn-soft-success fs-11 fw-medium mb-0' : 'btn btn-info fs-11 fw-medium mb-0'">
                                                                {{ user.active === 1 ? 'Désactiver' : 'Activer' }}
                                                                </button>

                                                                <button @click="editUser(user)" class="btn btn-warning fs-11 fw-medium mb-0" data-bs-toggle="modal" data-bs-target=".editUser">
                                                                    Editer
                                                                </button>

                                                                <button @click="resetUser(user)" class="btn btn-danger fs-11 fw-medium mb-0" data-bs-toggle="modal" data-bs-target=".resetUser">
                                                                    Reset Pass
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
        <div class="modal fade editUser" tabindex="-1" aria-labelledby="editUser" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createUser">Etditer l'utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form @submit.prevent="saveUser">
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Noms et prénoms<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="name" v-model="editedUser.name" placeholder="Noms de prénoms ...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Identifiant<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="username" v-model="editedUser.username" placeholder="Identifiant...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">E-mail<span class="text-danger">*</span></label>         
                        <input class="form-control" type="email" name="email" v-model="editedUser.email" placeholder="E-mail...">
                    </div>
                    <div class="col-xl-12 mb-3">      
                        <label for="type" class="form-label">Mobile<span class="text-danger">*</span></label>         
                        <input class="form-control" type="text" name="mobile" v-model="editedUser.mobile">
                    </div>
                   
                    <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-danger" @click="closeModal">Fermer</button> -->
                    <button type="submit" class="btn w-100 btn-success">METTRE A JOUR</button>
                </div>
                   </form> 
                </div> 
                </div>
            </div>
        </div>

        <div class="modal fade resetUser" tabindex="-1" aria-labelledby="resetUser" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="resetUser">Initialiser le mot de passe de: {{resetedUser.name}}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                 <p style="color:red; font-weight: bold;">Voulez-vous vraiment effectuer cette action?</p>
                <form @submit.prevent="handlePasswordReset">
                   
                    <div class="col-xl-12 mb-3">      
                        <input class="form-control" type="email" name="email" v-model="resetedUser.email" readonly>
                    </div>
                   <!-- <button type="submit" class="btn w-100 btn-danger">Réinitialisation le mot de passe</button> -->
                    <button @click="resetPassword" class="btn w-100 btn-danger fs-11 fw-medium mb-0" :disabled="isSubmitting">
                    <span v-if="isSubmitting">Envoi en cours...</span>
                    <span v-else>Réinitialiser le mot de passe</span>
                    </button>
                                    
                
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
import { reactive, onMounted, ref, watch } from 'vue'
import axios from 'axios';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import { useToast } from "vue-toastification";
import Footer from "../../components/layouts/Footer.vue"
import useUsers from '../../composables/users'
const toast = useToast();
const isSubmitting = ref(false);
const editedUser = reactive({
    id: null,
    name:'',
    username:'',
    email:'',
    mobile:'',
    password:'',
    roles:[],
})

const editUser = (user) => {
    editedUser.id = user.id;
    editedUser.name = user.name;
    editedUser.username = user.username;
    editedUser.email = user.email;
    editedUser.mobile = user.mobile;
}

const resetedUser = ref({
  email: ''
});

// Fonction pour ouvrir le modal de réinitialisation du mot de passe
const resetUser = (user) => {
  // Ouvrir le modal
  const modal = new bootstrap.Modal(document.querySelector('.resetUser'));
   // Extraire l'e-mail de l'objet de l'utilisateur et le stocker dans resetedUser
  resetedUser.value.email = user.email;
  resetedUser.value.name = user.name;
};


let debounceTimer = null;

const { errors, toggleUser, loading, roles, users, searchQuery, getUsersList, totalRecords, getUsers, updateUser } = useUsers()

onMounted(getUsersList)

const saveUser = async () => {

    await updateUser(editedUser);
    await getUsersList();
    await resetForm();

    const index = users.value.findIndex(user => user.id === editedUser.value.id);
  if (index !== -1) {
    users.value[index] = { ...editedUser.value };
  }
 
}

const resetForm = () => {
  // Réinitialiser le formulaire en vidant les champs
  editedUser.id = null;
  editedUser.name = '';
  editedUser.username = '';
  editedUser.email = '';
  editedUser.mobile = '';
  editedUser.password = '';
  editedUser.roles = [];
};

// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getUsersList();
  }, 800); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

// Récupérer les enregistrements avec la nouvelle recherche
watch(searchQuery, () => {
  handleInput();
});

// Fonction pour réinitialiser le mot de passe
const handlePasswordReset = async () => {
  // Vérifier si la réinitialisation est déjà en cours
  if (isSubmitting.value) {
    return;
  }

  // Mettre isSubmitting à true pour indiquer que l'envoi est en cours
  isSubmitting.value = true;

  try {
    // Récupérer l'e-mail de l'utilisateur en cours
      const email = resetedUser.value.email;
    
    const response = await axios.post('/api/password/email', { email: email });

    toast.success("Lien de réinitialisation envoyé avec succès !");
    isSubmitting.value = false;
  } catch (error) {

      console.error(error);
     if (error.response.status === 422 && error.response.data.errors && error.response.data.errors.email) {
      toast.error("E-mail invalide ou n'existe pas. Veuillez vérifier votre adresse e-mail.");
    } else {
      toast.error("Une erreur s'est produite. Veuillez réessayer.");
    }
      isSubmitting.value = false;
     
  }
};
</script>
