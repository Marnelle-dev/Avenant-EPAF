<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col">
                        <div class="h-100">
                            <div class="row">     
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">RECAPITULATIF DES INFORMATIONS DE LA MARCHANDISE </h4>
                                            <div class="flex-shrink-0">
                                                <button v-if="role === 'superviseur'" class="btn w-100 mb-1 btn-danger"
                                                    type="button" data-bs-toggle="modal" 
                                                    data-bs-target=".createcotation">
                                                    Cotation
                                                </button>
                                                <button v-if="role === 'courtier' || role === 'agent-general'" class="btn w-100 mb-1 btn-danger"
                                                    type="button" data-bs-toggle="modal" 
                                                    data-bs-target=".createcotation">
                                                    Cotation
                                                </button>
                                                <!--  <button v-if="role === 'agent-general'" class="btn w-100 mb-1 btn-danger"
                                                    type="button" 
                                                    @click="openDemande">
                                                    Demande de cotation
                                                </button>
                                                    <form v-on:submit.prevent="QuoteToAssure">
                                                        <input type="hidden" name="contratId" v-bind:value="primecontrat.contrat_id" ref="contratId">
                                                        <input type="hidden" name="assureId" v-bind:value="primecontrat.assure_id" ref="assureId">
                                                        <input type="hidden" name="auserId" v-bind:value="primecontrat.user_id" ref="auserId">
                                                        <button class="btn w-100 btn-success" type="submit">Renvoyer la cotation au client</button>
                                                    </form>    -->
                                            </div>
                                        </div>
                                <div class="card-body">                                  
                                <div class="p-2 mt-1"> 
                                <div class="row">
                                     <div class="col-xl-12 p-3">
                                       <div style="font-size:20px;" v-for="part in prime" :key="part.id">
                                        <span class="badge badge-gradient-info p-2 m-2">Partenaire: {{ part.NomPartenaire }}</span>
                                        <span class="badge badge-gradient-primary p-2 m-2">Taux: {{ part.Taux }}  %</span>
                                        <span class="badge badge-gradient-warning p-2 m-2">Prime nette: {{ part.PrimeNette }}  XAF</span>
                                        <span class="badge badge-gradient-secondary p-2 m-2">Taxe: {{ part.Taxe}} XAF</span>
                                        <span class="badge badge-gradient-danger p-2 m-2">Accessoires: {{ part.Accessoires }} XAF</span>
                                        <span class="badge badge-gradient-success p-2 m-2">Total: {{ part.PrimeTotale }} XAF</span>
                                        </div>
                                    </div>                                                
                                                                              
                                        </div>                    
                                <div class="row">  
                                    <div class="col-xl-4">
                                    <div><h3>Marchandise</h3></div>
                                        <p class="recap">Designation: {{primecontrat.Designation}}</p>
                                        <p class="recap">Nature: {{primecontrat.Nature}}</p>
                                        <p class="recap">Spécificités: {{primecontrat.Specifictes}}</p>
                                        <p class="recap">Conditionnement: {{primecontrat.Conditionnement}}</p>
                                        <p class="recap">Description conditionnement: {{primecontrat.DescriptionConditionnement}}</p>
                                        <p class="recap">Valeur assurance: {{primecontrat.Valeur}} XAF</p>
                                        <p class="recap">poids: {{primecontrat.poids}} Kg</p>
                                        <p class="recap">Numero de BL: {{primecontrat.NumeroBL}}</p>
                                        <p class="recap">Marque: {{primecontrat.Marque}}</p>
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Voyages à couvrir</h3></div>
                                        <p class="recap">Mode de transport: {{ mode.CodeModule }}</p>
                                        <!-- <p class="recap">Mode de transport: {{ getModeLabel }}</p> -->
                                        <p class="recap">Lieu du séjour: {{mode.LieuSejour}}</p>
                                        <p class="recap">Duree du séjour: {{mode.DureeSejour}}</p>
                                        <p class="recap">Nom du transporteur: {{mode.NomTransporteur}}</p>
                                        <p class="recap">Nom du navire: {{mode.NomNavire}}</p>
                                        <p class="recap">Type du navire: {{mode.TypeNavire}}</p>
                                        <p class="recap">Pays de chargement : {{mode.Nom}}</p>
                                        <p class="recap">Lieu de chargement: {{mode.LieuChargement}}</p>
                                        <p class="recap">Lieu de déchargement: {{mode.LieuDechargement}}</p>  
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Garanties et autres</h3></div>
                                        <p class="recap">Designation: {{primecontrat.NomGarantie}}</p>
                                        <p class="recap">Nature: {{primecontrat.Nature}}</p>
                                        <div><h3>Facture de marchandise</h3></div>
                                        <p class="recap">Télécharger: <a :href="getDownloadUrl(primecontrat.DocumentPath)" target="blank" download>{{ primecontrat.NomDocument }}</a></p>
                                        <div><h3>Assuré</h3></div>
                                        <p class="recap">Nom: {{primecontrat.NomAssure}}</p>
                                        <p class="recap">Niu: {{primecontrat.NIU}}</p>
                                        <p class="recap">Ville: {{primecontrat.Ville}}</p>
                                        <div><h3>Cotation</h3></div>
                                        <p class="recap">Taux: {{primecontrat.Taux}} %</p>
                                        <p class="recap">Prime Nette: {{ primecontrat.PrimeNette }} XAF</p>
                                        <p class="recap">Accessoires: {{ primecontrat.Accessoires }} XAF</p>
                                        <p class="recap">Taxe: {{ primecontrat.Taxe }} XAF</p>
                                        <p class="recap">Prime totale: {{ primecontrat.PrimeTotale }} XAF</p>
                                    </div> 
                                </div>
                                 </div>
                                    </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                            </div> <!-- end row-->
                        </div> <!-- end .h-100-->
                    </div>
                </div>
            </div>
        </div>
         <div class="modal fade macotation" tabindex="-1" aria-labelledby="macotation" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="macotation">Offre de cotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     <button v-if="role == 'superviseur'"
                            type="button" class="btn btn-danger" data-bs-toggle="modal" 
                                data-bs-target=".cotation">
                            Cotation
                    </button> 
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                          <form v-on:submit.prevent="savePrime">
                            <div class="col-xl-12 mb-3">
                             <p class="recap">Valeur Assurance: {{ primecontrat.Valeur }} XAF</p>
                            <input type="hidden"  id="Taux"
                                v-model="primecontrat.Valeur">
                            </div>                          
                            <div class="col-xl-12 mb-3">
                            <!-- <label for="LieuSejour" class="form-label">Taux: <span class="text-danger">*</span></label> -->
                            <input type="text" class="form-control" id="Taux"
                                placeholder="Taux..."
                                v-model="primecontrat.Taux">
                            </div>
                            <div class="col-xl-12 mb-3">
                            <input type="number" class="form-control" id="Accessoires"
                                placeholder="Accessoires"
                                v-model="primecontrat.Accessoires">
                            </div>
                          <hr>
                            <div class="col-xl-12 mb-3">
                                <p class="recap">Prime nette: {{  primecontrat.PrimeNette  }} XAF</p>
                                <p class="recap">Tax: {{ primecontrat.Taxe }} XAF</p>
                             <p class="recap">Total à payé: {{ primecontrat.PrimeTotale }} XAF</p>
                             </div>
                             <button class="btn w-100 btn-warning" type="submit">Soumettre la cotation</button>
                          </form>                         
                        </div>
                    </div>                 
                </div>
            </div>
        </div>
        </div>
        <div class="modal fade createcotation" tabindex="-1" aria-labelledby="createcotation" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createcotation">Offre de cotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                          <form v-on:submit.prevent="priceQuote(primecontrat, partenaire_id)">
                            <div class="col-xl-12 mb-3">
                            <p class="recap">Valeur Assurance: {{ primecontrat.Valeur }} XAF</p>
                             <input type="hidden" id="montant" v-bind:value="primecontrat.Valeur" ref="montant">
                            <input type="hidden" id="contratId" v-bind:value="primecontrat.contrat_id" ref="contratId">
                            </div>
                                <h4>COMPAGNIES D'ASSURANCES</h4>
                          <hr>
                            <div class="col-xl-12 mb-3">
                             <div v-for="part in partenaires" :key="part.id" class="form-check form-check-success mb-3 col-xl-12">
                                <input class="form-check-input" type="radio" v-bind:id="part.id"
                                    v-bind:value="part.id" v-model="partenaireId" checked>
                                <label class="form-check-label" v-bind:for="part.id">
                                    {{ part.NomPartenaire }}
                                </label>
                                </div>                   
                             </div>
                              <div class="col-xl-12 mb-3">
                              <input type="text" class="form-control" id="taux"
                                v-model="taux" placeholder="taux..." >
                            </div>
                            <div class="col-xl-12 mb-3">
                           
                            <input type="number" class="form-control" id="Accessoires"
                                placeholder="Accessoires" v-model="Accessoires">
                            </div>
                          <hr>
                       <div class="col-xl-12 mb-3">
                            <p class="recap">Prime nette: {{ taux * primecontrat.Valeur }} XAF</p>
                            <p class="recap">Taxe: {{ (Accessoires + (taux * primecontrat.Valeur ))*0.15 }} XAF</p>
                            <p class="recap">Accessoires: {{ Accessoires }}</p>
                            <p class="recap"><h3>Prime Total: {{ ((taux * primecontrat.Valeur) + Accessoires + (Accessoires + (taux * primecontrat.Valeur))* 0.15 ) }} XAF</h3></p>
                        </div>
                             <button class="btn w-100 btn-success" type="submit">SOUMETTRE LA COTATION</button>
                          </form>  
                        </div>
                    </div>                 
                </div>
            </div>
        </div>
        </div>
    <Footer/>
    </div>
