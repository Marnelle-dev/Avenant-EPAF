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
                                <div class="col-xl-8">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1"> Statut de:
                                                {{ partenaire.NomPartenaire }}
                                            <button v-if="statusLabel== 'Actif'"  type="button" class="btn btn-success btn-sm shadow-none p-1">
                                                    <i class="ri-file-list-3-line align-middle"></i>{{ statusLabel }}
                                                </button>
                                                <button v-if="statusLabel== 'Suspendu'" type="button" class="btn btn-danger btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i>{{ statusLabel }}
                                                </button></h4>
                                            <div class="flex-shrink-0">
                                                <button 
                                                    type="button" 
                                                    class="btn btn-warning"
                                                    data-bs-toggle="modal" data-bs-target=".createpart"
                                                   >
                                                    modifier le partenaire
                                                </button>
                                            </div>
                                        </div>
                                         <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div>
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0" style="font-size:22px; text-align: left;">
                                                    <tbody>
                                                        <tr  >
                                                    <th>Code</th>
                                                    <td>{{ partenaire.CodePartenaire }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Nom du partenaire</td>
                                                    <td>{{ partenaire.NomPartenaire }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Telephone</td>
                                                    <td>{{ partenaire.Telephone }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>NIU</td>
                                                    <td>{{ partenaire.NiuPartenaire }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Email</td>
                                                    <td>{{ partenaire.Email }}</td>
                                                    </tr> 
                                                    <tr>
                                                    <td>Adresse</td>
                                                    <td>{{ partenaire.AdressePartenaire }}</td>
                                                    </tr>                                                 
                                                    </tbody>
                                                </table>
                                            </div>
                                            </div>
                                        
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                                <div class="col-xl-4">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">
                                                <button v-if="statusLabel== 'Actif'" class="btn btn-success w-100 m-2">État du compte : {{ statusLabel }}</button>
                                                <button v-if="statusLabel== 'Suspendu'" class="btn btn-danger w-100 m-2">État du compte : {{ statusLabel }}</button>
                                            </h4>
                                        </div>
                                        <div class="card-body">
                                            
                                            <div> 
                                                <form v-on:submit.prevent="toggleAccountStatus(partenaire.id)"> 
                                                <button class="btn btn-success w-100 m-2">
                                                 {{ actionLabel }}
                                                </button>
                                                </form> <!-- <input type="text" v-model="assure.id" ref="assureId"> -->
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

<div class="modal fade createpart" tabindex="-1" aria-labelledby="createpart" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header p-3 bg-soft-info">
            <h5 class="modal-title" id="createpart">
            MODIFICATION PARTENAIRE</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
                <div class="modal-body">
                          <div v-if="errors">
                              <div v-for="(v, k) in errors" :key="k" class="text-red rounded font-bold">
                                  <p v-for="error in v" :key="error" class="text-sm">
                                      {{ error }}
                                  </p>
                              </div>
                          </div>
                       
                        <div>
                        <form v-on:submit.prevent="savePartenaire">
                     
                          <div class="mt-6">
                                <div class="mb-3">
                                <label for="nom" class="form-label">NOM: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NomPartenaire"
                                    placeholder="Nom de votre nom et structure"
                                    v-model="partenaire.NomPartenaire">
                                </div>
                                <div class="mb-3">
                                <label for="Telephone" class="form-label">Telephone: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Telephone"
                                    placeholder="Numéro de téléphone" 
                                    v-model="partenaire.Telephone" required>
                                </div>
                                <div class="mb-3">
                                <label for="Mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Mobile"
                                    placeholder="Numéro de téléphone portable"
                                    v-model="partenaire.Mobile" required>
                                </div>
                                <div class="mb-3">
                                <label for="useremail" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="useremail"
                                    placeholder="Enter email address"
                                    v-model="partenaire.Email" required>
                                </div>
                                <div class="mb-3">
                                <label for="type" class="form-label">Type de partenaire <span class="text-danger">*</span></label>
                                    <select name="type_partenaire_id"
                                    class="form-control" v-model="partenaire.type_partenaire_id">
                                    <option value="">Choisir le type de partenaire</option>
                                    <option v-for="row in typepartenaires" :key="row.id" :value="row.id">{{ row.Description }}</option>
                                    </select>
                                </div>      
                                 <div v-if="partenaire.type_partenaire_id == 4" class="mb-3">
                                <label for="type" class="form-label">Compagnie d'assurance rattachée <span class="text-danger">*</span></label>
                                    <select name="type_partenaire_id"
                                    class="form-control" v-model="partenaire.assurance">
                                    <option value="">Choisir la compagnie d'assurance</option>
                                    <option v-for="row in listpart" :key="row.id" :value="row.id">{{ row.NomPartenaire }}</option>
                                    </select>
                                </div>      
                          </div>
                     
                       
                         <div class="p-2 mt-1"><button class="btn w-100 btn-warning" type="submit"><h5>Modifier</h5></button></div>
                      </form>
                    </div>    
                </div>
            </div>
   
    </div> 
</div> 
                                                          
</template>
<script setup>
import { reactive, onMounted, ref } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import Pagination from 'vue-pagination-2'
//import Notification from "../../components/layouts/Notification.vue";
import Footer from "../../components/layouts/Footer.vue"
import usePartenaires from '../../composables/partenaires'
//import nombreEnLettres from 'nombre-en-lettres';



const step = ref(1);

const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
onMounted(() =>getPartenaire(props.id))

const { errors, loading, listpart, partenaire, getPartenaire, typepartenaires, ListPartenaires, getTypepartenaires, updatePartenaire, status, toggleAccountStatus, statusLabel, actionLabel } = usePartenaires()
onMounted(ListPartenaires)
//onMounted(getPartenaire)
onMounted(getTypepartenaires)
const savePartenaire = async () => {
     await updatePartenaire(props.id);
 }


 const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
 }


 const togglePartenaireStatut = () => {
      if (partenaire.statut === 'Actif') {
        // désactiver le partenaire
        partenaire.statut = 'Inactif';
        partenaire.statut_id = 2;
      } else {
        // activer le partenaire
        partenaire.statut = 'Actif';
        partenaire.statut_id = 1;
      }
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
