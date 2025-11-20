<template>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <div class="layout-wrapper landing">
    <NavbarVue/>

    <section class="section pb-0 hero-section" id="hero">
        <div class="bg-overlay bg-overlay-pattern"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-sm-12">
                    <div class="text-center mt-lg-2 pt-1">
                        <h3 class="display-8 fw-semibold mb-3 lh-base">Conditions d'inscription</h3>
                    </div>
                    <div class="mt-0 mt-sm-1 pt-sm-1">
                        <p style="text-align:justify">
                            Le contrat d’assurance faculté est une assurance qui porte sur les marchandises transportées. Si le transporteur doit s’assurer, sa responsabilité et la couverture de son assurance peuvent être dégagées. Il convient donc pour un chargeur d’assurer le fret qu’il a confié au transporteur. Lorsque l’assuré transporte ses propres marchandises, on parle d’une police d’assurance pour propre compte.

L’assurance prend généralement effet à la sortie des entrepôts de l’expéditeur jusqu’à l’entrée dans l’entrepôt du destinataire. L’assurance peut porter sur différents risques comme un accident, un incendie, un vol, mais aussi une destruction liée à la guerre, aux émeutes, aux grèves…
                        </p>
                        <p style="text-align:justify">
                            Le coût de l’assurance dépend de plusieurs facteurs :

les conditions d’incoterm qui définissent la responsabilité de chacun en différents points du trajet ;
les conventions internationales qui peuvent limiter les responsabilités de chacun ;
le risque d’insolvabilité du transporteur ;
la nature des marchandises et leur emballage ;
le mode de transport.
L’assurance ne dispense pas le chargeur des mesures destinées à protéger et à récupérer les biens assurés en aussi bon état que possibles. L’assuré reste par ailleurs dans l’obligation d’exercer ses droits contre le transporteur ou toute personne présumée responsable du sinistre.

 

Afin d’exercer les réclamations dans les meilleures conditions, le chargeur doit conserver les éléments suivants :

les factures concernant les biens transportés ;
les listes de colisage ;
les titres de transport ;
les bons de livraison et leurs éventuelles réserves ;
les constats qui attestent des dégradations ;
le certificat d’assurance.
                        </p>
                        <div class="card mt-4">
                            <router-link class="btn btn-info w-100 m-2" :to="{name:'assureform'}"> <h4>Assurés</h4> </router-link>
                            <router-link class="btn btn-warning w-100 m-2" :to="{name:'Sinuppartform'}"><h4>Partenaires</h4></router-link>
                        <div>
                    </div>
                    <div>
              </div>
            </div>
          </div>
      </div>
  </div>
</div>           
    </section>
    <section class="section" id="services">
        <div class="container">
            <div class="row justify-content-center">   
                <div class="col-lg-8">
                    
                </div>
            </div>
        </div>
    </section>
    <FrontFooterVue/>
    </div>
</body>
</template>
<script setup>
import axios from 'axios';
import { onMounted, reactive, ref } from 'vue';
import NavbarVue from './layouts/front/Navbar.vue';
import useAssures from '../composables/assures'
import FrontFooterVue from './layouts/front/FrontFooter.vue';
const step = ref(1);

const form = reactive({
    AssureNom:'',
    AssureRaisonSocial:'',
    AssureRCCM: '',
    AssureActivite:'',
    AssureAdresse:'',
    AssureBP:'',
    AssureVille:'',
    AssurePays: '',
    type_assure_id:'',
    departement_id:'',
    name:'',
    username:'',
    email:'',
    mobile:'',
    password:'',
})
const {errors, pays, getPays, departements, getDepartements, typeassures, getTypeassures, storeAssure } = useAssures()

onMounted(getPays)
onMounted(getDepartements)
onMounted(getTypeassures)

const saveAssure = async () => {
    await storeAssure({ ...form});
}   

const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
 }

</script>
<style scoped>
.recap {
    text-decoration-color: black;
    background-color:rgba(131, 213, 155, 0.618);
    overscroll-behavior-x: 2px;
    font-size: 20px;
    font-weight: 800;
    padding:0px 1px 1px 8px;
    font-family: 'Inter,sans-serif';
}
</style>