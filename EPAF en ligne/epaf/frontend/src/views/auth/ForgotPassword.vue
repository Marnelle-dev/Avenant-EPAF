<template>
    <div>
  <div class="auth-page-wrapper pt-5">
        <!-- auth page bg -->
        <div class="auth-one-bg-position auth-one-bg" id="auth-particles">
            <div class="bg-overlay"></div>

            <div class="shape">
                <svg xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 1440 120">
                    <path d="M 0,36 C 144,53.6 432,123.2 720,124 C 1008,124.8 1296,56.8 1440,40L1440 140L0 140z"></path>
                </svg>
            </div>
        </div>

        <!-- auth page content -->
        <div class="auth-page-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center mt-sm-5 mb-4 text-white-50">
                            <div>
                                <router-link :to="{name:'Home'}" class="d-inline-block auth-logo">
                                    <img src="/assets/images/logo-light.png" alt="" height="80">
                                </router-link>
                            </div>
                            <p class="mt-3 fs-15 fw-medium">E-PAFGUOT</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">
                            <div class="card-body p-1">
                                <div class="text-center mt-2">
                                    <p class="text-muted">Réinitialiser le mot de passe avec E-PAFGUOT</p>

                                    <lord-icon src="https://cdn.lordicon.com/rhvddzym.json" trigger="loop" colors="primary:#0ab39c" class="avatar-xl">
                                    </lord-icon>

                                </div>

                                <div class="alert alert-borderless alert-warning text-center mb-2 mx-2" role="alert">
                                   Entrez votre e-mail et des instructions vous seront envoyées !
                                </div>
                                <div class="p-2">
                                    <form  @submit.prevent="handlePasswordReset">
                                        <div class="mb-4">
                                            <label class="form-label">E-mail</label>
                                            <input type="email" v-model="email" class="form-control" id="email" placeholder="Enter Email">
                                        </div>

                                        <div class="text-center mt-4">
                                             <button type="submit" class="btn w-100 btn-success" :disabled="isSubmitting">
                                                <span v-if="isSubmitting">Envoi en cours...</span>
                                                <span v-else>Envoyer le lien de réinitialisation</span>
                                            </button>
                                        </div>
                                    </form><!-- end form -->
                                </div>
                            </div>
                                
                            
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="mt-4 text-center">
                            <p class="mb-0">Vous n'avez pas de compte E-PAFGUOT? <a href="#" class="fw-semibold text-primary text-decoration-underline"> S'inscrire </a> </p>
                        </div>

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->
    </div>
    </div>
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useToast } from "vue-toastification";
import axios from 'axios';
import { useRouter } from "vue-router"
import { UserStore } from "../../store/UserStore"

const router = useRouter()
const store = UserStore()
const toast = useToast()
const showNoAssureFound = ref(false);
const isSubmitting = ref(false);

const email = ref('');
 
let errors= ref('')

const handlePasswordReset = async () => {
  if (isSubmitting.value) {
    return;
  }
  // Mettre isSubmitting à true pour indiquer que l'envoi est en cours
  isSubmitting.value = true;
  try {
        // Logique de réinitialisation du mot de passe avec l'e-mail
        const response = await axios.post('/api/password/email', { email: email.value });
         // Autres actions après le succès de la réinitialisation du mot de passe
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

<style  scoped>

</style>