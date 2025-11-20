<template>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <div class="layout-wrapper landing">
    <NavbarVue/>

    <section class="section pb-0 hero-section" id="hero">
        <div class="bg-overlay bg-overlay-pattern"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-sm-10">
                    <div class="text-center mt-lg-5 pt-2">
                        <h3 class="display-8 fw-semibold mb-3 lh-base">Inscription</h3>
                    </div>
                    <div class="mt-1">
                        <div class="card mt-1">
                        <div class="card-body p-4">
                          <div v-if="errors">
                              <div v-for="(v, k) in errors" :key="k" style="color:red;">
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
                                        :class="{'active': step == 2 }">COORDONNES</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 3 }">UTILISATEUR</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 4}" aria-selected="false">RESUME</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>
                        <form v-on:submit.prevent="saveAssure">
                        <section v-if="step ==1">
                          <div class="mt-4">
                              <div class="mb-3">
                                <label for="type" class="form-label">Qui êtes vous? <span class="text-danger">*</span></label>
                                    <select name="type_assure_id"
                                    class="form-control" v-model="form.type_assure_id">
                                    <option value="">Choisir le type d'assurer</option>
                                    <option v-for="ass in typeassures" :key="ass.id" :value="ass.id">{{ ass.Description }}</option>
                                    </select>
                                </div>  
                              <div class="mb-3">
                                <label for="AssureNom" class="form-label">NOM: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureNom"
                                    placeholder="vos noms et prénoms"
                                    v-model="form.AssureNom">
                                </div>
                                <div class="mb-3">
                                <label for="AssureNIU" class="form-label">NIU <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureNIU"
                                    placeholder="Votre NIU"
                                    v-model="form.AssureNIU" required>
                                </div>
                                <div v-if="form.type_assure_id == 1|| form.type_assure_id === 3">
                                    <div class="mb-3">
                                <label for="Telephone" class="form-label">Raison Sociale: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureRaisonSocial"
                                    placeholder="AssureRaisonSocial" 
                                    v-model="form.AssureRaisonSocial" required>
                                </div>
                                <div class="mb-3">
                                <label for="Mobile" class="form-label">RCCM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureRCCM"
                                    placeholder="Votre RCCM" v-model="form.AssureRCCM" required>
                                </div>
                                
                                 <div class="mb-3">
                                <label for="AssureActivite" class="form-label">Activite <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureActivite"
                                    placeholder="Votre Activité"
                                    v-model="form.AssureActivite" required>
                                </div> 
                                </div>
                          </div>
                        </section>
                        <section v-if="step ==2">
                          <div class="mt-4">
                                 <div class="mb-3">
                                <label for="AssureAdresse" class="form-label">Adresse <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureAdresse"
                                    placeholder="Vptre Adresse"
                                    v-model="form.AssureAdresse" required>
                                </div>
                                 <div class="mb-3">
                                <label for="AssureBP" class="form-label">BP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureBP"
                                    placeholder="Vptre BP"
                                    v-model="form.AssureBP" required>
                                </div>
                                 <div class="mb-3">
                                <label for="type" class="form-label">Pays <span class="text-danger">*</span></label>
                                    <select name="AssurePays" id="AssurePays"
                                    class="form-control" v-model="form.AssurePays">
                                    <option value="">Choisir le Pays</option>
                                    <option v-for="paye in pays" :key="paye.id" :value="paye.Nom">{{ paye.Nom }}</option>
                                    </select>
                                </div> 
                                <div class="mb-3">
                                <label for="type" class="form-label">Departement <span class="text-danger">*</span></label>
                                    <select name="type_partenaire_id"
                                    class="form-control" v-model="form.departement_id">
                                    <option value="">Choisir le departement</option>
                                    <option v-for="depart in departements" :key="depart.id" :value="depart.id">{{ depart.NomDepartement }}</option>
                                    </select>
                                </div>
                                 <div class="mb-3">
                                <label for="AssureVille" class="form-label">Votre Ville <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="AssureVille"
                                    placeholder="Votre ville"
                                    v-model="form.AssureVille" required>
                                </div>       
                          
                          </div>
                        </section>
                        <section  v-if="step ==3">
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
                        <section v-if="step ==4">
                        <div class="mt-4">
                            <div class="text-center mt-2">      
                              <p class="text-muted"><b>RECAPITULATIF DE VOTRE SAISIE</b></p>
                            </div>
                                <div class="row">
                                    <div class="col-lg-6 p-2 mt-1"> 
                                      <p class="recap" v-text="form.AssureNom"></p>
                                      <p class="recap" v-text="form.AssureRaisonSocial"></p>
                                      <p class="recap" v-text="form.AssureRCCM"></p>
                                      <p class="recap" v-text="form.AssureNIU"></p>
                                      <p class="recap" v-text="form.AssureActivite"></p>
                                      <p class="recap" v-text="form.AssureAdresse"></p>
                                      <p class="recap" v-text="form.AssureBP"></p>
                                      <p class="recap" v-text="form.AssurePays"></p>
                                      
                              </div>
                                <div class="col-lg-6 p-2 mt-1"> 
                                     
                                      <p class="recap" v-text="form.departement_id"></p>
                                      <p class="recap" v-text="form.AssureVille"></p>
                                      <p class="recap" v-text="form.type_assure_id"></p>
                                      <p class="recap" v-text="form.username"></p>
                                      <p class="recap" v-text="form.email"></p>
                                      <p class="recap" v-text="form.mobile"></p>
                                      <p class="recap" v-text="form.password"></p>
                              </div>
                                </div>
                          </div>
                           <div class="p-2 mt-1"><button class="btn w-100 btn-success" type="submit"><h3>Je m'inscris</h3></button></div>
                        </section>
                        
                      </form>
                    </div>
                       
                  <div class="flex items-center justify-content-between"
                 >
                  <button v-on:click="previewStep" class="btn btn-primary"
                  type="submit" v-if="step > 1">
                      <i class="ri-arrow-left-line align-middle ms-1"></i>
                      Précedent
                      </button>

                  <button v-on:click="nextStep" class="btn btn-primary"
                   style="float: inline-end;" type="submit" v-if="step <4">
                      Suivent 
                      <i class="ri-arrow-right-line align-middle ms-1"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
      </div>
  </div>
