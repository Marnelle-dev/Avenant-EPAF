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
                            <p class="mt-3 fs-15 fw-medium">CONTACTEZ-NOUS</p>
                        </div>
                    </div>
                </div>
                <!-- end row -->

                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12 col-xl-12">
                        <div class="card">
                            <div class="card-body p-4">
                                <div class="container">
                                <div class="row">
                          <!-- Bloc 1 -->
                          <div class="col-md-4 mb-4">
                          <div class="card border-primary">
                              <div class="card-header bg-primary text-white">
                              <strong>DIRECTION GENERALE</strong>
                              </div>
                              <div class="card-body">
                              <p>Rue Kouanga Makosso, Zone Portuaire, BP 1153, Pointe-Noire</p>
                              <p>Tél : +242 06 713 60 60</p>
                              <p>Hotline : +242 06 758 14 14</p>
                              <p>Site Web : www.guot.cg / Email : contact@guot.cg</p>
                              </div>
                          </div>
                          </div>
                            <!-- Bloc 3 -->
                          <div class="col-md-4 mb-4">
                          <div class="card border-info">
                              <div class="card-header bg-info text-white">
                              <strong>ANTENNE DE BRAZZAVILLE</strong>
                              </div>
                              <div class="card-body">
                              <p>Avenue Félix EBOUE Immeuble 5 février, 2ème étage Centre-Ville</p>
                              <p>Tél : +242 06 759 1414</p>
                              <p>Hotline :+242 06 758 14 14</p>
                              <p>Email : contact.bzv@guot.cg</p>
                              </div>
                          </div>
                          </div>
                            <!-- Bloc 4 -->
                          <div class="col-md-4 mb-4">
                          <div class="card border-warning">
                              <div class="card-header bg-warning text-white">
                              <strong>ANTENNE DE OUESSO</strong>
                              </div>
                              <div class="card-body">
                              <p>Avenue Marien NGOUABI, Rond-Point BEAC Immeuble Traoré MAMA 1er étage Centre-Ville</p>
                              <p>Tél : +242 06 756 292</p>
                              <p>Hotline : +242 06 758 14 14</p>
                              <p>Email : contact.ouesso@guot.cg</p>
                              </div>
                          </div>
                          </div>
                          <!-- Bloc 2 -->
                          <div class="col-md-2">
                          
                          </div>
                          <!-- Bloc 5 -->
                          <div class="col-md-4 mb-4">
                          <div class="card border-danger">
                              <div class="card-header bg-danger text-white">
                              <strong>ANTENNE D’IMPFONDO</strong>
                              </div>
                              <div class="card-body">
                              <p>Av. Denis SASSOU NGUESSO 2e étage Immeuble MUCODEC à côté de la station PUMA</p>
                              <p>Tél : +242 06 756 1414 / Hotline : +242 06 758 14 14</p>
                              <p>  </p>
                              <p>Email : guotimpfondo@gmail.com</p>
                              </div>
                          </div>
                          </div>

                          <!-- Bloc 6 -->
                          <div class="col-md-4 mb-4">
                          <div class="card border-secondary">
                              <div class="card-header bg-secondary text-white">
                              <strong>ANTENNE DE DOLISIE</strong>
                              </div>
                              <div class="card-body">
                              <p>Buffet de la Gare, Centre-Ville</p>
                              <p>Tél : 06 755 2929</p>
                              <p>Hotline : +242 06 758 14 14</p>
                              <p>Email : contact.dolisie@guot.cg</p>
                              </div>
                          </div>
                          </div>
                      </div> 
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
.address-block {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.address-item {
  width: 23%; /* Ajustez la largeur en fonction de vos besoins */
  margin-bottom: 20px;
}

/* Style supplémentaire pour améliorer l'apparence */
.address-item p {
  margin: 0;
}

</style>