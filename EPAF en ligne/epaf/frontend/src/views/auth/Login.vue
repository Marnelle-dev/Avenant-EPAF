<template>
    <div>
        <MyModal></MyModal>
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
                            <p class="mt-3 fs-15 fw-medium" style="color:aliceblue; font-size:24px">  <marquee v-for="message in messageactif" :key="message.id">{{ message.flashinfo }}</marquee></p>
                        </div>
                    </div>
                </div>
                <!-- end row -->
               
                <div class="row justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h4 class="text-primary">Content de vous revoir !</h4>
                                    <p class="text-muted">Connectez-vous pour continuer dans E-PAFGUOT.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <form @submit.prevent="handlogin">

                                        <div class="mb-3">
                                            <label for="email" class="form-label">Identifiant/Email</label>
                                            <input type="email" v-model="form.email" class="form-control"  placeholder="Entrer votre identifiant">
                                        </div>

                                        <div class="mb-3">
                                            <div class="float-end">
                                               
                                            </div>
                                            <label class="form-label" for="password-input">Mot de passe</label>
                                            <div class="position-relative auth-pass-inputgroup mb-3">
                                                <input type="password" v-model="form.password" class="form-control pe-5 password-input" placeholder="Entrer votre mot de passe" id="password-input">
                                                <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted shadow-none password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <button class="btn btn-success w-100" type="submit">S'authentifier</button>
                                        </div>

                                        <div class="mt-4 text-center">
                                            <div class="signin-other-title">
                                                <h5 class="fs-13 mb-4 title">- <a href="/forgot-password" class="text-muted">Mot de passe oublié?</a>-</h5>
                                            </div>
                                            <!-- <div>
                                                <button type="button" class="btn btn-primary btn-icon waves-effect waves-light"><i class="ri-facebook-fill fs-16"></i></button>
                                                <button type="button" class="btn btn-danger btn-icon waves-effect waves-light"><i class="ri-google-fill fs-16"></i></button>
                                                <button type="button" class="btn btn-dark btn-icon waves-effect waves-light"><i class="ri-github-fill fs-16"></i></button>
                                                <button type="button" class="btn btn-info btn-icon waves-effect waves-light"><i class="ri-twitter-fill fs-16"></i></button>
                                            </div> -->
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->

                        <div class="mt-4 text-center">
                            <p class="mb-0">Vous n'avez pas de compte ? <a href="#" class="fw-semibold text-primary text-decoration-underline"> Signup </a> </p>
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
    <!-- <MyModal/> -->
</template>

<script setup>
import { reactive, ref, onMounted } from 'vue'
import { useToast } from "vue-toastification";
import axios from 'axios';
import { useRouter } from "vue-router"
import { UserStore } from "../../store/UserStore"
import useMessages from '../../composables/messages'
import  MyModal from "../../components/MyModal.vue"
const { messageactif,  getMessageactif } = useMessages()

onMounted(getMessageactif)

const router = useRouter()
const store = UserStore()
const toast = useToast()
//const mystore = userAuth();

const state = reactive({
    login: null,
});
const form = reactive({
    email: '',
    password: '',
});
let errors= ref('')
// Créer un intercepteur de réponse
axios.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response) {
      const { status, data } = error.response;

      // Si le statut est 401, le compte est bloqué
      if (status === 401) {
        toast.error("Votre compte est bloqué. Veuillez contacter l'administrateur du système.");
      }

      // Si le statut est 403, l'organisation est désactivée
      if (status === 403) {
        toast.error("Votre organisation est désactivée. Veuillez contacter l'administrateur du système.");
      }

      // Afficher un message d'erreur générique pour les autres cas
      if (status !== 401 && status !== 403) {
        toast.error("Une erreur est survenue lors de l'envoi de la requête");
      }
    } else {
      toast.error("Une erreur est survenue lors de l'envoi de la requête");
    }

    return Promise.reject(error);
  }
);

// Utiliser l'intercepteur lors de l'appel à l'API
const handlogin = async () => {
  try {
    const response = await axios.post('/api/login', form);
    if (response.data.success) {
      store.setToken(response.data.data.token);
      toast.success("Vous êtes authentifié avec succès!");
      router.push({ name: 'Dashboard' });
    } else {
      errors.value = response.data.message;
      toast.error(response.data.message);
    }
  } catch (error) {
    console.error(error);
  }
};

</script>

<style  scoped>

</style>