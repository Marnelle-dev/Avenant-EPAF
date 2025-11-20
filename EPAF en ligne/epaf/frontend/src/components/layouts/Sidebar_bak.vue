<template>
    <div>
        <div class="app-menu navbar-menu">
           
            <div class="navbar-brand-box">
            
                <router-link :to="{name:'Dashboard'}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-dark.png" alt="" height="17">
                    </span>
                </router-link>
               
                <router-link :to="{name:'Dashboard'}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="assets/images/logo-sm.png" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="assets/images/logo-light.png" alt="" height="17">
                    </span>
                </router-link>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">

                  
                    <ul class="navbar-nav" id="navbar-nav">
                        <li class="menu-title"><span data-key="t-menu">Menu général</span></li>
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-dashboards"><i class="mdi mdi-bank"></i>Tableau de bord</span></router-link>
                        </li>
                        <li class="nav-item">
                        </li><!--  -->
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Inscription'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-comment-arrow-right"></i>Inscriptions</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Partenaire'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Partenaires</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Importateur'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-home-circle"></i>Importateurs</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-book-multiple"></i>Cotation</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-pages"><i class="mdi mdi-file"></i>Contrats</span></router-link>
                        </li>
                        
                        <li class="nav-item" v-if="role === 'super-admin' || role=='superviseur' ">
                            <router-link :to="{name:'Organisation'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-home-edit-outline"></i>Organisation</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-account-multiple"></i>Utilisateurs</span></router-link>
                        </li>

                        <li class="nav-item">
                            <router-link :to="{name:'Facturation'}" class="nav-link"> <span data-key="t-statistics"><i class="mdi mdi-speedometer"></i>Facturations</span></router-link>
                        </li>

                        <li class="nav-item">
                            <router-link :to="{name:'Finance'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-code-string"></i>Finances</span></router-link>
                        </li>
                        <!-- <li class="menu-title"><i class="ri-more-fill"></i> <span data-key="t-pages">Pages</span></li> -->

                        <li class="nav-item" v-if="role === 'super-admin'">
                            <a class="nav-link menu-link" href="#sidebarAuth" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAuth">
                                <i class="mdi mdi-cog-outline"></i> <span data-key="t-authentication">Administation</span>
                            </a>
                            <div class="collapse menu-dropdown" id="sidebarAuth">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <router-link :to="{name:'Role'}" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignIn" data-key="t-signin"> Roles
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link :to="{name:'Permission'}" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignUp" data-key="t-signup"> Permissions
                                        </router-link> 
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
                <!-- Sidebar -->
            </div>

            <div class="sidebar-background"></div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref, computed} from 'vue';
import { UserStore } from '../../store/UserStore';

const store = UserStore();

const role = computed(() => store.getRole)


</script>