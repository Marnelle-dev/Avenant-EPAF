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
                                            <h4 class="card-title mb-0 flex-grow-1"><input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher..." /></h4>
                                            <div class="flex-shrink-0">
                                                   <button 
                                                    type="button" 
                                                    class="btn btn-info"
                                                    data-bs-toggle="modal" data-bs-target=".createpart"
                                                   >
                                                    Nouveau partenaire
                                                </button>
                                            </div>
                                        </div>
                                         <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div class="table-responsive table-card">
                                          
                                                <table id="example" class="table table-borderless table-centered align-middle">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">NIU</th>
                                                            <th scope="col">Nom</th>
                                                            <th scope="col">Téléphone</th>
                                                            <th scope="col">E-mail</th>
                                                            <th scope="col">Type</th>
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="partenaire in listpart" :key="partenaire.id">
                                                            <td>{{ partenaire.NiuPartenaire }}</td>
                                                            <td>{{ partenaire.NomPartenaire }}</td>
                                                            <td>{{ partenaire.Telephone }}</td>
                                                            <td>{{ partenaire.Email }}</td>
                                                            <td>{{ partenaire.type_partenaire.Description }}</td>
                                                            <td><span class="badge badge-soft-success"> {{ partenaire.statut.nomstatut }}</span></td>
                                                            <td>
                                                                 <router-link :to="{ name: 'partenaire.show', params: { id: partenaire.id }}" class="btn btn-info">
                                                                    Afficher
                                                                </router-link>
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
                    
                  



<div class="modal fade createpart" tabindex="-1" aria-labelledby="createpart" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-3 bg-soft-info">
            <h5 class="modal-title" id="createpart">
            CREATION DU NOUVEAU PARTENAIRE</h5>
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
                        <nav>
                            <div class="step-arrow-nav mb-4">
                                <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                         type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                         :class="{'active': step == 1 }">STRUCTURE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 2 }">UTILISATEUR</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 3}" aria-selected="false">RESUME</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience"
                                         type="button" role="tab" aria-controls="pills-experience"
                                         :class="{'active': step == 4}" aria-selected="false">Fin</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>
                        <form v-on:submit.prevent="savePartenaire">
                        <section v-if="step ==1">
                          <div class="mt-6">
                                <div class="mb-3">
                                <label for="nom" class="form-label">NOM: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NomPartenaire"
                                    placeholder="Nom de votre nom et structure"
                                    v-model="form.NomPartenaire">
                                </div>
                                <div class="mb-3">
                                <label for="Telephone" class="form-label">Telephone: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Telephone"
                                    placeholder="Numéro de téléphone" 
                                    v-model="form.Telephone" required>
                                </div>
                               <!--   <div class="mb-3">
                                <label for="Telephone" class="form-label">Prefixe(CodeA): <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="codeA"
                                    placeholder="Numéro de téléphone" 
                                    v-model="form.CodeA" required>
                                </div> -->
                                <div class="mb-3">
                                <label for="Mobile" class="form-label">NIU <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NiuPartenaire"
                                    placeholder="NIU du partenaire"
                                    v-model="form.NiuPartenaire" required>
                                </div>
                                <div class="mb-3">
                                <label for="useremail" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="useremail"
                                    placeholder="Enter email address"
                                    v-model="form.Email" required>
                                </div>
                                <div class="mb-3">
                                        <div class="mb-3">
                                <label for="Mobile" class="form-label">Adresse<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AdressePartenaire"
                                    placeholder="Adresse de la Direction du partenaire..."
                                    v-model="form.AdressePartenaire" required>
                                </div>
                                <label for="type" class="form-label">Type de partenaire <span class="text-danger">*</span></label>
                                    <select name="type_partenaire_id"
                                    class="form-control" v-model="form.type_partenaire_id">
                                    <option value="">Choisir le type de partenaire</option>
                                    <option v-for="row in typepartenaires" :key="row.id" :value="row.id">{{ row.Description }}</option>
                                    </select>
                                </div>      
                                 <div v-if="form.type_partenaire_id == 4" class="mb-3">
                                <label for="type" class="form-label">Compagnie d'assurance rattachée <span class="text-danger">*</span></label>
                                    <select name="type_partenaire_id"
                                    class="form-control" v-model="form.assurance">
                                    <option value="">Choisir la compagnie d'assurance</option>
                                    <option v-for="row in listpart" :key="row.id" :value="row.id">{{ row.NomPartenaire }}</option>
                                    </select>
                                </div>      
                          </div>
                        </section>
                        <section  v-if="step ==2">
                          <div class="mt-4">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nom de Prénom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name"
                                placeholder="Entrer votre nom et prénom" required
                                v-model="form.name">
                            </div>
                            <div class="mb-3">
                                <label for="username" class="form-label">Identifiant<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username"
                                placeholder="Entrer votre identifiant" required
                                v-model="form.username"
                                >
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email"
                                placeholder="Enter email adresse" required
                                  v-model="form.email">
                            </div>
                            <div class="mb-3">
                                <label for="mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile"
                                placeholder="Entrer le numéro mobile" required
                                  v-model="form.mobile">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password-input">Password</label>
                                <div class="position-relative auth-pass-inputgroup">
                                    <input type="password" class="form-control pe-5 password-input"
                                    onpaste="return false" placeholder="Enter password"
                                      id="password-input" aria-describedby="passwordInput" 
                                      pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" required
                                      v-model="form.password"
                                    >
                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>
                          </div>
                        </section>
                        <section v-if="step ==3">
                        <div class="mt-4">
                            <div class="text-center mt-2">      
                              <p class="text-muted"><b>RECAPITULATIF DE VOTRE SAISIE</b></p>
                            </div>
                              
                            <div class="p-2 mt-1"> 
                                      <p class="recap" v-text="form.NomPartenaire"></p>
                                      <p class="recap" v-text="form.Telephone"></p>
                                      <p class="recap" v-text="form.Mobile"></p>
                                      <p class="recap" v-text="form.Email"></p>
                                      <p class="recap" v-text="form.type_partenaire_id"></p>
                                      <p class="recap" v-text="form.name"></p>
                                      <p class="text-muted"><b>UTILISATEUR</b></p>
                                      <p class="recap" v-text="form.username"></p>
                                      <p class="recap" v-text="form.email"></p>
                                      <p class="recap" v-text="form.mobile"></p>
                                      <p class="recap" v-text="form.password"></p>
                              </div>
                          </div>
                           <div class="p-2 mt-1"><button class="btn w-100 btn-success" type="submit"><h3>Je m'inscris</h3></button></div>
                        </section>
                        
                      </form>
                    </div>
                       
                  <div class="flex items-center justify-content-between"
                  v-if="step < 4" >
                  <button v-on:click="previewStep" class="btn btn-primary"
                  type="submit" v-if="step > 0">
                      <i class="ri-arrow-left-line align-middle ms-1"></i>
                      Précedent
                      </button>
                    <button v-on:click="nextStep" class="btn btn-primary" style="float: inline-end;" type="submit">
                      Suivant 
                      <i class="ri-arrow-right-line align-middle ms-1"></i>
                  </button>
                </div> 
                </div>
            </div>
    </div> 