</div>           
    </section>
    <section class="section" id="services">
        <div class="container">
            <div class="row justify-content-center">   
                <div class="col-lg-8">
                    
                </div>
            </div>
        </div>
    </section>
    <FrontFooterVue/>
    </div>
</body>
</template>
<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import NavbarVue from './layouts/front/Navbar.vue';
import useAssures from '../composables/inscriptions';
import FrontFooterVue from './layouts/front/FrontFooter.vue';
const step = ref(1);

const form = reactive({
    AssureNom:'',
    AssureRaisonSocial:'',
    AssureRCCM: '',
    AssureActivite:'',
    AssureAdresse:'',
    AssureBP:'',
    AssureVille:'',
    AssurePays: '',
    type_assure_id:'',
    departement_id:'',
    name:'',
    username:'',
    email:'',
    mobile:'',
    password:'',
})
const {errors, pays, getPays, departements, getDepartements, typeassures, getTypeassures, storeAssure } = useAssures()

onMounted(getPays)
onMounted(getDepartements)
onMounted(getTypeassures)

const saveAssure = async () => {
    await storeAssure({ ...form});
}   

const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
 }

</script>
<style scoped>
.recap {
    text-decoration-color: black;
    background-color:rgba(131, 213, 155, 0.618);
    overscroll-behavior-x: 2px;
    font-size: 20px;
    font-weight: 800;
    padding:0px 1px 1px 8px;
    font-family: 'Inter,sans-serif';
}
</style>