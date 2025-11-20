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
                            <div v-if="assure" class="row">
                                <div class="col-xl-8">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Statut de: {{ assure.AssureNom }}    
                                                <button v-if="statusLabel== 'Actif'"  type="button" class="btn btn-success btn-sm shadow-none p-1">
                                                    <i class="ri-file-list-3-line align-middle"></i>{{ statusLabel }}
                                                </button>
                                                <button v-if="statusLabel== 'Suspendu'" type="button" class="btn btn-danger btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i>{{ statusLabel }}
                                                </button>  
                                            </h4>
                                            <div class="flex-shrink-0">
                                                <button type="button" class="btn btn-warning btn-sm shadow-none"
                                                data-bs-toggle="modal" data-bs-target=".createpart">
                                                    <i class="ri-file-list-3-line align-middle"></i> Modifier
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0" style="font-size:22px; text-align: left;">
                                                    <tbody>
                                                    <tr>
                                                    <th>Code</th>
                                                    <td>{{ assure.Code }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Nom</td>
                                                    <td>{{ assure.Nom }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>RCCM</td>
                                                    <td>{{ assure.NoRC }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>NIU</td>
                                                    <td>{{ assure.NIU }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Mobile</td>
                                                    <td>{{ assure.Mobile }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Téléphone</td>
                                                    <td>{{ assure.Telephone }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Mail</td>
                                                    <td>{{ assure.Mail }}</td>
                                                    </tr>
                                                     <tr>
                                                    <td>Ville</td>
                                                    <td>{{ assure.Ville }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Adresse</td>
                                                    <td>{{ assure.Adresse }}</td>
                                                    </tr> 

                                                    <tr>
                                                    <td>Statut</td>
                                                    <td>{{ assure.nomstatut }}</td>
                                                    </tr>                                                 
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>       
                                </div>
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
                                                <form v-on:submit.prevent="toggleAccountStatus(assure.id)"> 
                                                <button class="btn btn-success w-100 m-2">
                                                 {{ actionLabel }}
                                                </button>
                                                </form> <!-- <input type="text" v-model="assure.id" ref="assureId"> -->
                                            </div>
                                       
                                        </div>
                                    </div>       
                                </div>
                             </div> 
                        </div> 
                    </div> 
                </div> 
            </div>
        </div>
    </div>
    <Footer/>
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
                              <div v-for="(v, k) in errors" :key="k" style="red;">
                                  <p v-for="error in v" :key="error" class="text-sm">
                                      {{ error }}
                                  </p>
                              </div>
                          </div>
                       
                        <div>
                        <form v-on:submit.prevent="saveAssure">
                     
                          <div class="mt-6">
                                <div class="mb-3">
                                <label for="nom" class="form-label">NOM: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NomPartenaire"
                                    placeholder="Nom de votre nom et structure"
                                    v-model="assure.AssureNom">
                                </div>
                                <div class="mb-3">
                                <label for="Telephone" class="form-label">Telephone: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Telephone"
                                    placeholder="Numéro de téléphone" 
                                    v-model="assure.Telephone" required>
                                </div>
                                <div class="mb-3">
                                <label for="Mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Mobile"
                                    placeholder="Numéro de téléphone portable"
                                    v-model="assure.Mobile" required>
                                </div>
                                <div class="mb-3">
                                <label for="useremail" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="useremail"
                                    placeholder="Enter email address"
                                    v-model="assure.AssureMail" required>
                                </div>
                                <div class="mb-3">
                                <label for="type" class="form-label">Type de partenaire <span class="text-danger">*</span></label>
                                    <!-- <select name="type_partenaire_id"
                                    class="form-control" v-model="assure.type_partenaire_id">
                                    <option value="">Choisir le type de partenaire</option>
                                    <option v-for="row in typepartenaires" :key="row.id" :value="row.id">{{ row.Description }}</option>
                                    </select> -->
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
import { reactive, onMounted, ref, computed } from 'vue'
import Theloader from "../../components/Theloader.vue";
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Pagination from 'vue-pagination-2'
import Footer from "../../components/layouts/Footer.vue"
import useAssures from '../../composables/assures'



const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
onMounted(() =>getAssure(props.id))
const { assure, getAssure, status, toggleAccountStatus, statusLabel, actionLabel } = useAssures()

const saveAssure = async () => {
    await updateAssure(props.id); 
}

</script>
