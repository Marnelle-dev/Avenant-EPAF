<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
               
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-header align-items-center d-flex">
                             <h4 class="card-title mb-0 flex-grow-1">Choix du partenaire</h4>               
                        </div>                       
                        <div class="card-body p-4">
                        
                        <form v-on:submit.prevent="saveContrat">
                        <div class="row mt-1">
                           <div v-for="part in prime" :key="part.id" class="col-xl-4">
                                <div class="card border card-border-info">
                                    <div class="card-header">
                                        <h6 class="card-title mb-0"> {{ part.NomPartenaire }}</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">Prime nette: {{ part.PrimeNette }}  XAF</li>
                                            <li class="list-group-item">Taxe: {{ part.Taxe }} XAF</li>
                                            <li class="list-group-item">Accessoires: {{ part.Accessoires }}</li>
                                            <li class="list-group-item"> <h3>Total: {{ part.PrimeTotale }} XAF</h3> </li>
                                        </ul>   
                                    </div>
                                </div>
                            </div>
                             <div class="col-xl-12 mb-3">
                            <label for="type" class="form-label">Selectionner le partenaire à confirmé <span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.partenaire_id">
                                <option value="" selected disabled>Choisir le partenaire à confirmer</option>
                                <option v-for="part in prime" :key="part.id" :value="part.partenaire_id">
                                    <span class="badge badge-soft-info p-2">
                                     {{ part.NomPartenaire }} | {{ part.PrimeTotale }} XAF</span></option>                                   
                            </select>
                            </div>
                            <input type="hidden" :value="8" id="statutid" name="statutid"  ref="statutid">
                        </div>
                            <button class="btn w-100 btn-success" type="submit"><h3>Confirmer le partenaire</h3></button>
                        </form>
                        </div> <!-- .card-->
                </div> <!-- .col-->
            </div> <!-- end row-->
        </div> <!-- end .h-100-->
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
