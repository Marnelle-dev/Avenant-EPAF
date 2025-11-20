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
                                <div class="col-xl-9">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">RECAPITULATIF DES INFORMATIONS DE LA MARCHANDISE</h4>
                                            <div class="flex-shrink-0">

                                            </div>
                                        </div>
                                <div class="card-body">
                                    <div class="mt-4">
                                <div class="p-2 mt-1">  
                                <div class="row">   
                                    <div class="card border card-border-success p-2 col-xl-4">
                                        <p class="mb-1">Assureur: {{ contrat.Partenaire }}</p>
                                        <p class="mb-0">Téléphone: {{ contrat.TelephoneA }}</p>
                                    </div>                                                                         
                                    <div class="card border card-border-warning p-2 col-xl-4">
                                        <p class="mb-1">Intermédiaire: {{ contrat.Intermediaire }}</p>
                                        <p class="mb-0">Téléphone: {{ contrat.TelephoneB }}</p>
                                    </div>
                                    <div class="card border card-border-danger p-2 col-xl-4">
                                        <p class="mb-1">Importateur: {{ contrat.Nom }}</p>
                                        <p class="mb-0">Téléphone: {{ contrat.Mobile }}</p>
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
                                        <p class="recap">Valeur en devise: {{primecontrat.ValeurDevise}} {{ primecontrat.Unite }}</p>
                                        <p class="recap">Valeur en FCFA: {{primecontrat.ValeurFCFA}} XAF</p>
                                        <p class="recap">poids: {{primecontrat.poids}} Kg</p>
                                        <p class="recap">Numero de BL: {{primecontrat.NumeroBL}}</p>
                                        <p class="recap">Marque: {{primecontrat.Marque}}</p>
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Voyages à couvrir</h3></div>
                                        <!-- <p class="recap">Mode de transport: {{ mode.CodeModule }}</p> -->
                                        <p class="recap">Mode de transport: {{ getModeLabel }}</p>
                                        <p class="recap">Lieu du séjour: {{primecontrat.LieuSejour}}</p>
                                        <p class="recap">Duree du séjour: {{primecontrat.DureeSejour}}</p>
                                        <p class="recap">Nom du transporteur: {{primecontrat.NomTransporteur}}</p>
                                        <p class="recap">Nom du navire: {{primecontrat.NomNavire}}</p>
                                        <p class="recap">Type du navire: {{primecontrat.TypeNavire}}</p>
                                        <p class="recap">Pays de chargement : {{primecontrat.Nom}}</p>
                                        <p class="recap">Lieu de chargement: {{primecontrat.LieuChargement }}</p>
                                        <p class="recap">Lieu de déchargement: {{primecontrat.LieuDechargement}}</p>  
                                    </div>
                                    <div class="col-xl-4">
                                    <div><h3>Garanties et autres</h3></div>
                                        <p class="recap">Designation: {{primecontrat.NomGarantie}}</p>
                                        <p class="recap">Nature: {{primecontrat.Nature}}</p>
                                         <p class="recap">Facture: <a :href="getDownloadUrl(primecontrat.DocumentPath)" target="blank" download>Télécharger la facture</a></p>
                                        <div><h3>Assuré</h3></div>
                                        <p class="recap">Nom: {{primecontrat.NomAssure}}</p>
                                        <p class="recap">Niu: {{primecontrat.NIU}}</p>
                                        <p class="recap">Ville: {{primecontrat.Ville}}</p>
                                        <div><h3>Motif de rejet:</h3></div>
                                        <p class="recap">{{comment?.comm}}</p>
                                    </div>  
                                </div>

                                </div>
                                 </div>
                                    </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                                <div class="col-xl-3">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Traitement</h4>
                                            <div class="flex-shrink-0">
                                               
                                                
                                            </div>
                                        </div>
                                <div class="card-body">
                                    <div class="mt-0">                         
                                <div class="p-2 mt-1"> 
                                <div class="row">
                                    <div class="col-xl-12">
                                   <div v-if="role === 'UtilisateurAssu' || role === 'Transitaire'">
                                     <form @submit.prevent="Soumettre"  v-if="statut == '7'">
                                        <input type="hidden" :value="primecontrat.contrat_id" name="contratId"  ref="contratId">
                                        <input type="hidden" :value="8" name="statutId"  ref="statutId">
                                        <button class="btn w-100 mb-1 btn-success" type="submit">Soumettre</button>
                                    </form>                                    
                                    <button v-if="statut == '7' || statut == '11'" class="btn w-100 mb-1 btn-warning" @click="$router.push({ name: 'contrats.edit', params: { id: primecontrat.contrat_id } })">Modifier</button>
                                   
                                </div>
                                    
                                   <div  v-if="role === 'superviseur'|| role === 'agent-general' || role === 'courtier'">
                                    <button v-if="statut == '8' || statut == '9'"  type="button" data-bs-toggle="modal" 
                                                    data-bs-target=".approuve" class="btn w-100 mb-1 btn-info"> Appréciation</button>                                      
                                   </div>
                                        <div><h3>Cotation contrat</h3></div>
                                        <p class="recap">N° de police: {{ primecontrat.NoPolice}} </p>
                                        <p class="recap">Taux: {{ contrat.Taux}}  %</p>
                                        <p class="recap">Accessoires: {{ contrat.Accessoires}} FCFA</p>
                                        <p class="recap">prime nette: {{ contrat.PrimeNette }} XAF</p>
                                        <p class="recap">Taxe: {{ contrat.Taxe }} XAF</p>
                                        <p class="recap">Total: {{ contrat.PrimeTotale }} XAF</p>
                                    </div>
                                     <button v-if="statut == '10'"  type="button" class="btn w-100 mb-1 btn-warning" @click="$router.push({ name: 'certificat.Print', params: { id: primecontrat.contrat_id } })">IMPRIMER</button>   
                                     <!-- <button v-if="statut == '8'"  type="button" class="btn w-100 mb-1 btn-danger" @click="$router.push({ name: 'certificat.Print', params: { id: primecontrat.contrat_id } })">PAYER</button>                                    -->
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
        <div class="modal fade approuve" tabindex="-1" aria-labelledby="approuve" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="approuve">Validation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">                     
                          <form @submit.prevent="Onapprouve">
                            <div class="col-xl-12 mb-3">               
                               <input type="hidden" :value="primecontrat.contrat_id" name="contratId"  ref="contratId">
                            </div>
                            <div class="col-xl-12 mb-3">
                            <select class="form-control" name="mystatus" id="mystatus" v-model="mystatus" >
                                <option value="">Faire le choix</option>
                                <option value="10">Valider</option>
                                <option value="11">Rejeter</option>
                            </select>
                            </div>
                            <div class="col-xl-12 mb-3" v-if="mystatus =='11'">
                                <label for="comm">Le motif du rejet:</label>
                                <textarea id="comm" name="comm" v-model="comm"
                                rows="4" cols="50" class="form-control" placeholder="Entrez votre commentaire ici...">  
                                </textarea>
                             </div>
                              <div class="col-xl-12 mb-3">
                                <input type="password" id="password" v-model="password" class="form-control" placeholder="Confirmer par votre mot de passe...">   
                             </div>
                          <hr>
                          <button class="btn w-100 btn-success" type="submit" :disabled="isLoading">
                            {{ isLoading ? 'En cours...' : 'Valider' }}
                          </button>
                             <!-- <button class="btn w-100 btn-success" type="submit">Valider</button> -->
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
import { reactive, onMounted, ref, computed } from 'vue'
import { UserStore } from '../../store/UserStore';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import usePrimes from '../../composables/primes'
import useVisas  from '../../composables/visacontrats'
import useContrats from '../../composables/contrats'
import Footer from "../../components/layouts/Footer.vue"

const store = UserStore();
const role = computed(() => store.getRole)

const props = defineProps({
    id: {
        required: true,
        type: String
    }
})

const { isLoading, comm, contratId, mystatus, password, Soumettre, Onapprouve  } = useVisas();
const { contrat, getContrat, updateContrat  } = useContrats();
const { mode, prime, comment, statut, primecontrat, getPrime, updatePrime  } = usePrimes();

onMounted(() =>getPrime(props.id))

onMounted(() =>getContrat(props.id))

 const savePrime = async () => {
    await updatePrime(props.id);
}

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
</style>