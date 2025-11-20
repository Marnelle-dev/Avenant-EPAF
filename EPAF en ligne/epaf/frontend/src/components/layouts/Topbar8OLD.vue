<template>
    <div>

        <header id="page-topbar">
    <div class="layout-width">
        <div class="navbar-header">
            <div class="d-flex">
                <!-- LOGO -->
                <div class="navbar-brand-box horizontal-logo">
                    <router-link :to="{name:'Dashboard'}" class="logo logo-dark">
                        <span class="logo-sm">
                            <img src="/assets/images/logo-sm.png" alt="" height="42">
                        </span>
                        <span class="logo-lg">
                            <img src="/assets/images/logo-dark.png" alt="" height="27">
                        </span>
                    </router-link>

                    <router-link :to="{name:'Dashboard'}" class="logo logo-light">
                        <span class="logo-sm">
                            <img src="/assets/images/logo-sm.png" alt="" height="42">
                        </span>
                        <span class="logo-lg">
                            <img src="/assets/images/logo-light.png" alt="" height="27">
                        </span>
                    </router-link>
                </div>

                <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger shadow-none" id="topnav-hamburger-icon">
                    <span class="hamburger-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="dropdown ms-sm-3 header-item topbar-user">
                    <button type="button" class="btn shadow-none" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img class="rounded-circle header-profile-user" :src="store.user?.profile_photo_path || '/assets/images/users/user-dummy-img.jpg'" alt="{{ store.user?.username }}">
                            <span class="text-start ms-xl-2">
                                <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ store.user?.name }}</span>
                                <span class="d-none d-xl-block ms-1 fs-12 text-muted user-name-sub-text">{{ store.user?.username }}</span>
                            </span>
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                        <h6 class="dropdown-header">Welcome {{ store.user?.name }}</h6>
                        <router-link :to="{name:'Profil'}" class="dropdown-item"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></router-link>
                        <!-- <a class="dropdown-item" href="#"><i class="mdi mdi-message-text-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Messages</span></a>
                        <a class="dropdown-item" href="#"><i class="mdi mdi-calendar-check-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Taskboard</span></a>
                        <a class="dropdown-item" href="#"><i class="mdi mdi-lifebuoy text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Help</span></a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#"><i class="mdi mdi-wallet text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Balance : <b>$5971.67</b></span></a>
                        <a class="dropdown-item" href="#"><span class="badge bg-soft-success text-success mt-1 float-end">New</span><i class="mdi mdi-cog-outline text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Settings</span></a> -->
                       <router-link v-if="role === 'super-admin'" :to="{name:'UserList'}" class="dropdown-item"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Utilisateurs</span></router-link>
                        <router-link v-if="role === 'super-admin'" :to="{name:'Cotation'}" class="dropdown-item"><i class="mdi mdi-reload text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Mise à jour cotation</span></router-link>
                        <button class="dropdown-item" @click="logout"><i class="mdi mdi-logout text-muted fs-16 align-middle me-1"></i> <span class="align-middle" data-key="t-logout">Se deconnecter</span></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
        
    </div>
</template>

<script setup>
import { onMounted, computed } from 'vue';
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
import { UserStore } from '../../store/UserStore';

//import 'bootstrap/dist/css/bootstrap.css';
//import { Dropdown } from 'bootstrap';
const toast = useToast();
const router = useRouter();
const store = UserStore();

const role = computed(() => store.getRole)

onMounted(async () => {

    //await authStore.getUser();
    await store.setUser();
    await store.setRole();
  
    
});

    function logout(){
        store.removeToken()
        toast.warning("Vous êtes déconecté en toute sécurité, merci!!")
        router.push({ name: 'Home' }) 
    }
   
</script>

