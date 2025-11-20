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
                                 <div v-if="role === 'UtilisateurAssu' || role ==='super-admin'" class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">  
                                            <h4 class="card-title mb-0 flex-grow-1">PROPOSITION DE COTATION DES PARTENAIRES (ASSURANCES) </h4> 
                                        </div>
                                    <div class="card-body">
                                        <div class="p-2 mt-1">    
                                                 
                                            <div class="row">
                                                <div class="col-xl-12" v-for="part in prime" :key="part.id">
                                                    <div style="font-size:20px;" v-if="part.statut_id == '16'">
                                                        <span class="badge badge-gradient-info p-2 m-2">Partenaire: {{ part.NomPartenaire }}</span>
                                                        <span class="badge badge-gradient-primary p-2 m-2">Taux: {{ part.Taux }}  %</span>
                                                        <span class="badge badge-gradient-warning p-2 m-2">Prime nette: {{ part.PrimeNette }}  XAF</span>
                                                        <span class="badge badge-gradient-secondary p-2 m-2">Taxe: {{ part.Taxe}} XAF</span>
                                                        <span class="badge badge-gradient-danger p-2 m-2">Accessoires: {{ part.Accessoires }} XAF</span>
                                                        <span class="badge badge-gradient-success p-2 m-2">Total: {{ part.PrimeTotale }} XAF</span>
                                                    </div>
                                                </div>   
                                                <div v-for="part in prime" :key="part.id" class="col-xl-4">
                                                    <div class="card border card-border-info" v-if="part.statut_id == '15'">
                                                        <div class="card-header">
                                                            <h6 class="card-title mb-0"> {{ part.NomPartenaire }}</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <ul class="list-group list-group-flush">
                                                                <li class="list-group-item">Prime nette: {{ part.PrimeNette }}  XAF</li>
                                                                <li class="list-group-item">Taxe: {{ part.Taxe}} XAF</li>
                                                                <li class="list-group-item">Accessoires: {{ part.Accessoires }}</li>
                                                                <li class="list-group-item"> <h3>Total: {{ part.PrimeTotale }} XAF</h3> </li>
                                                            </ul>  
                                                             <form v-on:submit.prevent="PartConfirme">
                                                        
                                                        <div  v-if="role === 'UtilisateurAssu'"  class="form-check form-check-success mb-3 col-xl-12">
                                                            <input class="form-check-input" type="radio" v-bind:id="part.partenaire_id"
                                                            v-bind:value="part.partenaire_id" v-model="partenaireId" >
                                                                <label class="form-check-label" v-bind:for="part.partenaire_id">
                                                                 {{ part.NomPartenaire }}
                                                               
                                                        </label>    
                                                        </div>
                                                         <input type="hidden" :value="part.contrat_id" name="contratId" id="contratId" ref="contratId">
                                                        <input  type="hidden" :value="8" name="statutId" id="statutId" ref="statutId">
                                                        <button v-if="role === 'UtilisateurAssu'" class="btn w-100 btn-success" type="submit">Confirmer le partenaire</button>
                                                 </form>                                                           
                                                        </div>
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
                                        <p class="recap">Valeur assurance: {{primecontrat.ValeurDevise}} {{primecontrat.Unite }} </p>
                                        <p class="recap">Valeur assurance: {{primecontrat.ValeurFCFA}} XAF</p>
                                        <p class="recap">poids: {{primecontrat.poids}} Kg</p>
                                        <p class="recap">Numero de BL: {{primecontrat.NumeroBL}}</p>
                                        <p class="recap">Marque: {{primecontrat.Marque}}</p>
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Voyages à couvrir</h3></div>
                                        <p class="recap">Mode de transport: {{ mode.CodeModule }}</p>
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
                                        <!-- <div><h3>Cotation</h3></div>
                                        <p class="recap">Taux: {{primecontrat.Taux}} %</p>
                                        <p class="recap">Prime Nette: {{primecontrat.PrimeNette}} XAF</p>
                                        <p class="recap">Accessoires: {{primecontrat.Accessoires}} XAF</p>
                                        <p class="recap">Taxe: {{primecontrat.Taxe}} XAF</p>
                                        <p class="recap">Prime totale: {{primecontrat.PrimeTotale}} XAF</p> -->
                                    </div>                                 
                                </div>
                                
                                        </div>                       
                                    </div>
                                    </div> <!-- .card-->
                                </div>
                                <div v-if="role !== 'UtilisateurAssu' && role !== 'Transitaire' && role !== 'super-admin'"  class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">RECAPITULATIF DES INFORMATIONS DE LA MARCHANDISE </h4>
                                            <div class="flex-shrink-0">
                                                <!--  <button v-if="role === 'superviseur'" class="btn w-100 mb-1 btn-danger"
                                                    type="button" 
                                                    @click="openModal">
                                                    Cotation
                                                </button> 
                                                <button v-if="role == 'superviseur'"
                                                    type="button" class="btn btn-danger" data-bs-toggle="modal" 
                                                    data-bs-target=".cotation">
                                                    Cotation
                                                </button> 
                                                <button v-if="role === 'courtier'" class="btn w-100 mb-1 btn-danger"
                                                    type="button"  data-bs-toggle="modal" data-bs-target=".demande">
                                                    Offre de cotation
                                                </button>
                                                 <button v-if="role === 'agent-general'" class="btn w-100 mb-1 btn-danger"
                                                    type="button" data-bs-toggle="modal" data-bs-target=".demande">
                                                    Offre de cotation
                                                </button>-->
                                                
                                            </div>
                                        </div>
                                <div class="card-body">
                                    
                                <div class="p-2 mt-1">                     
                                <div class="row">  
                                    <div class="col-xl-12 p-3">
                                       <div style="font-size:20px;">
                                        <span class="badge badge-gradient-info p-2 m-2">Partenaire: {{ primecontrat.NomPartenaire }}</span>
                                        <span class="badge badge-gradient-primary p-2 m-2">Taux: {{ primecontrat.Taux }}  %</span>
                                        <span class="badge badge-gradient-warning p-2 m-2">Prime nette: {{ primecontrat.PrimeNette }}  XAF</span>
                                        <span class="badge badge-gradient-secondary p-2 m-2">Taxe: {{ primecontrat.Taxe}} XAF</span>
                                        <span class="badge badge-gradient-danger p-2 m-2">Accessoires: {{ primecontrat.Accessoires }} XAF</span>
                                        <span class="badge badge-gradient-success p-2 m-2">Total: {{ primecontrat.PrimeTotale }} XAF</span>
                                        </div>
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Marchandise</h3></div>
                                        <p class="recap">Designation: {{primecontrat.Designation}}</p>
                                        <p class="recap">Nature: {{primecontrat.Nature}}</p>
                                        <p class="recap">Spécificités: {{primecontrat.Specifictes}}</p>
                                        <p class="recap">Conditionnement: {{primecontrat.Conditionnement}}</p>
                                        <p class="recap">Description conditionnement: {{primecontrat.DescriptionConditionnement}}</p>
                                        <p class="recap">Valeur en devise: {{primecontrat.ValeurDevise}} {{ primecontrat.Unite }} </p>
                                        <p class="recap">Valeur en FCFA: {{primecontrat.ValeurFCFA }} XAF</p>
                                        <p class="recap">poids: {{primecontrat.poids}} Kg</p>
                                        <p class="recap">Numero de BL: {{primecontrat.NumeroBL}}</p>
                                        <p class="recap">Marque: {{primecontrat.Marque}}</p>
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Voyages à couvrir</h3></div>
                                        <p class="recap">Mode de transport: {{ mode.CodeModule }}</p>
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
                                         <p class="recap">Facture: <a :href="getDownloadUrl(primecontrat.DocumentPath)" target="blank" download>Télécharger la facture</a></p>
                                        <div><h3>Assuré</h3></div>
                                        <p class="recap">Nom: {{primecontrat.NomAssure}}</p>
                                        <p class="recap">Niu: {{primecontrat.NIU}}</p>
                                        <p class="recap">Ville: {{primecontrat.Ville}}</p>
                                        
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
          <div class="modal fade cotation" tabindex="-1" aria-labelledby="cotation" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="cotation">Cotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                        
                          <form v-on:submit.prevent="savePrime">
                            <div class="col-xl-12 mb-3">
                             <p class="recap">Valeur Assurance: {{ primecontrat.Valeur }} XAF</p>
                            <input type="hidden"  id="Valeur" v-model="primecontrat.ValeurFCFA">
                            </div>
                                                       
                            <div class="col-xl-12 mb-3">
                            <!-- <label for="LieuSejour" class="form-label">Taux: <span class="text-danger">*</span></label> -->
                            <input type="text" class="form-control" id="Taux"
                                placeholder="Taux..."
                                v-model="primecontrat.Taux">
                            </div>
                            <div class="col-xl-12 mb-3">
                            <!-- <label for="LieuSejour" class="form-label">Accessoires: <span class="text-danger">*</span></label> -->
                            <input type="number" class="form-control" id="Accessoires"
                                placeholder="Accessoires"
                                v-model="primecontrat.Accessoires">
                            </div>
                          <hr>
                            <div class="col-xl-12 mb-3">
                                <p class="recap">Prime nette: {{ (primecontrat.Taux * primecontrat.Valeur) }}  XAF</p>
                                <p class="recap">Accessoires: {{ primecontrat.Accessoires }}</p>
                                <p class="recap">Taxe: {{ (primecontrat.Accessoires + (primecontrat.Taux * primecontrat.Valeur)*0.15) }} XAF</p>
                                <p class="recap"> <h3>Prime Total: {{ ((primecontrat.Taux * primecontrat.Valeur) + primecontrat.Accessoires + (primecontrat.Accessoires + (primecontrat.Taux * primecontrat.Valeur))*0.15) }} XAF</h3> </p>
                             </div>
                             <button class="btn w-100 btn-warning" type="submit">Soumettre la cotation</button>
                          </form>
                           
                        </div>
                    </div>                 
                </div>
            </div>
        </div>
        </div>
         <div class="modal fade demande" tabindex="-1" aria-labelledby="demande" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="demande">Cotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                          <form v-on:submit.prevent="priceQuote(primecontrat, partenaire_id)">
                            <div class="col-xl-12 mb-3">
                             <p class="recap">Valeur Assurance: {{ primecontrat.ValeurFCFA }} XAF</p>
                            <input type="hidden" id="montant" v-bind:value="primecontrat.ValeurFCFA" ref="montant">
                            <input type="hidden" id="contratId" v-bind:value="primecontrat.contrat_id" ref="contratId">
                            </div>
                            <h3>COMPAGNIES D'ASSURANCES</h3>
                          <hr>
                            <div class="col-xl-12 mb-3">
                             <div v-for="part in partenaires" :key="part.id" class="form-check form-check-success mb-3 col-xl-12">
                                <input class="form-check-input" type="checkbox" v-bind:id="part.id"
                                v-bind:value="part.id" v-model="partenaireId" checked>
                                    <label class="form-check-label" v-bind:for="part.id">
                                    {{ part.NomPartenaire }}
                                </label>
                            </div>                          
                             </div>
                             <button class="btn w-100 btn-warning" type="submit">Soumettre la damende de cotation</button>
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

const props = defineProps({
    id: {
        required: true,
        type: String
    }
})

const isPartDisabled = computed(() => {
      return part.statut_id === 15
    })

const { mode, statutId, contratId, montant, partenaireId, priceQuote, prime, partenaires, primecontrat, PartConfirme, getPrime, updatePrime, getPartenaires  } = usePrimes();

onMounted(getPartenaires)

onMounted(() =>getPrime(props.id))

const savePrime = async () => {
    await updatePrime(props.id);
    await getPrime(props.id)
}
    const getDownloadUrl = (fileName) => {
  return `https://epaf.guot.cg/api/public/storage/${fileName}`;
  //return `http://asfac.test/backend/public/storage/${fileName}`;
};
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


.disabled {
  opacity: 0.5;
  pointer-events: none;
}

</style>