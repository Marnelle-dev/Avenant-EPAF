<template>
  <div class="row"> 
   <div class="col-xl-6 mb-3">
    <label for="type" class="form-label">Mode de transport <span class="text-danger">*</span></label>
    <v-select
    v-model="form.module_id"
    :options="modules"
    :reduce="module => module.id"
    label="Description"
    placeholder="Choisir le mode de transport"
    />
    </div>
    <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
    <v-select
        v-model="form.Paysdepart"
        :options="pays"
        :reduce="pay => pay.ID"
        @blur="getPorts"
        label="Nom"
        class="form-control"
        placeholder="Choisir le pays d'embarquement"/>
    </div>  
        <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Pays de depart A<span class="text-danger">*</span></label>
        <select class="form-control" v-model="form.Paysdepart" @change="getAeroports" id="Paysdepart">
        <option value="">Choisir le pays d'embarquement</option>
        <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
        </select>
    </div>  
        <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
        <select class="form-control" v-model="form.Paysdepart" @change="getFleuves" id="Paysdepart">
        <option value="">Choisir le pays d'embarquement</option>
        <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
        </select>
    </div>  
       <!--  <v-select v-model="form.Paysdepart" label="Nom" :reduce="pay => pay.ID" :options="pays" @change="getCorridors" placeholder="Choisir le pays d'embarquement" /> -->
    <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
    
        <select class="form-control" v-model="form.Paysdepart" @change="getCorridors" id="Paysdepart">
        <option value="">Choisir le pays d'embarquement</option>
        <option v-for="pay in pays" :key="pay.ID" :value="pay.ID"> {{ pay.Nom }} </option>
        </select>
    </div>  
    <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Port de Chargement <span class="text-danger">*</span></label>
        <select name="LieuChargement"
        class="form-control" v-model="form.LieuChargement">
        <option value="">Choisir le lieu d'embarquement</option>
        <option v-for="port in ports" :key="port.id" :value="port.Code">{{ port.Code }} - {{ port.Description }}</option>
        </select>
    </div>
    <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Port de Déchargement <span class="text-danger">*</span></label>
        <select name="LieuDechargement"
        class="form-control" v-model="form.LieuDechargement">
        <option value="">Choisir le lieu de déchargement</option>
        <option value="CGPNR">PORT DE POINTE-NOIRE</option>
        <!-- <option v-for="port in ports" :key="port.id" :value="port.Code">{{ port.Code }} - {{ port.Description }}</option> -->
        </select>
    </div> 
    <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Aeroport de Chargement <span class="text-danger">*</span></label>
        <select name="LieuChargement"
        class="form-control" v-model="form.LieuChargement">
        <option value="">Choisir le lieu d'embarquement</option>
        <option v-for="aeroport in aeroports" :key="aeroport.id" :value="aeroport.Code">{{ aeroport.Code }} - {{ aeroport.Description }}</option>
        </select>
    </div>
    <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Aeroport de Déchargement <span class="text-danger">*</span></label>
        <select name="LieuDechargement"
        class="form-control" v-model="form.LieuDechargement">
        <option value="">Choisir le lieu de déchargement</option>
        <option value="BZV">AEROPORT DE BRAZZAVILLE</option>
        <option value="PNR">AEROPORT DE POINTE</option>
        <!-- <option v-for="aeroport in aeroports" :key="aeroport.id" :value="aeroport.Code">{{ aeroport.Code }} - {{ aeroport.Description }}</option> -->
        </select>
    </div>
    <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
        <label for="type" class="form-label">Fleuve de Chargement <span class="text-danger">*</span></label>
        <select name="LieuChargement"
        class="form-control" v-model="form.LieuChargement">
        <option value="">Choisir le lieu d'embarquement</option>
        <option v-for="fleuve in fleuves" :key="fleuve.ID" :value="fleuve.ID">{{ fleuve.Code }} - {{ fleuve.Description }}</option>
        </select>
    </div>
    <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Fleuve de Déchargement <span class="text-danger">*</span></label>
        <select name="LieuDechargement"
        class="form-control" v-model="form.LieuDechargement">
        <option value="">Choisir le lieu de déchargement</option>
        <option value="CGBZV">BRAZZAVILLE</option>
        <option value="CGOUE">OUESSO</option>
        <option value="CGION">IMPFONDO</option>
        <option value="CGMOS">MOSSAKA</option>
        <option value="CGOUE">CGOYO</option>
        <!-- <option v-for="fleuve in fleuves" :key="fleuve.ID" :value="fleuve.ID">{{ fleuve.Code }} - {{ fleuve.Description }}</option> -->
        </select>
    </div> 
    <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
        <label for="type" class="form-label">Corridor départ<span class="text-danger">*</span></label>
        <select name="LieuChargement"
        class="form-control" v-model="form.LieuChargement">
        <option value="">Choisir le lieu d'embarquement</option>
        <option v-for="cor in corridors" :key="cor.ID" :value="cor.ID">{{ cor.Code }} - {{ cor.Description }}</option>
        </select>
    </div>
    <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
    <label for="type" class="form-label">Corridor Arrivée<span class="text-danger">*</span></label>
        <select name="LieuDechargement"
        class="form-control" v-model="form.LieuDechargement">
        <option value="">Choisir le lieu de déchargement</option>
        <option value="COR1">Brazzaville - Yaoundé</option>
        <option value="COR2">Pointe Noire - Cabinda</option>
        <option value="COR4">Brazzaville - Pointe Noire - Libreville</option>
        <option value="COR5">Brazzaville - Pointe Noire - Frontière RDC</option>
        <!-- <option v-for="cor in corridors" :key="cor.ID" :value="cor.ID">{{ cor.Code }} - {{ cor.Description }}</option> -->
        </select>
    </div> 
    <div class="col-xl-6 mb-3">
    <label for="LieuSejour" class="form-label">Lieu du Séjour: <span class="text-danger"></span></label>
    <input type="text" class="form-control" id="LieuSejour"
        placeholder="Lieu du Sejour"
        v-model="form.LieuSejour">
    </div>
    <div class="col-xl-6 mb-3">
    <label for="AssureNIU" class="form-label">Durée du Séjour <span class="text-danger"></span></label>
    <input type="text" class="form-control" id="DureeSejour"
        placeholder="Durée du Séjour"
        v-model="form.DureeSejour" required>
    </div>
    
    <div class="col-xl-6 mb-3">
    <label for="NomTransporteur" class="form-label">Nom du Transporteur: <span class="text-danger">*</span></label>
    <input type="text" class="form-control" id="NomTransporteur"
        placeholder="Nom du Transporteur" 
        v-model="form.NomTransporteur" required>
    </div>
    <div class="col-xl-6 mb-3">
    <label for="NomNavire" class="form-label">Nom du Navire <span class="text-danger">*</span></label>
    <input type="text" class="form-control" id="NomNavire"
        placeholder="Nom du Navire"
        v-model="form.NomNavire" required>
    </div>
    <div class="col-xl-6 mb-3">
    <label for="TypeNavire" class="form-label">Type du Navire <span class="text-danger">*</span></label>
    
        <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
        <option value="">Choisir le type de navire</option>
        <option value="Cargos polyvalents">Cargos polyvalents </option>
        <option value="Porte-conteneurs">Porte-conteneurs</option>
        <option value="Vraquiers">Vraquiers</option>
        <option value="rouliers (Ro-Ro)">rouliers (Ro-Ro)</option>
        <option value="Con-Ro">Navires Con-Ro</option>
        <option value="Frigorifiques">Frigorifiques</option>
        <option value="Pétroliers">Pétroliers</option>
        <option value="Chimiquiers">Chimiquiers</option>
        <option value="Gaziers ou méthaniers">Gaziers ou méthaniers</option>
        <option value="Frigorifiques">Frigorifiques</option>
        <option value="Pétroliers">Pétroliers</option>
        </select>
    </div>