</div>
</template>
<script setup>
import { UserStore } from '../../store/UserStore';
import { reactive, onMounted, ref, computed } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import usePrimes from '../../composables/primes'
import usePartenaires  from '../../composables/partenaires'
import Footer from "../../components/layouts/Footer.vue"

const store = UserStore();
const role = computed(() => store.getRole)

const mataxe = ref('part.Taxe');
const props = defineProps({
    id: {
        required: true,
        type: String
    }
})


const { mode, contratId, montant, taux, Accessoires, auserId, assureId, QuoteToAssure, partenaireId, priceQuote, prime, partenaires, primecontrat, PartConfirme, getPrime, updatePrime, getPartenaires  } = usePrimes();


onMounted(getPartenaires)

onMounted(() =>getPrime(props.id))

const savePrime = async () => {
    await updatePrime(props.id);
}

const getDownloadUrl = (fileName) => {
  //return `https://epaf.guot.cg/api/public/storage/${fileName}`;
  return `http://asfac.test/backend/public/storage/${fileName}`;
};

const getModeLabel = computed(() => {
      if (mode.value.CodeModule === 'MA') {
        return 'MARITIME';
      } else if (mode.value.CodeModule === 'AE') {
        return 'AERIEN';
      } else if (mode.value.CodeModule === 'FL') {
        return 'FLUVIAL';
      } else {
        return '';
      }
    });
</script>

<style scoped>
.recap {
    text-decoration-color: black;
    background-color:rgba(129, 152, 141, 0.147);
    overscroll-behavior-x: 2px;
    font-size: 16px;
    font-weight: 700;
    padding:0px 1px 1px 4px;
    font-family: 'Inter,sans-serif';
  
}
</style>