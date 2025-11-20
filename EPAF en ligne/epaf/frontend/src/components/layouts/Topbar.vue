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

                <!-- App Search-->
               <!--  <form class="app-search d-none d-md-block">
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="Search..." autocomplete="off" id="search-options" value="">
                        <span class="mdi mdi-magnify search-widget-icon"></span>
                        <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none" id="search-close-options"></span>
                    </div>  
                </form> -->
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

                        <h6 class="dropdown-header">Welcome {{ store.user?.name }}</h6>
                        <router-link :to="{name:'Profil'}" class="dropdown-item"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Profile</span></router-link>
                        <router-link v-if="role === 'super-admin'" :to="{name:'UserList'}" class="dropdown-item"><i class="mdi mdi-account-circle text-muted fs-16 align-middle me-1"></i> <span class="align-middle">Utilisateurs</span></router-link>                       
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
import { onMounted, computed, onUnmounted } from 'vue';
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
import { UserStore } from '../../store/UserStore';

const toast = useToast();
const router = useRouter();
const store = UserStore();

const idleTime = 200000; // 5 minutes en millisecondes
let timeoutId = null;

const role = computed(() => store.getRole)

onMounted(async () => {
  // Réinitialisez le minuteur lorsque l'utilisateur effectue une action
  function resetTimer() {
    if (timeoutId) {
      clearTimeout(timeoutId);
    }
    timeoutId = setTimeout(logout, idleTime);
  }

  window.addEventListener('mousemove', resetTimer);
  window.addEventListener('keydown', resetTimer);
  
  await store.setUser();
  await store.setRole();
  
  // Démarrez le minuteur au chargement du composant
  resetTimer();
});

onUnmounted(() => {
  // Nettoyez le minuteur lorsque le composant est démonté
  if (timeoutId) {
    clearTimeout(timeoutId);
  }
});

function logout() {
        store.removeToken()
        toast.warning("Vous êtes déconecté en toute sécurité, merci!!")
        router.push({ name: 'Home' }) 
    }
   
</script>