</div>
</template>

<script setup>
import { reactive, onMounted, ref, computed, watch } from 'vue';
import { parseISO, differenceInDays } from 'date-fns';
import { UserStore } from '../store/UserStore';
import useTransports from '../composables/transports';
import useModules from '../composables/modules';
import 'vue-select/dist/vue-select.css';
const store = UserStore();
const role = computed(() => store.getRole)

const form = reactive({
    Duree: '',
    Paysdepart:'',
    LieuSejour:'',
    DureeSejour: '',
    NomTransporteur:'',
    NomNavire:'',
    TypeNavire:'',
    TypeTransport:'',
    LieuChargement: '',
    LieuDechargement:'',
    module_id: '',
  
});

const { pays,
        ports,
        fleuves,
        aeroports,
        corridors,
        getPays,
        Paysdepart,
        getPorts,
        getFleuves,
        getAeroports,
        getCorridors } = useTransports()
const {modules, getModules } = useModules()

onMounted(getModules)
//onMounted(getRoutenationales)
onMounted(getPays)

watch(() => form.Paysdepart, (newValue) => {
      // Appelez votre fonction getPorts() ici ou effectuez toute autre action nécessaire
      getPorts(newValue);
      getPorts(newValue);
    });

watch(() => form.Paysdepart, (newValue) => {
      // Appelez votre fonction getPorts() ici ou effectuez toute autre action nécessaire
      getPorts(newValue);
    });

 
</script>
<style>

</style>