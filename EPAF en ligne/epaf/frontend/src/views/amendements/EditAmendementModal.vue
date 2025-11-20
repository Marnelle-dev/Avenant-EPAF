<template>
  <div class="modal fade" :class="{ show: isVisible }" :style="{ display: isVisible ? 'block' : 'none' }" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="ri-edit-line me-2"></i>
            Modifier l'amendement {{ amendement?.NoAmendement }}
          </h5>
          <button type="button" class="btn-close" @click="closeModal"></button>
        </div>
        
        <div class="modal-body">
          <div v-if="loading" class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">Chargement de l'amendement...</p>
          </div>
          
          <form v-else @submit.prevent="submitForm">
            <div class="row">
              <!-- Informations du contrat (lecture seule) -->
              <div class="col-md-6">
                <h6 class="mb-3 text-muted">Informations du contrat</h6>
                
                <div class="mb-3">
                  <label class="form-label fw-bold">Numéro de police</label>
                  <input type="text" class="form-control-plaintext" :value="amendement?.NoPolice" readonly />
                </div>
                
                <div class="mb-3">
                  <label class="form-label fw-bold">Assuré</label>
                  <input type="text" class="form-control-plaintext" :value="amendement?.NomAssure" readonly />
                </div>
              </div>
              
              <!-- Informations de l'amendement -->
              <div class="col-md-6">
                <h6 class="mb-3 text-primary">Modifications à apporter</h6>
                
                <div class="mb-3">
                  <label class="form-label">Motif de l'amendement *</label>
                  <textarea 
                    v-model="form.motif" 
                    rows="3"
                    placeholder="Décrivez le motif de l'amendement"
                    :class="['form-control', { 'is-invalid': errors.motif }]"
                    required
                  ></textarea>
                  <div class="invalid-feedback" v-if="errors.motif">
                    {{ errors.motif[0] }}
                  </div>
                </div>
              </div>
            </div>
            
            <hr class="my-4">
            
            <!-- Détails de la marchandise -->
            <h6 class="mb-3 text-primary">Détails de la marchandise</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Désignation</label>
                  <input 
                    type="text" 
                    v-model="form.Designation" 
                    class="form-control"
                    placeholder="Désignation de la marchandise"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Nature</label>
                  <input 
                    type="text" 
                    v-model="form.Nature" 
                    class="form-control"
                    placeholder="Nature de la marchandise"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Conditionnement</label>
                  <input 
                    type="text" 
                    v-model="form.Conditionnement" 
                    class="form-control"
                    placeholder="Type de conditionnement"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Description du conditionnement</label>
                  <textarea 
                    v-model="form.DescriptionConditionnement" 
                    rows="2"
                    class="form-control"
                    placeholder="Description détaillée du conditionnement"
                  ></textarea>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Valeur en devise</label>
                  <input 
                    type="number" 
                    v-model="form.ValeurDevise" 
                    class="form-control"
                    placeholder="0.00"
                    step="0.01"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Unité</label>
                  <select v-model="form.Unite" class="form-select">
                    <option value="XAF">XAF (Franc CFA)</option>
                    <option value="USD">USD (Dollar US)</option>
                    <option value="EUR">EUR (Euro)</option>
                  </select>
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Poids (kg)</label>
                  <input 
                    type="number" 
                    v-model="form.poids" 
                    class="form-control"
                    placeholder="0.00"
                    step="0.01"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Marque</label>
                  <input 
                    type="text" 
                    v-model="form.Marque" 
                    class="form-control"
                    placeholder="Marque de la marchandise"
                  />
                </div>
              </div>
            </div>
            
            <hr class="my-4">
            
            <!-- Garantie et dates -->
            <div class="row">
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Garantie</label>
                  <select v-model="form.garantie_id" class="form-select">
                    <option value="">Sélectionner une garantie</option>
                    <option v-for="garantie in garanties" :key="garantie.id" :value="garantie.id">
                      {{ garantie.NomGarantie }}
                    </option>
                  </select>
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Partenaire</label>
                  <select v-model="form.partenaire_id" class="form-select">
                    <option value="">Sélectionner un partenaire</option>
                    <option v-for="partenaire in partenaires" :key="partenaire.id" :value="partenaire.id">
                      {{ partenaire.NomPartenaire }}
                    </option>
                  </select>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label">Date de début</label>
                  <input 
                    type="date" 
                    v-model="form.DateDebut" 
                    class="form-control"
                  />
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Date de fin</label>
                  <input 
                    type="date" 
                    v-model="form.DateFin" 
                    class="form-control"
                  />
                </div>
              </div>
            </div>
          </form>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" @click="closeModal">
            <i class="ri-close-line me-1"></i>
            Annuler
          </button>
          <button type="button" class="btn btn-primary" @click="submitForm" :disabled="submitting">
            <span v-if="submitting" class="spinner-border spinner-border-sm me-1"></span>
            <i v-else class="ri-save-line me-1"></i>
            {{ submitting ? 'Enregistrement...' : 'Enregistrer les modifications' }}
          </button>
        </div>
      </div>
    </div>
    
    <!-- Overlay pour fermer le modal en cliquant à l'extérieur -->
    <div class="modal-backdrop fade show" v-if="isVisible" @click="closeModal"></div>

    <!-- Dialogues de confirmation -->
    <ConfirmDialog
        :is-visible="showValidationError"
        type="warning"
        title="Erreur de validation"
        message="Cet amendement ne peut plus être modifié. Seuls les amendements en statut 'ÉLABORÉ' peuvent être modifiés."
        confirm-text="OK"
        :show-cancel="false"
        @confirm="showValidationError = false"
        @close="showValidationError = false"
    />

    <ConfirmDialog
        :is-visible="showPermissionError"
        type="danger"
        title="Permission refusée"
        message="Vous ne pouvez modifier que vos propres amendements."
        confirm-text="OK"
        :show-cancel="false"
        @confirm="showPermissionError = false"
        @close="showPermissionError = false"
    />

    <ConfirmDialog
        :is-visible="showSuccessDialog"
        type="success"
        title="Succès !"
        message="Amendement modifié avec succès !"
        confirm-text="OK"
        :show-cancel="false"
        @confirm="showSuccessDialog = false"
        @close="showSuccessDialog = false"
    />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch } from 'vue'
