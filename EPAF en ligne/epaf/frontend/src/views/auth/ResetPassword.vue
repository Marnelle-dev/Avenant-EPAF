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

                           <div class="card-body p-4">
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Créer un nouveau mot de passe</h5>
                                    <p class="text-muted">Votre nouveau mot de passe doit être différent du mot de passe utilisé précédemment.</p>
                                </div>

                                <div class="p-2">
                                    <form @submit.prevent="resetPassword">
                                        <div class="mb-3">
                                        <label class="form-label" for="password-input">Mot de passe</label>
                                        <div class="position-relative auth-pass-inputgroup">
                                            <input
                                            type="password"
                                            v-model="password"
                                            class="form-control pe-5 password-input"
                                            onpaste="return false"
                                            
                                            placeholder="Enter password"
                                            id="password-input"
                                            aria-describedby="passwordInput"
                                            required
                                            />
                                            <button
                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon"
                                            type="button"
                                            
                                            >
                                            <!-- <i :class="passwordVisible ? 'ri-eye-fill' : 'ri-eye-off-fill'"></i> -->
                                            </button>
                                        </div>
                                       
                                        </div>

                                        <div class="mb-3">
                                        <label class="form-label" for="confirm-password-input">Confirmez le mot de passe</label>
                                        <div class="position-relative auth-pass-inputgroup mb-3">
                                            <input
                                            type="password"
                                            v-model="passwordConfirmation"
                                            class="form-control pe-5 password-input"
                                            onpaste="return false"
                                           
                                            placeholder="Confirm password"
                                            id="confirm-password-input"
                                            required
                                            />
                                            <button
                                            class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon"
                                            type="button"
                                           
                                            >
                                            <!-- <i :class="confirmPasswordVisible ? 'ri-eye-fill' : 'ri-eye-off-fill'"></i> -->
                                            </button>
                                        </div>
                                        </div>
                                        <div class="mt-4">
                                        <button class="btn btn-success w-100" type="submit">
                                            Réinitialiser le mot de passe
                                        </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- end card -->

                        <div class="mt-4 text-center">
                            <p class="mb-0">Vous n'avez pas de compte ? <div class="fw-semibold text-primary text-decoration-underline"> Signup </div> </p>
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
import { ref, computed, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';
import axios from 'axios';

const route = useRoute();
const router = useRouter();
const toast = useToast();

const token = route.params.token;

const password = ref('');
const passwordConfirmation = ref('');


const resetPassword = async () => {
  try {
    if (password.value.length < 8) {
      toast.error("Le mot de passe doit contenir au moins 8 caractères.");
      return;
    }
    if (password.value !== passwordConfirmation.value) {
      toast.error("Les mots de passe ne correspondent pas.");
      return;
    }

    const response = await axios.post('/api/reset-password', {
      token: token,
      password: password.value,
      password_confirmation: passwordConfirmation.value,

    });

    toast.success("Mot de passe réinitialisé avec succès !");
    router.push({ name: 'Login' });
  } catch (error) {
    if (error.response && error.response.status === 422) {
      toast.error("Le lien de réinitialisation du mot de passe est invalide ou a expiré. Veuillez réessayer.");
    } else {
      toast.error("Une erreur est survenue lors de la réinitialisation du mot de passe. Veuillez réessayer plus tard.");
    }
  }
};
</script>


<style>
.invalid {
  color: red;
}
</style>