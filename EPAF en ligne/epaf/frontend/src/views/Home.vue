<template>
<div >
   <NavbarVue/>
</div>
<!-- <link rel="stylesheet" href="../assets/css/main.css"> -->
<!--2eme css le deuxieme Css se trouvait ici ****************************-->
    <div id="wrapper" class="home">
        <div class="container">
            <div class="main">
                <h1 style="color: aliceblue;" class="title">Bienvenue sur la plateforme électronique <br
                        class="d-none d-md-block"> E-PAFGUOT</h1>

            </div>
            <div class="card box">
                <div class="card-body ">
                    <div class="row">
                        <div class="col text-center">
                            <h5 class="title">Faisons-le étape par étape :</h5>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="card step h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center title">
                                        <div class="icon">
                                          1
                                        </div>
                                        <h6>Inscription</h6>
                                    </div>

                                    <p class="description" style="margin-bottom: 5%;">
                                        Inscrivez-vous dès maintenant pour choisir votre profil et accéder rapidement à notre plateforme. En vous inscrivant, vous pourrez personnaliser votre expérience et profiter pleinement de tous les avantages que notre plateforme a à offrir.
                                    </p>
                                    <div style="margin-bottom: 2%; ">
                                        <router-link :to="{ name: 'Register' }"
                                            class="btn btn-warning btn-logout" style="color: #ffffff;">S'inscrire</router-link>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <div class="card step h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center title">
                                        <div class="icon">
                                          2
                                        </div>
                                        <h6>Faire une demande</h6>
                                    </div>
                                    <p class="description" style="text-align:justify;">
                                       Soumettez votre demande de cotation pour obtenir une estimation en ligne avant souscription du contrat. Cela vous permettra de comparer les offres des différents assureurs afin de trouver l’offre la plus avantageuse du marché et la plus adaptée à vos besoins. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card step h-100">
                                <div class="card-body ">
                                    <div class="d-flex align-items-center title">
                                        <div class="icon">
                                           3
                                        </div>
                                        <h6>Imprimer son contrat</h6>
                                    </div>
                                    <p class="description" style="text-align:justify;">
                                        Imprimez votre assurance facultés à l’importation pour une tranquillité d’esprit lors de vos transactions commerciales. Cette assurance vous protège contre les risques liés à l’importation de marchandises et vous permet de mener votre activité en toute sérénité.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-3">
                        <div class="col-lg-12">
                            <div class="card step bg-grey rounded p-3">
                                <div class="col-lg-6 col-md-6 col-12 ">
                                    <div class="d-flex align-items-center title mb-0 ">

                                        <p class="description" style="text-align:justify;">
                                            Notre service Hotline est disposé à répondre à toutes vos questions. 
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- <Communique :visible="modalVisible" @close="modalVisible = false" />
   <FrontFooterVue/>   -->
</template>
<script setup>
import { ref, onMounted } from 'vue';
import NavbarVue from '../components/layouts/front/Navbar.vue';
import FrontFooterVue from '../components/layouts/front/FrontFooter.vue';
//import Communique from '../components/layouts/front/Communique.vue';

// const modalVisible = ref(true);

// onMounted(() => {
//   // Affichez la modale ici
//     // Vous pouvez également déclencher son affichage en fonction de certaines conditions, si nécessaire
//   modalVisible.value = true;
// });
</script > 
<style scoped>

@import url("../assets/css/main.css");

    #topnav .logo .l-dark,
    #topnav .logo .logo-dark-mode {
        display: block;
        
    }

    #topnav .logo {
        padding-left: 0;
        padding-top: 20px;
    }

    #topnav .navigation-menu>li>a {
        padding-left: 10px;
        padding-right: 10px;
    }

    @media (min-width: 768px) {
        #topnav .navigation-menu>li .submenu {
            border-radius: 0 !important;
        }

        #topnav .navigation-menu>li .submenu.megamenu {
            width: 200px !important;
            position: absolute;
            left: auto;
            right: 0;
            right: -79%;
        }

        #topnav .navigation-menu>li .submenu.megamenu>li {
            width: 100%;
        }
    }

    @media (max-width: 991px) {
        #topnav .navigation-menu>li>a {
            background: #0D692B;
            color: #f1f8f3;
            padding: 10px 20px;
        }
    }

    @media (max-width: 768px) {
        #topnav .navigation-menu .has-submenu .menu-arrow {
            background: #0D692B;
            border: solid #0D692B;
            border-radius: 0.5px;
            border-width: 0 2px 2px 0;
            display: inline-block;
            padding: 3px;
            -webkit-transform: rotate(45deg);
            transform: rotate(45deg);
            position: absolute;
            -webkit-transition: all .5s;
            transition: all .5s;
            right: -1px;
            top: 30px;
        }

        #topnav .navigation-menu .has-submenu .menu-arrow {
            right: 8px;
            top: 16px;
            border: solid #212529;
            
        }
    }

    #topnav .navigation-menu>li .submenu {
        min-width: 200px;
    }

    #topnav .navigation-menu>li.has-submenu:hover>.submenu>li.has-submenu:hover>.submenu {
        padding: 5px 0;
        top: -3px;
        background: #0D692B;
        border: solid 1px #cdcdcd;
    }

    #topnav .has-submenu .submenu .has-submenu:hover>.submenu-arrow {
        border-color: #0D692B;
    }

    #topnav .navigation-menu>li.has-submenu:hover>.submenu {
        background: #0D692B;
        border: solid 1px #cdcdcd;
    }

    .btn-logout:hover img {
        content: url("src/index/assets/images/humbleicons_logout_light.png");
    }

    @media (min-width: 1400px) {
        .container-menu {
            background: #0D692B;
            max-width: 1320px;
        }
    }


#wrapper.home {
    
    background-image: url("../../src/assets/images/compartment.jpg");
    background-size: cover;

    background-repeat: no-repeat;
}
#wrapper.home .main {
    text-align: center;
    margin: 2rem 0;
    color: white;
}

#wrapper.home h1.title {
    font-family: 'Cabin', sans-serif;
    font-size: 4rem;
    line-height: 120%;
}

#wrapper.home .card.box {
    margin-top: 4rem;
    padding: 1.5rem;
    border-radius: 0.5rem;
    background: rgba(255, 255, 255, 0.65);
    border: 1px solid white;
    box-shadow: 0 0.25rem 0.25rem rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(0.1rem);
    -webkit-backdrop-filter: blur(0.1rem);
}

#wrapper.home .card.box .card-body h5.title {
    font-family: 'Cabin', sans-serif;
    font-size: 2rem;
    color: #0D692B;
    margin-bottom: 2rem;
}

#wrapper.home .card.step {
    border-radius: 1rem;
}

#wrapper.home .card.step .title {
    margin-bottom: 1rem;
}

#wrapper.home .card.step .title .icon {
    font-family: 'Cabin', sans-serif;
    font-size: 1.5rem;
    color: white;
    align-items: center;
    justify-content: center;
    display: flex;
    background-color: #0D692B;
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 2.5rem;
    padding: 0.25rem;
}

#wrapper.home .card.step .title h6 {
    font-family: 'Cabin', sans-serif;
    font-size: 1.2rem;
    margin-bottom: 0;
    margin-left: 0.5rem;
}

#wrapper.home .card.step p.description {
    font-family: 'Cabin', sans-serif;
    font-weight: 600;
    margin-bottom: 0;
    color: black;
}


/* MOBILE */
@media (max-width: 767.98px) {
    #wrapper.home h1.title {
        font-size: 2rem;
        line-height: 100%;
    }

    #wrapper.home .card.box {
        padding: 0;
    }
}
</style>