</div> 


                                            
</template>
<script setup>
import { reactive, onMounted, ref, watch } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import Pagination from 'vue-pagination-2'
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../components/layouts/Footer.vue"
import usePartenaires from '../../composables/partenaires'
//import nombreEnLettres from 'nombre-en-lettres';
let debounceTimer = null;
const step = ref(1);

const form = reactive({
        NomPartenaire:'',
        Telephone:'',
        NiuPartenaire:'',
        Email:'',
        type_partenaire_id:'',
        name: '',
        AdressePartenaire:'',
        name:'',
        username:'',
        assurance:'',
        email:'',
        mobile:'',
        password: '',
        document:null,
})

const { errors, loading, listpart,  searchQuery, totalRecords, partenaires, getPartenaires, typepartenaires, ListPartenaires, getTypepartenaires, storePartenaire } = usePartenaires()
onMounted(ListPartenaires)

onMounted(getTypepartenaires)
const savePartenaire = async () => {
    await storePartenaire({ ...form });
    onMounted(ListPartenaires)
} 


 const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
 }

 
// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    ListPartenaires();
  }, 800); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

// Récupérer les enregistrements avec la nouvelle recherche
watch(searchQuery, () => {
  handleInput();
});
 
</script>

<style scoped>
.recap {
    text-decoration-color: black;
    background-color:rgba(129, 152, 141, 0.147);
    overscroll-behavior-x: 2px;
    font-size: 16px;
    font-weight: 700;
    padding:0px 1px 1px 4px;
    font-family: 'Inter,sans-serif';
  
}
</style>
