<template>
<div class="row">
    <div class="col-xxl-9 order-xxl-0 order-first">
        <div class="d-flex flex-column h-100">
            <div class="row h-100">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                        <i class="ri-clarity-certificate-line align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                        CERTIFICATS</p>
                                    <h4 class=" mb-0"><span class="counter-value" data-target="2390.68">{{ certificats }}</span></h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge badge-soft-success"><i class="ri-arrow-up-s-fill align-middle me-1"></i>{{ certificats }}
                                        <span>
                                        </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                        <i class="ri-arrow-up-circle-fill align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                        UTILISATEURS</p>
                                    <h4 class=" mb-0"><span class="counter-value" data-target="19523.25">{{ users }}</span></h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge badge-soft-success"><i class="ri-arrow-up-s-fill align-middle me-1"></i>{{ users }}<span>
                                        </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                        <i class="ri-arrow-down-circle-fill align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                        Contrats</p>
                                    <h4 class=" mb-0"><span class="counter-value" data-target="14799.44">{{ nombres }}</span></h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge badge-soft-danger"><i class="ri-arrow-down-s-fill align-middle me-1"></i>{{ nombres }}                                      %<span>
                                        </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row -->

            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0 align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">Statistiques</h4>
                            <div>                                
                                <button v-for="contrat in contrats" :key="contrat.id" type="button" class="btn btn-success btn-sm shadow-none m-1" style="font-size: 14px;">
                                     {{ contrat.mois }} {{ contrat.annee }}: {{ contrat.total_contrats }}
                                </button>
                                <!-- <button type="button" class="btn btn-soft-secondary btn-sm shadow-none">
                                    7D
                                </button>
                                <button type="button" class="btn btn-soft-secondary btn-sm shadow-none">
                                    1M
                                </button>
                                <button type="button" class="btn btn-soft-secondary btn-sm shadow-none">
                                    1Y
                                </button>
                                <button type="button" class="btn btn-soft-primary btn-sm shadow-none">
                                    ALL
                                </button> -->
                            </div>
                             
                        </div><!-- end card header -->
                        <div class="card-body p-0">
                            <div class="bg-soft-light border-top-dashed border border-start-0 border-end-0 border-bottom-dashed py-3 px-4">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <div class="d-flex flex-wrap gap-4 align-items-center">
                                            <!-- <h5 class="fs-19 mb-0">0.014756</h5>
                                            <p class="fw-medium text-muted mb-0">$75.69 <span class="text-success fs-11 ms-1">+1.99%</span>
                                            </p>
                                            <p class="fw-medium text-muted mb-0">High <span class="text-dark fs-11 ms-1">0.014578</span></p>
                                            <p class="fw-medium text-muted mb-0">Low <span class="text-dark fs-11 ms-1">0.0175489</span>
                                            </p> -->
                                        </div>
                                    </div><!-- end col -->
                                    <div class="col-6">
                                        <div class="d-flex">
                                            <div class="d-flex justify-content-end text-end flex-wrap gap-4 ms-auto">
                                               <!--  <div class="pe-3">
                                                    <h6 class="mb-2 text-truncate text-muted">Total
                                                        Balance</h6>
                                                    <h5 class="mb-0">$72.8k</h5>

                                                </div>
                                                <div class="pe-3">
                                                    <h6 class="mb-2 text-muted">Profit</h6>
                                                    <h5 class="text-success mb-0">+$49.7k</h5>
                                                </div>
                                                <div class="pe-3">
                                                    <h6 class="mb-2 text-muted">Loss</h6>
                                                    <h5 class="text-danger mb-0">-$23.1k</h5>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div><!-- end col -->
                                </div><!-- end row -->
                            </div>
                        </div><!-- end cardbody -->
                        <div class="card-body p-0 pb-3">
                            <div id="Market_chart" data-colors='["--vz-success", "--vz-danger"]' class="apex-charts" dir="ltr">
                            </div>
                        </div><!-- end cardbody -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row -->
        </div>
    </div>
    <div class="col-xxl-3">
        <div class="card card-height-100">
            <div class="card-header border-0 align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Etats des contrats</h4>
                <div>
                     
                   <!--  <div class="dropdown">
                        <button class="btn btn-soft-primary btn-sm shadow-none" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="text-uppercase">x<i class="mdi mdi-chevron-down align-middle ms-1"></i></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="#">BTC</a>
                            <a class="dropdown-item" href="#">USD</a>
                            <a class="dropdown-item" href="#">Euro</a>
                        </div> 
                    </div>-->
                </div>
            </div><!-- end cardheader -->
            <div class="card-body">

                <div v-for="stat in stats" :key="stat.id" class="row">
                    <div class="col-xl-9 mb-1">
                         <button type="button" class="btn btn-soft-secondary btn-sm shadow-none btn-block">
                             {{ stat.nomstatut }}
                        </button>
                    </div>
                    <div class="col-xl-3 mb-1">
                        <button type="button" class="btn btn-soft-success btn-sm shadow-none">
                            {{ stat.count }}
                        </button>
                    </div>
                </div>
                <div id="portfolio_donut_charts" data-colors='["--vz-primary", "--vz-info", "--vz-warning", "--vz-success"]' class="apex-charts" dir="ltr"></div>

                
            </div><!-- end card body -->
        </div><!-- end card -->
    </div>