import useGaranties from '../../composables/garanties'
import usePartenaires from '../../composables/partenaires'
import useAmendements from '../../composables/amendements'
import { UserStore } from '../../store/UserStore'
import ConfirmDialog from '../../components/ConfirmDialog.vue'
import { useToast } from 'vue-toastification'

const toast = useToast()

// Props
const props = defineProps({
  isVisible: {
    type: Boolean,
    default: false
  },
  amendementId: {
    type: [String, Number],
    default: null
  }
})

// Emits
const emit = defineEmits(['close', 'updated'])

// Store et composables
const store = UserStore()
const { garanties, getGaranties } = useGaranties()
const { partenaires, getPartenaires } = usePartenaires()
const { amendement: amendementFromStore, getAmendement: getAmendementAction, updateAmendement: updateAmendementAction } = useAmendements()

// État local
const loading = ref(false)
const submitting = ref(false)
const amendement = ref(null)
const errors = ref({})

// Variables pour les dialogues de confirmation
const showValidationError = ref(false)
const showPermissionError = ref(false)
const showSuccessDialog = ref(false)

// Formulaire
const form = reactive({
  motif: '',
  Designation: '',
  Nature: '',
  Conditionnement: '',
  DescriptionConditionnement: '',
  ValeurDevise: '',
  Unite: 'XAF',
  poids: '',
  Marque: '',
  garantie_id: '',
  partenaire_id: '',
  DateDebut: '',
  DateFin: ''
})

// Charger les données de base
onMounted(async () => {
  await Promise.all([
    getGaranties(),
    getPartenaires()
  ])
})

// Surveiller l'ouverture du modal pour charger l'amendement
watch(() => props.isVisible, async (newValue) => {
  if (newValue && props.amendementId) {
    await loadAmendement()
  }
})

