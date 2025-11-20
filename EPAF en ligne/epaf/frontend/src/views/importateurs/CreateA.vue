<template>
    
   <div>
     <button 
    type="button" class="btn btn-info"
    data-bs-toggle="modal" data-bs-target=".ass">
    Nouveau assuré
    </button>
    <div class="modal fade ass" tabindex="-1" aria-labelledby="ass" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header p-3 bg-soft-info">
                <h5 class="modal-title" id="ass">CREATION DU NOUVEAU ASSURE</h5>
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
                            <form v-on:submit.prevent="saveAssure">
                        
                            <div class="row mt-6">
                                <div class="col-xl-6 mb-3">
                                    <label for="type" class="form-label">Type Assuré <span class="text-danger">*</span></label>
                                        <select name="Type" class="form-control" v-model="form.Type">
                                        <option value="">Choisir Type d'assuré</option>
                                        <option value="IMEX">Personne Physique</option>
                                        <option value="TRAN">Transitaire</option>
                                        <option value="IMEX">Importateur/Exportateur</option>
                                        </select>
                                    </div>  
                                     <div class="col-xl-6 mb-3">
                                    <label for="Telephone" class="form-label">Ville: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Telephone"
                                        placeholder="La ville de l'impotateur" 
                                        v-model="form.Ville" required>
                                    </div>
                                    <div class="mb-3">
                                    <label for="nom" class="form-label">NOM: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="NomPartenaire"
                                        placeholder="Nom de l'importateur'"
                                        v-model="form.Nom">
                                    </div>
                                    <div class="mb-3">
                                    <label for="nom" class="form-label">Raison Sociale: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="NomPartenaire"
                                        placeholder="Raison Sociale de la structure"
                                        v-model="form.RaisonSociale">
                                    </div>
                                    <div class="col-xl-6 mb-3">
                                    <label for="Mobile" class="form-label">NIU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="NiuPartenaire"
                                        placeholder="NIU de l'importateur"
                                        v-model="form.NIU" required>
                                    </div>
                                    <div class="col-xl-6 mb-3">
                                    <label for="Telephone" class="form-label">RCCM: <span class="text-danger"></span></label>
                                    <input type="text" class="form-control" id="Telephone"
                                        placeholder="LE RCCM" 
                                        v-model="form.NoRC">
                                    </div>
                                    <div class="col-xl-6 mb-3">
                                    <label for="Telephone" class="form-label">Telephone: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Telephone"
                                        placeholder="Numéro de téléphone" 
                                        v-model="form.Telephone" required>
                                    </div>
                                    <div class="col-xl-6 mb-3">
                                    <label for="Telephone" class="form-label">Mobile: <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Telephone"
                                        placeholder="Numéro de téléphone" 
                                        v-model="form.Mobile" required>
                                    </div>                        
                                    <div class="col-xl-6 mb-3">
                                    <label for="useremail" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="useremail"
                                        placeholder="Adresse Email de l'assuré"
                                        v-model="form.Email" required>
                                    </div>
                                    <div class="col-xl-6 mb-3">
                                    <label for="type" class="form-label">Departement <span class="text-danger">*</span></label>
                                        <select name="type_partenaire_id"
                                        class="form-control" v-model="form.departement_id">
                                        <option value="">Choisir le dpartement</option>
                                        <option v-for="row in departements" :key="row.id" :value="row.id">{{ row.NomDepartement }}</option>
                                        </select>
                                    </div> 
                                    <div class="mb-3">
                                    <label for="Mobile" class="form-label">Adresse<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="Adresse"
                                        placeholder="Adresse de la Direction du partenaire..."
                                        v-model="form.Adresse" required>
                                    </div>
                                    
                                          
                            </div>
                            <div class="p-2 mt-1"><button class="btn w-100 btn-success" type="submit">Enregistrer</button></div>
                        </form>
                        </div>
                </div>
            </div>
        </div> 
    </div> 
   </div>
</template>

<script setup>
import { reactive, onMounted, ref, watch } from 'vue'
import useAssures from '../../composables/assures'

const form = reactive({
        Nom:'',
        NIU:'',
        Email: '',
        Mobile:'',
        Type:'',
        Telephone:'',
        Adresse: '',
        Ville:'',
        NoRC: '',
        departement_id:'',
})

const { errors, departements, getDepartements, storeAssure, getAssures } = useAssures()
onMounted(getDepartements)

const saveAssure = async () => {
    await storeAssure({ ...form });

    getAssures();
    resetForm();

} 

const resetForm = () => {
  // Set all form fields to their initial empty values
  form.Nom = '';
  form.NIU = '';
  form.Email = '';
  form.Mobile = '';
  form.Type = '';
  form.Telephone = '';
  form.Adresse = '';
  form.Ville = '';
  form.NoRC = '';
  form.departement_id = '';
}
 
</script>