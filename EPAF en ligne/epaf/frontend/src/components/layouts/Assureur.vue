<template>
            <div id="scrollbar">
                <div class="container-fluid">

                    <div id="two-column-menu">
                        
                    </div>
                    <ul class="navbar-nav" id="navbar-nav" v-if="store.user?.team_id === '1'">
                        <li class="menu-title"><span data-key="t-menu">Menu Assureur {{ store.user?.name }}</span></li>
                         <li class="nav-item">
                            <router-link :to="{name:'Dashboard'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Tableau de bord</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'Prime'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Demandes de  Cotation</span></router-link>
                        </li>
                       <!--  <li class="nav-item">
                            <router-link :to="{name:'#'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Mes Offres</span></router-link>
                        </li> -->
                        <li class="nav-item">
                            <router-link :to="{name:'Contrat'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i> Mes Contrats d'assurance</span></router-link>
                        </li>
<!--                         <li class="nav-item">
                            <router-link :to="{name:'#'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Activité de mes agents generaux</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'#'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Activité des Courtiers</span></router-link> -->
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'UserIndex'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Utilisateurs</span></router-link>
                        </li>
                        <!-- <li class="nav-item">
                            <router-link :to="{name:'Finance'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Finances</span></router-link>
                        </li>
                        <li class="nav-item">
                            <router-link :to="{name:'#'}" class="nav-link"> <span data-key="t-file-manager"><i class="mdi mdi-speedometer"></i>Parametres</span></router-link>
                        </li> -->

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>


</template>

<script setup>
import { onMounted, ref, computed} from 'vue';
import { UserStore } from '../../store/UserStore';

const store = UserStore();

const role = computed(() => store.getRole)


</script>