</div>
<div class="row" v-if="role === 'super-admin'">
    <div class="col-xl-5">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Les utilisateurs actuellement en ligne</h4>
                <div class="flex-shrink-0">
                    <span class="badge badge-soft-success">{{ connect }}</span>
                    
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive table-card">
                 <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Nom</th>  
                                <th scope="col">Email</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="ligne in onligne" :key="ligne.id">
                                <td>{{ ligne.name }}</td>
                                <td>{{ ligne.email }}</td>
                                <td> <span class="badge badge-soft-success">En ligne</span>  </td>  
                            </tr>
                        </tbody>
                  </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Parts de marchés par partenaire</h4>
                <div class="flex-shrink-0">
                    Connecté
                    
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive table-card">
                  <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">Partenaire</th>  
                                <th scope="col">Signé</th>
                                <th scope="col">Non signé</th>
                                <th scope="col">Pourcentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="part in parts" :key="part.id">
                                <td>{{ part.partenaire }}</td>
                                <td><span class="badge badge-soft-success">{{ part.contrats_signes }}</span></td>
                                <td><span class="badge badge-soft-warning">{{ part.contrats_non_signes }}</span> </td>
                                <td><span class="badge badge-soft-danger">{{ part.pourcentage }} %</span> </td>  
                            </tr>
                        </tbody>
                  </table>  
                <div>
                    
                </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div v-if="role !== 'super-admin'">
