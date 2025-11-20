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
                            <p class="mt-3 fs-15 fw-medium">A PROPOS</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card mt-4">

                            <div class="card-body p-4">
                                <div class="p-2">
                                    <p style='text-align:justify; font-size:16px;'>
                                        E-PAFGUOT est la plateforme électronique de l'assurance facultés à l'importation dédiée à la République du Congo. Conçue par le Guichet Unique des Opérations Transfrontalières, elle vise à simplifier et accélérer le processus de souscription et d'obtention de l'assurance facultés à l'importation en ligne. <br><br>
                                            L’objectif principal est d'améliorer la transparence, la rapidité, la traçabilité et l'efficacité des démarches liées à l'importation des marchandises. Grâce à E-PAFGUOT, les acteurs du secteur des assurances peuvent distribuer leurs offres de services d'assurance transport facultés à l'importation de manière numérique et personnalisé<br><br>
                                            Cette approche facilite la collaboration entre les assureurs et les opérateurs économiques, tout en offrant une expérience client digitale renforcée au sein d'un écosystème fiable et sécurisé.
                                            E-PAFGUOT met en œuvre l’engagement du GUOT à fournir un soutien adéquat et des opportunités à toutes les parties prenantes du commerce extérieur congolais. Pour les assureurs, elle offre une ouverture plus large de leur distribution et la possibilité d'atteindre de nouveaux clients. <br><br>
                                            Elle leur permet également de s'intégrer pleinement dans la chaîne d'approvisionnement et de répondre aux besoins en assurant une couverture intégrale du risque, protégeant ainsi les marchandises pendant leur transport.<br>
                                            E-PAFGUOT est une plateforme électronique sécurisée, accessible 24h/24 et 7j/7 via Internet, offrant une disponibilité permanente à l'ensemble de la communauté du commerce extérieur congolais. 
                                            Rejoignez-nous sur E-PAFGUOT et bénéficiez d'une approche moderne et pratique de l'assurance facultés à l'importation. 

                                    </p>
                                </div>
                            </div>
                            <!-- end card body -->
                        </div>
                        <!-- end card -->
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end auth page content -->
    </div>
    </div>
    <!-- <MyModal/> -->
</template>

<script setup>

</script>

<style  scoped>

</style>