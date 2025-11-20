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
                            <div class="row" v-for="(donn, index) in organe" :key="index">
                                <div class="col-xl-4">
                                    <div class="card" ref="elementToConvert" id="elementToConvert">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1"><button class="btn w-100 mb-1 btn-success"
                                                    type="button" data-bs-toggle="modal" 
                                                    data-bs-target=".Setlogo">
                                                    Télécharer le Logo
                                                </button></h4>
                                            <div class="flex-shrink-0">
                                               
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div></div>
                                           <img v-bind:src="donn.LogoPath" :width="350" alt="Product Image" class="round">
                                        </div>
                                    </div> <!-- .card-->
                                </div> <!-- .col-->
                                <div class="col-xl-8">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Mon organisation</h4>
                                            <div class="flex-shrink-0">
                                                <!-- <button type="button" class="btn btn-soft-info btn-sm shadow-none">
                                                    <i class="ri-file-list-3-line align-middle"></i> Action
                                                </button> -->
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div>
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0" style="font-size:22px; text-align: left;">
                                                    <tbody>
                                                        <tr  >
                                                    <th>Code Partenaire</th>
                                                    <td>{{ donn.CodePartenaire }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Nom du partenaire</td>
                                                    <td>{{ donn.NomPartenaire }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Telephone</td>
                                                    <td>{{ donn.Telephone }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Mobile</td>
                                                    <td>{{ donn.Mobile }}</td>
                                                    </tr>
                                                    <tr>
                                                    <td>Email</td>
                                                    <td>{{ donn.Email }}</td>
                                                    </tr>                                                 
                                                    </tbody>
                                                </table>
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
         <Footer/>
    </div>
</div>
<div class="modal fade Setlogo" tabindex="-1" aria-labelledby="Setlogo" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="Setlogo">Télécharger le logo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">                       
                        <form @submit.prevent="submitForm">
                            <div class="col-xl-12 mb-3">
                                <label for="logo">Logo de votre structure:</label>
                                <input type="file" class="form-control" id="logo" @change="onLogoChange" />
                            </div>                
                            <button class="btn w-100 mb-1 btn-success" type="submit">Enregistrer</button>
                        </form>
                        </div>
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
import Footer from "../../components/layouts/Footer.vue"
import useOrganisations from '../../composables/organisations'

const logo = ref(null);
const organisationId = ref('');

    function onLogoChange(event) {
       logo.value = event.target.files[0];
    }

    async function submitForm() {
      const formData = new FormData();
      formData.append('logo', logo.value);
      formData.append('organisationId', organisationId.value);
      await saveData(formData);
}
    
const { errors, organe, loading, saveData, partenaires, getPartenaires, getOrgane } = useOrganisations()
onMounted(getOrgane);

</script>