// Charger l'amendement
const loadAmendement = async () => {
  if (!props.amendementId) return
  
  loading.value = true
  try {
    console.log('🔍 Début du chargement de l\'amendement:', props.amendementId)
    console.log('🔍 Store utilisateur actuel:', store.user)
    
    // Utiliser le composable useAmendements pour charger l'amendement
    await getAmendementAction(props.amendementId)
    
    // L'amendement est maintenant disponible dans amendementFromStore.value
    if (amendementFromStore.value) {
      amendement.value = amendementFromStore.value
      console.log('🔍 Amendement chargé depuis le store:', amendement.value)
      
      // Vérification de sécurité : l'utilisateur peut-il modifier cet amendement ?
      // Règles du backend :
      // 1. Team 7 (Transitaire) : accès complet
      // 2. Team 8+ (Assurés) : peuvent modifier leurs amendements
      // 3. L'amendement doit être en statut ÉLABORÉ (18)
      
      if (amendement.value.statut_id !== 18) {
        console.log('🔍 Amendement pas en statut ÉLABORÉ, modification impossible');
        showPermissionError.value = true;
        return;
      }
      
      const userTeamId = store.user?.team_id;
      const canModify = userTeamId === 7 || userTeamId >= 8;
      
      if (!canModify) {
        console.log('🔍 Utilisateur pas autorisé à modifier des amendements');
        showPermissionError.value = true;
        return;
      }
      
      // Vérifier que l'utilisateur est le créateur de l'amendement (sauf pour team 7)
      if (userTeamId !== 7) {
        const currentUserId = store.user?.id;
        const amendementUserIdNumber = Number(amendement.value.user_id);
        
        console.log('🔍 Comparaison des IDs (avec conversion):', {
          currentUserId: currentUserId,
          currentUserIdNumber: currentUserId,
          amendementUserId: amendement.value.user_id,
          amendementUserIdType: typeof amendement.value.user_id
        });
        
        if (currentUserId !== amendementUserIdNumber) {
          console.log('🔍 Utilisateur pas créateur de l\'amendement');
          showPermissionError.value = true;
          return;
        }
      }
      
      // Pré-remplir le formulaire avec les données de l'amendement
      console.log('🔍 Données de l\'amendement à charger:', amendement.value)
      console.log('🔍 Formulaire avant remplissage:', form)
      
      // Remplir chaque champ du formulaire
      form.motif = amendement.value.motif || ''
      form.Designation = amendement.value.Designation || ''
      form.Nature = amendement.value.Nature || ''
      form.Conditionnement = amendement.value.Conditionnement || ''
      form.DescriptionConditionnement = amendement.value.DescriptionConditionnement || ''
      form.ValeurDevise = amendement.value.ValeurDevise || ''
      form.Unite = amendement.value.Unite || 'XAF'
      form.poids = amendement.value.poids || ''
      form.Marque = amendement.value.Marque || ''
      form.garantie_id = amendement.value.garantie_id || ''
      form.partenaire_id = amendement.value.partenaire_id || ''
      
      // Convertir les dates pour les inputs HTML5
      if (amendement.value.DateDebut) {
        form.DateDebut = formatDateForInput(amendement.value.DateDebut)
      }
      if (amendement.value.DateFin) {
        form.DateFin = formatDateForInput(amendement.value.DateFin)
      }
      
      console.log('🔍 Formulaire après remplissage:', form)
      
    } else {
      console.error('Erreur lors du chargement de l\'amendement')
      toast.error('Erreur lors du chargement de l\'amendement')
    }
  } catch (error) {
    console.error('Erreur lors du chargement:', error)
    alert('Erreur lors du chargement de l\'amendement')
  } finally {
    loading.value = false
  }
}

// Formater la date pour l'input HTML5
const formatDateForInput = (dateString) => {
  if (!dateString) return ''
  
  if (typeof dateString === 'string') {
    if (dateString.includes('T')) {
      return dateString.split('T')[0]
    } else if (dateString.includes(' ')) {
      return dateString.split(' ')[0]
    }
    return dateString
  }
  
  if (dateString instanceof Date) {
    return dateString.toISOString().split('T')[0]
  }
  
  return ''
}

// Soumettre le formulaire
const submitForm = async () => {
  if (!form.motif.trim()) {
    showValidationError.value = true;
    return
  }
  
  // Vérification de sécurité supplémentaire
  if (amendement.value && amendement.value.statut_id !== 18) {
    showValidationError.value = true;
    return
  }
  
  // Vérification de sécurité : l'utilisateur peut-il modifier cet amendement ?
  const userTeamId = store.user?.team_id;
  const canModify = userTeamId === 7 || userTeamId >= 8;
  
  if (!canModify) {
    console.log('🔍 Utilisateur pas autorisé à modifier des amendements');
    showPermissionError.value = true;
    return;
  }
  
  // Vérifier que l'utilisateur est le créateur de l'amendement (sauf pour team 7)
  if (userTeamId !== 7) {
    const currentUserId = store.user?.id;
    const amendementUserIdNumber = Number(amendement.value.user_id);
    
    console.log('🔍 Comparaison des IDs dans submitForm (avec conversion):', {
      currentUserId: currentUserId,
      amendementUserId: amendement.value.user_id,
      amendementUserIdNumber: amendementUserIdNumber
    });
    
    if (currentUserId !== amendementUserIdNumber) {
      console.log('🔍 Utilisateur pas créateur de l\'amendement dans submitForm');
      showPermissionError.value = true;
      return;
    }
  }
  
  submitting.value = true
  try {
    // Utiliser le composable useAmendements pour la mise à jour
    await updateAmendementAction(props.amendementId, form)
    showSuccessDialog.value = true
    emit('updated')
    closeModal()
  } catch (error) {
    console.error('Erreur lors de la soumission:', error)
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors || {}
      showValidationError.value = true
    } else {
      showValidationError.value = true
    }
  } finally {
    submitting.value = false
  }
}

// Fermer le modal
const closeModal = () => {
  emit('close')
  // Réinitialiser le formulaire
  Object.keys(form).forEach(key => {
    form[key] = ''
  })
  form.Unite = 'XAF'
  errors.value = {}
  amendement.value = null
}
</script>

<style scoped>
.modal {
  background-color: rgba(0, 0, 0, 0.5);
}

.modal-backdrop {
  z-index: 1040;
}

.modal-dialog {
  z-index: 1050;
}

.form-control-plaintext {
  background-color: #f8f9fa;
  border: 1px solid #dee2e6;
  padding: 0.375rem 0.75rem;
  border-radius: 0.375rem;
}
</style> 