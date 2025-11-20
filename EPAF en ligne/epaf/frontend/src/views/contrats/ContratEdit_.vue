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
                                            <h4 class="card-title mb-0 flex-grow-1">Edition du contrat</h4>
                                            
                                        </div>

                        
                        <div class="card-body p-5">
                        <div v-if="errors">
                            <div v-for="(v, k) in errors" :key="k" class="text-red rounded font-bold">
                                <p v-for="error in v" :key="error" class="text-sm">
                                    {{ error }}
                                </p>
                            </div>
                        </div>
                        <nav>
                            <div class="step-arrow-nav mb-4">
                                <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                        type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                        :class="{'active': step == 1 }">VOYAGE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 2 }">MARCHANDISE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 3 }">CONTRAT</button>
                                    </li>
                                     <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 4 }">GARANTIES</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 5}" aria-selected="false">RESUME</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>
                        <form v-on:submit.prevent="saveContrat">
                        <section v-if="step ==1">
                        <div class="row mt-4">
                            <div class="col-xl-6 mb-3">
                               
                            <label for="type" class="form-label">Mode de transport <span class="text-danger">*</span></label>
                                <select class="form-control" name="module_id" id="module_id" v-model="contrat.module_id">
                                 <!-- <option value="">Choisir le mode de transport</option> -->
                                <option v-for="mod in modules" :key="mod.id" :value="mod.id">{{ mod.id }} {{ mod.Description }}</option>
                                </select>
                            </div>
                             <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <select class="form-control" v-model="contrat.Paysdepart" @change="getPorts" id="Paysdepart">
                                <option value="">Choisir le pays d'embarquement</option>
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
                                </select>
                            </div>  
                             <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart A<span class="text-danger">*</span></label>
                                <select class="form-control" v-model="contrat.Paysdepart" @change="getAeroports" id="Paysdepart">
                                <option value="">Choisir le pays d'embarquement</option>
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
                                </select>
                            </div>  
                             <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <select class="form-control" v-model="contrat.Paysdepart" @change="getFleuves" id="Paysdepart">
                                <option value="">Choisir le pays d'embarquement</option>
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
                                </select>
                            </div>  
                             <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <select class="form-control" v-model="contrat.Paysdepart" @change="getCorridors" id="Paysdepart">
                                <option value="">Choisir le pays d'embarquement</option>
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
                                </select>
                            </div>  
                            <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Chargement <span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="port in ports" :key="port.id" :value="port.Code">{{ port.Code }} - {{ port.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option v-for="port in ports" :key="port.id" :value="port.Code">{{ port.Code }} - {{ port.Description }}</option>
                                </select>
                            </div> 
                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Chargement <span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="aeroport in aeroports" :key="aeroport.id" :value="aeroport.Code">{{ aeroport.Code }} - {{ aeroport.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option v-for="aeroport in aeroports" :key="aeroport.id" :value="aeroport.Code">{{ aeroport.Code }} - {{ aeroport.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Fleuve de Chargement <span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="fleuve in fleuves" :key="fleuve.ID" :value="fleuve.ID">{{ fleuve.Code }} - {{ fleuve.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Fleuve de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option v-for="fleuve in fleuves" :key="fleuve.ID" :value="fleuve.ID">{{ fleuve.Code }} - {{ fleuve.Description }}</option>
                                </select>
                            </div> 
                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Corridor départ<span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="cor in corridors" :key="cor.ID" :value="cor.ID">{{ cor.Code }} - {{ cor.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Corridor Arrivée<span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option v-for="cor in corridors" :key="cor.ID" :value="cor.ID">{{ cor.Code }} - {{ cor.Description }}</option>
                                </select>
                            </div> 
                            <div class="col-xl-6 mb-3">
                            <label for="LieuSejour" class="form-label">Lieu du Séjour: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="LieuSejour"
                                placeholder="Lieu du Sejour"
                                v-model="contrat.LieuSejour">
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="AssureNIU" class="form-label">Durée du Séjour <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="DureeSejour"
                                placeholder="Durée du Séjour"
                                v-model="contrat.DureeSejour" required>
                            </div>
                           
                                <div class="col-xl-6 mb-3">
                            <label for="NomTransporteur" class="form-label">Nom du Transporteur: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomTransporteur"
                                placeholder="Nom du Transporteur" 
                                v-model="contrat.NomTransporteur" required>
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">Nom du Navire <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="Nom du Navire"
                                v-model="contrat.NomNavire" required>
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">Type du navire Transporteu <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="TypeNavire"
                                placeholder="Type du Navire"
                                v-model="contrat.TypeNavire" required>
                            </div>
                            <!-- <div class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">Type du navire Transporteur <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="TypeTransport"
                                placeholder="Type du navire Transporteur"
                                v-model="contrat.TypeTransport" required>
                            </div> -->
                        </div>
                        </section>
                        <section v-if="step ==2">
                        <div class="row  mt-4">
                                <div class="col-xl-6 mb-3">
                                <label for="AssureAdresse" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Designation"
                                    placeholder="Designation"
                                    v-model="contrat.Designation" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Nature" class="form-label">Nature <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Nature"
                                    placeholder="Nature"
                                    v-model="contrat.Nature" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Specifictes" class="form-label">Spécifictés(fragilité, périsables, dangérosité...) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Specifictes"
                                    placeholder="Specifictes"
                                    v-model="contrat.Specifictes" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Conditionnement" class="form-label">Conditionnement <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Conditionnement"
                                    placeholder="Conditionnement"
                                    v-model="contrat.Conditionnement" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="valeur" class="form-label">Valeur <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Prix"
                                    placeholder="Valeur de la marchandise"
                                    v-model="contrat.Valeur" required>
                                </div> 
                                <div class="col-xl-6 mb-3">
                                <label for="poids" class="form-label">Poids <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Prix"
                                    placeholder="le Poids en kg"
                                    v-model="contrat.poids" required>
                                </div> 
                                <div class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Numero BL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                    placeholder="Numero BL"
                                    v-model="contrat.NumeroBL" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Marque"
                                    placeholder="Marque"
                                    v-model="contrat.Marque" required>
                                </div>  
                                <div class="col-xl-12 mb-3">
                                <label for="DescriptionConditionnement" class="form-label">Description Conditionnement <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="DescriptionConditionnement" rows="5"
                                    placeholder="Description du conditionnement ici ..."
                                    v-model="contrat.DescriptionConditionnement" required></textarea> 
                                </div>  
                                
                        </div>
                        </section>
                        <section  v-if="step ==3">
                        <div class="row mt-4">
                            <div class="col-xl-6 mb-3">
                                <label for="Duree" class="form-label">Durée <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Duree"
                                placeholder="Durée" required
                                v-model="contrat.Duree">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="username" class="form-label">Date du Debut<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateDebut"
                                placeholder="DateDebut" required
                                v-model="contrat.DateDebut"
                                >
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="DateFin" class="form-label">Date de fin:<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateFin"
                                placeholder="Date de fin" required
                                v-model="contrat.DateFin">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="TypeContrat" class="form-label">Type Contrat <span class="text-danger">*</span></label>
                                <input type="TypeContrat" class="form-control" id="TypeContrat"
                                placeholder="Type Contrat" required
                                v-model="contrat.TypeContrat">
                            </div>
                             <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Garanties <span class="text-danger">*</span></label>
                                <select name="garantie_id"
                                class="form-control" v-model="contrat.garantie_id">
                                <option value="NO">Choisir la Garantie</option>
                                <option v-for="gar in garanties" :key="gar.id" :value="gar.id">{{ gar.NomGarantie }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.garanties == 'Autres'" class="col-xl-6 mb-3">
                                <label for="Autres risques" class="form-label">Autres risques:<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Autres risques"
                                placeholder="Autres risques" required
                                v-model="contrat.AutreGaranties"
                                >
                            </div>  
                        </div>
                        </section>
                        <section  v-if="step ==4">
                        <div class="row mt-4">
                           <div v-for="part in prime" :key="part.id" class="col-xl-4">
                                <div class="card border card-border-info">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0"> {{ part.NomPartenaire }}</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Prime nette: {{ (part.Taux * part.Montant) }}  XAF</li>
                                            <li class="list-group-item">Taxe: {{ (part.Accessoires + (part.Taux * part.Montant))*0.15 }} XAF</li>
                                            <li class="list-group-item">Accessoires: {{ part.Accessoires }}</li>
                                            <li class="list-group-item"> <h3>Total: {{ (part.Taux * part.Montant) + part.Accessoires + (part.Accessoires + (part.Taux * part.Montant))*0.15 }} XAF</h3> </li>
                                        </ul>   
                                    </div>
                                </div>
                            </div>
                            
                             <div class="col-xl-12 mb-3">
                            <label for="type" class="form-label">Confirmation du partenaire <span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.partenaire_id">
                                <option value="" selected disabled>Choisir le partenaire à confirmer</option>
                                <option v-for="part in prime" :key="part.id" :value="part.partenaire_id">
                                    <span class="badge badge-soft-info p-2">
                                     {{ part.NomPartenaire }} | {{ (part.Taux * part.Montant)/100 + part.Accessoires + (part.Accessoires + (part.Taux * part.Montant)/100)*0.15 }} XAF</span></option>
                                    
                            </select>
                            </div>

                            <!-- <hr>
                            <div class="col-xl-6 mb-3">
                                <label for="file" class="form-label">Document <span class="text-danger">*</span></label>
                                <input type="file" ref="fileInput" class="form-control" id="TypeContrat"
                                placeholder="Type Contrat" required
                               >
                            </div> -->
                           <input type="hidden" :value="9" id="statutid" name="statutid"  ref="statutid">
                        </div>
                        </section>
                        <section v-if="step ==5">
                        <div class="mt-4">
                            <div class="text-center mt-2">      
                            <p class="text-muted"><b>RECAPITULATIF DE VOTRE SAISIE</b></p>
                            </div>
                        </div>
                        <div class="p-2 mt-1">
                            <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button></div>
                        </section>
                        
                        </form>
                        </div>
                    
                    <div class="flex items-center justify-content-between"
                    >
                    <button v-on:click="previewStep" class="btn btn-primary"
                    type="submit" v-if="step > 1">
                        <i class="ri-arrow-left-line align-middle ms-1"></i>
                        Précedent
                        </button>

                    <button v-on:click="nextStep" class="btn btn-primary"
                    style="float: inline-end;" type="submit" v-if="step <5">
                        Suivent 
                        <i class="ri-arrow-right-line align-middle ms-1"></i>
                    </button>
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
    <Footer/>
    </div>
</div>
</template>
<script setup>
import { reactive, onMounted, ref } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
//import Select2 from 'vue3-select2-component';
//import Notification from "../../components/layouts/Notification.vue";
import useContrats from '../../composables/contrats'
import useMarchandises from '../../composables/Marchandises'
import useTransports  from '../../composables/transports'
import useModules  from '../../composables/modules'
import useGaranties  from '../../composables/garanties'
import usePartenaires  from '../../composables/partenaires'

import Footer from "../../components/layouts/Footer.vue"

const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
const Paysdepart = ref(0);
const fileInput = ref(null);
const statutid = ref('');
const partenaire_id = ref([]);
const step = ref(1);

const { errors, prime, contrat, getContrat, updateContrat } = useContrats()
const {marchandises, getMarchandises } = useMarchandises()
const {partenaires, getPartenaires } = usePartenaires()
const { pays, ports, fleuves, aeroports, corridors, getPays, getPorts, getFleuves,
        getAeroports,
        getCorridors } = useTransports()
const { modules, getModules } = useModules()
const { garanties, getGaranties} = useGaranties()
onMounted(getContrat)
onMounted(getPartenaires)
onMounted(getModules)
onMounted(getMarchandises)
//onMounted(getRoutenationales)
onMounted(getPays)
//onMounted(getPorts)
//onMounted(getAeroports)
onMounted(getGaranties)
onMounted(() => getContrat(props.id))

const saveContrat = async () => {
    await updateContrat(props.id);
}
 

const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
 }


</script>