<div class="row">
   <div class="col-xl-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">les demandes de cotations</h4>
                <div class="flex-shrink-0">
                     <input type="text" class="form-control" v-model="searchQuery" @input="handInput" placeholder="Rechercher..." />
                    
                </div>
            </div>
            <Theloader v-if="loading"></Theloader>
            <div v-else class="card-body">
                <div class="table-responsive table-card">
                    <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                        <thead class="text-muted table-light">
                            <tr>
                                <th scope="col">TAUX</th>  
                                <th scope="col">PRIME TOTALE</th>
                                <th scope="col">VALEUR MARCHANDISE</th>
                                    <th scope="col">ASSUREUR</th>
                                <th scope="col">IMPORTATEUR/TRANSITAIRE</th> 
                                <th scope="col">ASSURE</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody v-if="role === 'agent-general' || role ==='courtier'">
                            <tr v-for="prime in primes" :key="prime.id">
                                <td>{{ prime.Taux }}</td>
                                <td>{{ prime.PrimeTotale }} XAF</td>
                                <td>{{ prime.ValeurAssurance }} XAF</td>
                                <td>{{ prime.NomPartenaire }}</td>
                                <td>{{ prime.Nom }}</td>
                                <td>{{ prime.NomAssure}} </td>
                                <!-- <td>{{ formatDate(prime.DateDebut) }}</td> -->
                                <td v-if="role === 'agent-general' || role ==='courtier'">
                                    <router-link :to="{ name: 'Inter.cotation', params: { id: prime.id }}" class="btn btn-warning">
                                        Afficher=>
                                    </router-link> 
                                </td>
                                <td v-else> 
                                    <!-- <span class="badge badge-soft-success">Afficher</span> -->
                                </td>     
                            </tr><!-- end tr -->
                        </tbody><!-- end tbody -->
                        <tbody v-else-if="role === 'superviseur'">
                            <tr v-for="prime in primes" :key="prime.id">
                                <td>{{ prime.Taux }} %</td>
                                <td>{{ prime.PrimeTotale }} XAF</td>
                                <td>{{ prime.ValeurAssurance }} XAF</td>
                                <td>{{ prime.NomPartenaire }}</td>
                                <td>{{ prime.Nom }} </td>
                                <td>{{ prime.NomAssure}} </td>
                                <!-- <td>{{ formatDate(prime.DateDebut) }}</td> -->
                                <td v-if="role === 'agent-general' || role ==='courtier'">
                                    <router-link :to="{ name: 'Inter.cotation', params: { id: prime.id }}" class="btn btn-warning">
                                        Afficher=>
                                    </router-link>
                                </td>
                                <td v-else>
                                  <router-link :to="{ name: 'primes.edit', params: { id: prime.id }}" class="btn btn-success">
                                        Afficher
                                    </router-link>
                                    <!-- <span class="badge badge-soft-success">Afficher</span> -->
                                </td>     
                            </tr><!-- end tr -->
                        </tbody><!-- end tbody -->
                        <tbody v-else>
                            <tr v-for="prime in primes" :key="prime.id">
                                <td>{{ prime.Taux }}</td>
                                <td>{{ prime.PrimeTotale }} XAF</td>
                                <td>{{ prime.ValeurAssurance }} XAF</td>
                                <td>{{ prime.NomPartenaire }}</td>
                                <td>{{ prime.Nom}} </td>
                                    <td>{{ prime.NomAssure}} </td>
                                <!-- <td>{{ formatDate(prime.DateDebut) }}</td> -->
                                <td v-if="role === 'agent-general' || role ==='courtier'">
                                    <router-link :to="{ name: 'Inter.cotation', params: { id: prime.id }}" class="btn btn-warning">
                                        Afficher=>
                                    </router-link> 
                                </td>
                                <td v-else>
                                  <router-link :to="{ name: 'primes.edit', params: { id: prime.id }}" class="btn btn-success">
                                        Afficher
                                    </router-link>
                                    
                                </td>     
                            </tr><!-- end tr -->
                        </tbody><!-- end tbody -->
                    </table>
                     <div>
                    <button class="btn btn-info m-2"  @click="goToPage(currentPage - 1)" :disabled="currentPage === 1">Précédent</button>
                    <span class="btn btn-primary btn-icon">{{ currentPage }}</span>
                    <button class="btn btn-info m-2" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages">Suivant</button>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- .col-->
</div> 
</div>
</template>
<script setup>
import useStats from '../../composables/stats'
import { reactive, onMounted, ref, toRefs, defineComponent, computed, watch } from 'vue';
import { parseISO, differenceInDays } from 'date-fns';
import { UserStore } from '../../store/UserStore';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import usePrimes from '../../composables/primes'
import useContrats from '../../composables/contrats'
import Footer from "../../components/layouts/Footer.vue"
import MyChart from './MyChart.vue';
const store = UserStore();
const role = computed(() => store.getRole)

let debounceTimer = null;

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

const { primes, assures, search, currentPage,searchQuery, totalPages, goToPage, loading, getAssureList, getPrimes } = usePrimes()

onMounted(getPrimes)
const { onligne, parts, connect, users, nombres, contrats, certificats, stats, getStats, userActivity, fetchUserActivity } = useStats()
//onMounted(getStats)


// Call getStats initially when the component is mounted
onMounted(async () => {
  // Attendre que l'utilisateur soit authentifié
  if (store.token && store.token !== '0') {
    try {
      await getStats();
      await fetchUserActivity();
    } catch (error) {
      console.error('Erreur lors du chargement des statistiques:', error);
    }
  }
  
  // Refresh the data every 10 seconds (adjust the interval as needed)
  setInterval(async () => {
    if (store.token && store.token !== '0') {
      try {
        await getStats();
        await fetchUserActivity();
      } catch (error) {
        console.error('Erreur lors du rafraîchissement des statistiques:', error);
      }
    }
  }, 10000); // 10 seconds
});

 const handleSearch = (search) => {
      // Ne fait rien ici, le watcher se charge de l'appel à l'API
};

// Gérer l'événement d'entrée de texte avec un délai de debounce
 const handInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getPrimes();
   }, 600); // Délai de 300 millisecondes (ajustez selon vos besoins)
 };

 // Récupérer les enregistrements avec la nouvelle recherche
 watch(searchQuery, () => {
  handInput();
 });

</script>
