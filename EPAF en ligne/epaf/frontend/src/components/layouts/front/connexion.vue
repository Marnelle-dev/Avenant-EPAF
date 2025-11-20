<template>
 <router-link :to="{name:'Login'}" class="btn btn-link fw-medium text-decoration-none text-dark">s'identifier</router-link>
 <div class="modal fade" id="login" tabindex="-1" aria-labelledby="login_label" aria-hidden="true">
            <div class="modal-dialog modal-m">
                <div class="modal-content border-0">
                    <div class="modal-header bg-success">
                        <h5 class="modal-title" id="login_label">Authentication</h5>
                        <!-- <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button> -->
                    </div>
                    <div class="modal-body">
                        <div v-if="errors">
                            <div v-for="(v, k) in errors" :key="k" class="text-red rounded font-bold">
                                <p v-for="error in v" :key="error" class="text-sm">
                                    {{ error }}
                                </p>
                            </div>
                        </div>
                          <form @submit.prevent="handlogin">
                            <div class="mb-3">
                                <input type="email" v-model="form.email" class="form-control" id="email" placeholder="Entrer votre Email...">
                            </div>
                            <div class="mb-3">
                                <div class="position-relative auth-pass-inputgroup mb-3">
                                    <input type="password" v-model="form.password" class="form-control pe-5 password-input" placeholder="Entrer le mot de passe" id="password-input">
                                    <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button>
                                </div>
                            </div>
                            <div class="float-end">
                                    <a href="#" class="text-muted">Mot de passe oublié?</a>
                                </div>
                            <div class="mt-4">
                                <button class="btn btn-success w-100" type="submit">S'authentifier</button>
                            </div>
                        </form>                
                    </div>
                </div>
            </div>
</div>
</template>
<script setup>

import { useToast } from "vue-toastification";
import axios from 'axios';
import { reactive, ref, onMounted } from 'vue'
import { useRouter } from "vue-router"
import { UserStore } from "../../../store/UserStore"
//import { userAuth } from "../../../store/userAuth";
import server from "../../../axios"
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
const handlogin = async () => {
    await axios.post('/api/login', form).then(res => {
        if (res.data.success) {
            //localStorage.setItem('token',res.data.data.token)
            store.setToken(res.data.data.token)
            //store.setUser(res.data.data.user)
            toast.success("Vous êtes authentifié avec succès!");

           

            router.push({ name: 'Dashboard' })
            //state.login.hide()
            //console.log(res.data.data.token);
        } else {
            errors.value = res.data.message;
            toast.error("Une erreur est survenue lors de l'envoi de la requête");
        }
    })
}

</script>
<!-- 
<style  scoped>
.navbar-landing {
  padding: 10px 0;
  -webkit-transition: all .5s ease;
  transition: all .5s ease;
  background-color: rgb(19, 130, 73);}
</style> -->