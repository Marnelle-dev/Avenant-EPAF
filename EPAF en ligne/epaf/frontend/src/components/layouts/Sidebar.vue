<template>
    <div>
        <div class="app-menu navbar-menu">
            <div class="navbar-brand-box">
                <router-link :to="{name:'Dashboard'}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="/assets/images/logo-sm.png" alt="" height="100">
                    </span>
                    <span class="logo-lg">
                        <img src="/assets/images/logo-dark.png" alt="" height="100">
                    </span>
                </router-link>
               
                <router-link :to="{name:'Dashboard'}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="/assets/images/logo-sm.png" alt="" height="92">
                    </span>
                    <span class="logo-lg">
                        <img src="/assets/images/logo-light.png" alt="" height="100">
                    </span>
                </router-link>
                <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                    <i class="ri-record-circle-line"></i>
                </button>
            </div>

            <div id="scrollbar">
                <div class="container-fluid">
                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '1'">
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-dashboards"><i class="mdi mdi-bank"></i>Tableau de bord</span></router-link>
                        </li>
                        
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Inscription'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-comment-arrow-right"></i>Inscriptions</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Partenaire'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Partenaires</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'super-admin'">
                            <router-link :to="{name:'Assure'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-home-circle"></i>Importateurs</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-book-multiple"></i>Cotation</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-pages"><i class="mdi mdi-file"></i>Contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-pages"><i class="mdi mdi-file-edit"></i>Avenants</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'AgentGeneral'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Agents generaux</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Courtier'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Courtiers</span></router-link>
                        </li>
                        
                        <li class="nav-item" v-if="role === 'super-admin' || role=='superviseur' ">
                            <router-link :to="{name:'Organisation'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-home-edit-outline"></i>Organisation</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-account-multiple"></i>Utilisateurs</span></router-link>
                        </li>

                        <li class="nav-item">
                            <router-link :to="{name:'Statistique'}" class="nav-link"> <span data-key="t-statistics"><i class="mdi mdi-speedometer"></i>Statistiques</span></router-link>
                        </li>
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
                                    <li class="nav-item">
                                        <router-link :to="{name:'Cotation'}" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignUp" data-key="t-signup"> Mise à jour cotation
                                        </router-link> 
                                    </li>
                                     <li class="nav-item">
                                        <router-link :to="{name:'Nbresession'}" class="nav-link" role="button" aria-expanded="false" aria-controls="sidebarSignUp" data-key="t-signup"> Nombre de sessions
                                        </router-link> 
                                    </li>
                                    <li class="nav-item">
                                        <router-link v-if="role === 'super-admin'" :to="{name:'Message'}" class="dropdown-item"><i class="mdi mdi-comment-alert text-white fs-16 align-middle me-1"></i> <span class="align-middle">Message</span></router-link>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '2'"> 
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Demandes de  Cotation</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes Contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes Avenants</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'AgentGeneral'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Agents generaux</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Courtier'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Courtiers</span></router-link>
                        </li>
                         <li class="nav-item" v-if="role === 'Admin'">
                            <router-link :to="{name:'Organisation'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-home-edit-outline"></i>Organisation</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'Admin'">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Statistique'}" class="nav-link"> <span data-key="t-statistics"><i class="mdi mdi-speedometer"></i>Statistiques</span></router-link>
                        </li>
                       
                    </ul>

                     <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '4'">
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes demandes de Cotation</span></router-link>
                        </li>
                       
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Avenants</span></router-link>
                        </li>
                        
                         <li v-if="role === 'Admin'" class="nav-item">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Statistique'}" class="nav-link"> <span data-key="t-statistics"><i class="mdi mdi-speedometer"></i>Statistiques</span></router-link>
                        </li>
                    </ul>

                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '5'">
                       
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                    
                        <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Demandes de  Cotation</span></router-link>
                        </li>
                       
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes Contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes Avenants</span></router-link>
                        </li>
                         <li v-if="role === 'Admin'" class="nav-item">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Statistique'}" class="nav-link"> <span data-key="t-statistics"><i class="mdi mdi-speedometer"></i>Statistiques</span></router-link>
                        </li>
                    </ul>

                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '8'">
                       
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes cotation</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'CreatePrime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Demandes</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Avenants</span></router-link>
                        </li>
                        <li class="nav-item" v-if="role === 'Admin'">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                       
                    </ul>
                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id == '3'">
                       
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes cotation</span></router-link>
                        </li>
                         <li class="nav-item">
                            <router-link :to="{name:'CreatePrime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Demandes</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes contrats</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Amendement'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Amendements</span></router-link>
                        </li>
                        
                        <li class="nav-item" v-if="role === 'Admin'">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                       
                    </ul>
                </div>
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

onMounted(async () => {
    await store.setUser();   
});

</script>