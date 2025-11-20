<template>
 <link rel="stylesheet" href="src/style.css">
<body data-bs-spy="scroll" data-bs-target="#navbar-example"> 

    <nav id="bg" class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
       <a class="navbar-brand" href="#">
            <div class="logo-image" style="padding-top: 9px;">
                <img class="logo-image" src="/assets/images/logo-light.png">
            </div>
       </a>
       <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
           aria-expanded="false" aria-label="Toggle navigation"></button>
       <div class="collapse navbar-collapse" id="collapsibleNavId">
           <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
               <li class="nav-item active">
                   <a class="nav-link" href="#">A propos <span class="sr-only">(current)</span></a>
               </li>
               <li class="nav-item">
                   <a class="nav-link" href="#">Aide</a>
               </li>
               <li class="nav-item">
                <a class="nav-link" href="#">Contact</a>
            </li>
           </ul>  
       </div>
       <button class="btn m-1 btn-success"
         type="button" data-bs-toggle="modal" 
         data-bs-target=".connect">
         s'identifier
        </button>
        
      <!--  
       <button class="btn btn-danger m-1" type="submit">SE CONNECTER</button> -->
      <!--  <a href="/login" class="btn btn-danger m-1">s'identifier</a> -->
   </nav>

    <div >    
    <h5 id="title" class="display-3"> Plateforme Electronique d'Assurance Facultés</h5>
    <hr class="my-2">
  
   </div>

    <div class="jum">
        <h2 style="margin-top: 17px;" class="title1"> Le tout en quelques etapes</h2>
        <br>
        <div id="second" class="row justify-content-around custom-line">
            <div id="block" class="col-3">
                 <h5> 
                    <img id="un" src="../assets/1-removebg-preview.png" alt="">
                    <span style="margin-left: -10px;">S'inscrire</span> 
                </h5>
                    
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit.
                    Quis minima sed enim voluptatum quisquam, dicta ...
                </p>
                
            <div align="center" style="margin-bottom: 10px;">
                <button align="center" class="btn-success my-2 my-sm-0" type="submit">Lire plus</button>
            </div> 
            </div>

            <div id="block" class="col-3">
                <h5> 
                    <img id="deux" src="../assets/2-removebg-preview.png" alt="">
                    Faire une demande
                </h5>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Itaque inventore laboriosam dolor harum ipsa? </p>
            </div>

            <div id="block" class="col-3">
                <h5> 
                    <img id="trois" src="../assets/3-removebg-preview.png" alt="">
                    <span style="margin-left:-8px;">Telecharger le Certificat</span> 
                </h5>
                <p id="pied">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Cupiditate, obcaecati optio incidunt vero voluptatum </p>
            </div>

        </div>
        <br>
    </div>
    <footer class="bg-dark text-center text-white" style="height: 40px; margin-top: 10px; padding-top: 20px;position: absolute;bottom: 0;left:0;right: 0;"> 
        <p class="bg-dark" style="padding-bottom: 24px;">© 2023 Copyright GUOT</p>  
    </footer> 
</body>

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
                                    <!-- <button class="btn btn-link position-absolute end-0 top-0 text-decoration-none shadow-none text-muted password-addon" type="button" id="password-addon"><i class="ri-eye-fill align-middle"></i></button> -->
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
import { UserStore } from "../store/UserStore"
//import { userAuth } from "../../../store/userAuth";
import server from "../axios"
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
<style scoped>
 #bg{
    height: 50px;
    }
   
    p{
        text-align: center;
    }
    h5{
        color:rgb(4, 18, 105);
    }
    #title{
        text-align: center;
        text-size-adjust: 12px;
        margin-top: 100px;
        color: aliceblue; 
        font-weight:bold; 
        font-family :'Trebuchet MS'; 
        text-shadow: #000000;
         
    }
    .title1{
        text-align: center;
        font-family :'Trebuchet MS';
     
    }
    #block{
        background-color: aliceblue;
        border-radius: 7%;
    
    }
    
   
    #titre2{
        text-align: center;
    }
    .jum{
        background-color: rgba(205,205,205, 0.7);
        margin-left: 40px;
        margin-right: 40px;
        margin-bottom: 50px;
        border-radius: 15px;  
        padding-top: 2px;
        padding-bottom: 10px;
        border:solid;
        border-width: 0.5px;
        border-color: #ffff; 
    }
    
    
    #btn1{
        background-color:#0D692B;
        border-radius: 6px;
        color:#ffff;
        
    }
    
    .logo-image{
       width: 150px;
        height: 80px;
        overflow: hidden;
        margin-top: -6px;
    }
    
    #second{
    opacity: 1;
    }
    #pied{
        background-color: aliceblue;
    }
    .foot{
        background-color: rgb(1, 1, 20);
        position: absolute;
        width: 100%;
    
        bottom: O;
        color: aliceblue;
    }
    #un{
        height: 72px;
        width: 72px;
       
    }
    #deux{
        height: 50px;
        width: 50px;
    }

    #trois{
        height: 50px;
        width: 50px;
    }
    
</style>
