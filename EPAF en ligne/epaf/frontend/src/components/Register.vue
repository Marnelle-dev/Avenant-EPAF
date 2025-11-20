<template>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <div class="layout-wrapper landing">
    <NavbarVue/>

    <section class="section pb-0 hero-section" id="hero">
        <div class="bg-overlay bg-overlay-pattern"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-sm-10">
                    <div class="text-center mt-lg-2 pt-1">
                        <h3 class="display-8 fw-semibold mb-3 lh-base">Inscription</h3>
                    </div>
                    <div class="mt-0 mt-sm-1 pt-sm-1">
                        <div class="card mt-2">
                        <div class="card-body p-4">
                          <div v-if="errors">
                              <div v-for="(v, k) in errors" :key="k" class="text-red rounded font-bold">
                                  <p v-for="error in v" :key="error" class="text-sm">
                                      {{ error }}
                                  </p>
                              </div>
                          </div>
                        <div>
                        <form v-on:submit.prevent="saveAssure">
                          <div class="row">
                              <div class="mb-3">
                                <label for="nom" class="form-label">VERIFIEZ VOTRE NIU: <span class="text-danger">*</span></label>
                                  <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher Votre NIU..." />
                              </div>
                              <div v-if="showNoAssureFound" style="background-color: rgba(255, 21, 21, 0.904); border-radius: 4px; padding:6px size:14px; color: #fff;">
                                
                                <p>Aucun résultat trouvé pour votre NIU. Assurez-vous de l'avoir bien saisi et que l'assuré soit inscrit au GUOT.</p>
                                <p>Si oui, veuillez contacter l'équipe de EPAF en cliquant sur le <a href="lien">lien suivant</a>.</p>
                              </div>   
                              <div  v-else-if="usager.length > 0">
                                <div v-for="user in usager" :key="user.id">
                                  <div style="background-color: rgba(5, 247, 49, 0.378); border-radius: 10px; padding:6px ">
                                 <div class="mb-3"> 
                                  <b>VOUS ETES: {{ user.Nom }}</b> 
                                </div>
                                <div class="mb-3"> 
                                  <b>VOTRE RCCM: {{ user.NoRC }}</b> 
                                </div>
                                <div class="mb-3"> 
                                  <b>VOTRE ADRESSE: {{ user.Adresse }} </b> 
                                </div>
                                </div>
                               <center class="mb-6 p-3"> <b>CREER VOTRE COMPTE UTILISATEUR</b> </center>
                                 <div class="row">
                                <div class="col-xl-6 mb-3">
                               <input type="hidden" class="form-control" id="usagerId" :value="user.id" readonly>
                                <input type="hidden" class="form-control" id="assuretype" :value="user.type_assure_id" readonly>
                                <label for="name" class="form-label">Nom de Prénom <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name"
                                placeholder="Entrer votre nom et prénom" required
                                v-model="name">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="username" class="form-label">Identifiant<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="username"
                                placeholder="Entrer votre identifiant" required
                                v-model="username"
                                >
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email"
                                placeholder="Enter email adresse" required
                                  v-model="email">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile"
                                placeholder="Entrer le numéro mobile" required
                                  v-model="mobile">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label class="form-label" for="password-input">Mot de passe</label>
                                <div class="position-relative auth-pass-inputgroup">
                                    <input type="password" class="form-control pe-5 password-input"
                                    onpaste="return false" placeholder="le mot de passe"
                                      id="password-input"  required
                                      v-model="password"
                                    >
                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label class="form-label" for="password-input">Confirmation Password</label>
                               
                                <input type="password" class="form-control" id="password-confirm" placeholder="Confirmez le mot de passe" required v-model="passwordConfirm" :class="{'is-invalid': password.value !== passwordConfirm.value}">
                                <div v-if="password.value !== passwordConfirm.value" class="invalid-feedback">Les mots de passe ne correspondent pas.</div>
                               
                            </div>
                             </div>
                             <div class="p-2 mt-1">
                              <button type="submit" class="btn w-100 btn-success" :disabled="isSubmitting">
                                <span v-if="isSubmitting">Envoi en cours...</span>
                                <span v-else><h3>Je m'inscris</h3></span>
                              </button>
                              <!-- <button class="btn w-100 btn-success" type="submit">Je m'inscris</button> -->
                            </div>
                            <div class="mb-3">
                            </div>                             
                              </div>
                              </div>
                        </div>                                          
                      </form>
                    </div>              
              </div>
            </div>
          </div>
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
import { useToast } from "vue-toastification";
import { onMounted, reactive, ref, watch } from 'vue';
import NavbarVue from './layouts/front/Navbar.vue';
import useInscriptions from '../composables/inscriptions';
import FrontFooterVue from './layouts/front/FrontFooter.vue';
const usager = ref('');
let debounceTimer = null;
let passwordConfirm = ref('');
const usagerId = ref('');
const assuretype = ref('');
const name = ref('');
const username = ref('');
const email = ref('');
const mobile = ref('');
const password = ref('');
const showNoAssureFound = ref(false);
const isSubmitting = ref(false);
const toast = useToast();
 
const { donne, searchQuery } = useInscriptions()

const getUsagers = async () => {
  try {
    let response = await axios.get('/api/listusagers', {
      params: {
        search: searchQuery.value || 0,
      },
    });
    usager.value = response.data;
   if (usager.value.length === 0) {
      showNoAssureFound.value = true;
    } else {
      showNoAssureFound.value = false;
    }
  } catch (error) {
    console.error(error);
  }
};

const saveAssure = async () => {
   isSubmitting.value = true;
    if (password.value !== passwordConfirm.value) {
        toast.error("Les mots de passe ne correspondent pas.");
     isSubmitting.value = false;
    return;
  }
    const formData = {
    name: name.value,
    username: username.value,
    email: email.value,
    mobile: mobile.value,
    password: password.value,
    usagerId: usager.value[0].id,
    assuretype: usager.value[0].type_assure_id,
  };
    try {
        await axios.post('/api/inscription', formData)
        toast.success("Votre enrollement a été effectué avec succès!");
          name.value = '';
          username.value = '';
          email.value = '';
          mobile.value = '';
          password.value = '';
          passwordConfirm.value = '';
          usager.value = '';  
         // location.reload();
        } catch (error) {
    console.error(error);
  }
    }

const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getUsagers();
  }, 500); // Délai de 300 millisecondes (ajustez selon vos besoins)
};

watch(searchQuery, () => {
  showNoAssureFound.value = false;

  setTimeout(() => {
    if (searchQuery.value && usager.value.length === 0) {
      showNoAssureFound.value = true;
    }
  }, 4800); // Modifier le délai selon vos besoins
});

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