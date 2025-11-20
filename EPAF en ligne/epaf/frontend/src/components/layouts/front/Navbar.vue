<template>
   <nav class="navbar navbar-expand-lg navbar-landing fixed-top" id="navbar">
            <div class="container">
                <router-link class="navbar-brand" :to="{name:'Home'}">
                    <img src="/assets/images/logo-light.png" class="card-logo card-logo-dark" alt="logo dark" height="62">
                    <img src="/assets/images/logo-light.png" class="card-logo card-logo-light" alt="logo light" height="62">
                </router-link>
                <button class="navbar-toggler py-0 fs-20 text-body" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="mdi mdi-menu"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mx-auto mt-2 mt-lg-0" id="navbar-example">
                        <li class="nav-item">
                            <router-link class="nav-link fs-14" :to="{name:'Home'}">Accueil</router-link>
                        </li>
                        <li class="nav-item">
                            <router-link class="nav-link fs-14" :to="{name:'Apropos'}">A propos</router-link>
                        </li>

                       
                        <!-- <li class="nav-item">
                            <a class="nav-link fs-14" href="#features">Features</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-14" href="#plans">Plans</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fs-14" href="#reviews">Reviews</a>
                        </li> -->
                       
                        <li class="nav-item">
                            <router-link class="nav-link fs-14" :to="{name:'Contact'}">Contactez-nous</router-link>
                        </li>
                         <li class="nav-item">
                             <router-link :to="{name:'AuthentificationCert'}" class="nav-link fs-14">Authentification du Certificat</router-link>
                        </li>
                        
                    </ul>
                   <div class="mr-4">
                   
                             <!-- <router-link :to="{name:'AuthentificationCert'}" class="btn btn-link fw-medium text-decoration-none text-dark">Authentification du Certificat</router-link> -->
                       
                        <!-- <button @click="openModal" class="btn btn-link fw-medium text-decoration-none text-dark">s'identifier</button> -->
                         <router-link :to="{name:'Login'}" class="btn btn-warning">S'identifier</router-link>
                         <!-- <router-link :to="{name:'Register'}" class="btn btn-">S'inscrire</router-link> -->
                         
                    </div>
                </div>

            </div>
        </nav>
        <!-- end navbar -->

        <div class="modal fade connect" tabindex="-1" aria-labelledby="connect" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-success">
                    <h5 class="modal-title" id="connect">Authentication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0"> 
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

<style  scoped>
.navbar-landing {
  padding: 1px 0;
  -webkit-transition: all .5s ease;
  transition: all .5s ease;
  background-color:#0D692B;}

  .mymenu {
  display: flex;
  justify-content: flex-end;
}
    .link {
        color:#fff;
    }

</style>