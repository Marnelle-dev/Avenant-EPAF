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
                                            <h4 class="card-title mb-0 flex-grow-1">Détail de l'amendement</h4>
                                            <div class="flex-shrink-0 d-flex gap-2">
                                                <router-link :to="{name:'Amendement'}" class="btn btn-warning btn-sm">
                                                    <i class="ri-arrow-left-line align-middle me-1"></i>
                                                    Retour
                                                </router-link>
                                                <button v-if="canEdit" @click="showEditModal = true" class="btn btn-warning btn-sm">
                                                    <i class="ri-edit-line align-middle me-1"></i>
                                                    Modifier
                                                </button>
                                                <button v-if="canSubmit" @click="soumettreAmendement" class="btn btn-success btn-sm" :disabled="submitting">
                                                    <span v-if="submitting" class="spinner-border spinner-border-sm me-1"></span>
                                                    <i v-else class="ri-send-plane-line me-1"></i>
                                                    {{ submitting ? 'Soumission...' : 'Soumettre' }}
                                                </button>
                                                <button v-if="canValidate" @click="validerAmendement" class="btn btn-success btn-sm">
                                                    <i class="ri-check-line align-middle me-1"></i>
                                                    Valider
                                                </button>
                                                                                                 <button v-if="canReject" @click="showRejectModal = true" class="btn btn-danger btn-sm">
                                                     <i class="ri-close-line align-middle me-1"></i>
                                                     Rejeter
                                                 </button>
                                                 <router-link v-if="canDownload" :to="{name: 'amendements.avis', params: {id: route.params.id}}" class="btn btn-info btn-sm">
                                                     <i class="ri-file-pdf-line align-middle me-1"></i>
                                                     Voir l'avis d'amendement
                                                 </router-link>

                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <Theloader v-if="loading"></Theloader>
                                            <div v-else-if="amendement">
                                                <div class="row g-3">
                                                    <div class="col-lg-6">
                                                        <div class="d-flex flex-column gap-3 h-100">
                                                            <div class="card border border-primary">
                                                                <div class="card-header bg-primary text-white">
                                                                    <h5 class="mb-0"><i class="ri-file-text-line me-2"></i>Informations principales</h5>
                                                                </div>
                                                                <div class="card-body">
                                                                    <table class="table table-borderless mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold">N� Police :</td>
                                                                <td>{{ amendement.NoPolice }}</td>
                                                            </tr>
                                                            <tr>
                                                                                <td class="fw-bold">N� Amendement :</td>
                                                                <td>{{ amendement.NoAmendement }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Statut :</td>
                                                                <td>
                                                                    <span class="badge" :class="getStatusBadgeClass(amendement.statut_id)">
                                                                        {{ amendement.nomstatut }}
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                                <td class="fw-bold">Date cr�ation :</td>
                                                                <td>{{ formatDate(amendement.created_at) }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Motif :</td>
                                                                <td>{{ amendement.motif }}</td>
                                                            </tr>
                                                                        </tbody>
                                                        </table>
                                                                </div>
                                                    </div>

                                                            <div class="card border border-success">
                                                                <div class="card-header bg-success text-white">
                                                                    <h5 class="mb-0"><i class="ri-calendar-line me-2"></i>Dates & Garantie</h5>
                                                                </div>
                                                                <div class="card-body">
                                                                    <table class="table table-borderless mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold">Garantie :</td>
                                                                                <td>{{ amendement.garantie?.NomGarantie || 'Non sp�cifi�e' }}</td>
                                                            </tr>
                                                            <tr>
                                                                                <td class="fw-bold">Date d�but :</td>
                                                                                <td>{{ formatDate(amendement.DateDebut) }}</td>
                                                            </tr>
                                                            <tr>
                                                                                <td class="fw-bold">Date fin :</td>
                                                                                <td>{{ formatDate(amendement.DateFin) }}</td>
                                                            </tr>
                                                                        </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="card border border-primary comparison-card">
                                                    <div class="card-header bg-primary bg-gradient text-white">
                                                        <h5 class="mb-0">
                                                            <i class="ri-file-edit-line me-2"></i>
                                                            Modifications apport&eacute;es
                                                            <span v-if="hasModifications" class="badge bg-warning ms-2">
                                                                {{ getModificationCount() }} modification(s)
                                                            </span>
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div v-if="hasModifications" class="table-responsive">
                                                            <table class="table table-hover table-bordered mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th style="width: 25%">Champ modifié</th>
                                                                        <th style="width: 37.5%">Au lieu de</th>
                                                                        <th style="width: 37.5%">Lire</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr v-for="row in comparisonRows" :key="row.key">
                                                                        <td class="fw-bold">{{ row.label }}</td>
                                                                        <td class="text-danger">{{ row.oldDisplay }}</td>
                                                                        <td class="text-success">{{ row.newDisplay }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div v-else class="text-center text-muted py-4">
                                                            <i class="ri-information-line me-2" style="font-size: 2rem;"></i>
                                                            <p class="mb-0">Aucune modification détectée pour cet amendement</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                                        <div class="d-flex flex-column gap-3 h-100">
                                                            <div class="card border border-warning flex-grow-1">
                                                            <div class="card-header bg-warning text-white">
                                                                <h5 class="mb-0"><i class="ri-box-3-line me-2"></i>Informations de la marchandise</h5>
                                                            </div>
                                                            <div class="card-body">
                                                                <table class="table table-borderless mb-0">
                                                                    <tbody>
                                                            <tr>
                                                                <td class="fw-bold">Désignation :</td>
                                                                <td>{{ amendement.Designation }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Nature :</td>
                                                                <td>{{ amendement.Nature }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Conditionnement :</td>
                                                                <td>{{ amendement.Conditionnement }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Marque :</td>
                                                                <td>{{ amendement.Marque }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Valeur :</td>
                                                                <td>{{ amendement.ValeurDevise }} {{ amendement.Unite }}</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Poids :</td>
                                                                <td>{{ amendement.poids }} kg</td>
                                                            </tr>
                                                            <tr>
                                                                <td class="fw-bold">Description conditionnement :</td>
                                                                <td>{{ amendement.DescriptionConditionnement }}</td>
                                                            </tr>
                                                                    </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                            <div v-if="primeAmendement" class="card border border-info">
                                                                <div class="card-header bg-info text-white">
                                                                    <h5 class="mb-0"><i class="ri-money-dollar-circle-line me-2"></i>Informations sur la prime</h5>
                                                                </div>
                                                                <div class="card-body">
                                                                    <table class="table table-borderless mb-0">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="fw-bold">Montant assuré :</td>
                                                                                <td>{{ formatNumber(primeAmendement.Montant) }} XAF</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Taux appliqué :</td>
                                                                                <td>{{ formatTaux(primeAmendement.Taux) }}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Prime nette :</td>
                                                                                <td>{{ formatNumber(primeAmendement.PrimeNette) }} XAF</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Accessoires :</td>
                                                                                <td>{{ formatNumber(primeAmendement.Accessoires) }} XAF</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Taxe :</td>
                                                                                <td>{{ formatNumber(primeAmendement.Taxe) }} XAF</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="fw-bold">Prime totale :</td>
                                                                                <td>{{ formatNumber(primeAmendement.PrimeTotale) }} XAF</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                 <!-- Informations supplémentaires (pleine largeur en bas) -->
                                                 <div class="row" v-if="amendement.rejet_raison || amendement.pdf_path">
                                                     <div class="col-12">
                                                         <div class="card border border-danger">
                                                             <div class="card-header bg-danger text-white">
                                                                 <h5 class="mb-0">
                                                                     <i class="ri-alert-line me-2"></i>
                                                                     Informations supplémentaires
                                                                 </h5>
                                                             </div>
                                                             <div class="card-body">
                                                                 <table class="table table-borderless mb-0">
                                                                     <tbody>
                                                            <tr v-if="amendement.rejet_raison">
                                                                <td class="fw-bold">Raison du rejet :</td>
                                                                <td class="text-danger">{{ amendement.rejet_raison }}</td>
                                                            </tr>
                                                            <tr v-if="amendement.pdf_path">
                                                                <td class="fw-bold">Document :</td>
                                                                <td>
                                                                    <a :href="amendement.pdf_path" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                        <i class="ri-file-pdf-line me-1"></i>
                                                                        Voir le PDF
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                                     </tbody>
                                                        </table>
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
                    </div>
                </div>
            </div>
        </div>
    </div>

     <!-- Modal de rejet (personnalisé avec formulaire) -->
     <div v-if="showRejectModal" class="confirm-dialog-overlay" @click="closeRejectModal">
         <div class="confirm-dialog danger" @click.stop>
             <div class="confirm-icon">
                 <i class="ri-error-warning-line"></i>
                </div>
             <h4 class="confirm-title">Rejeter l'amendement</h4>
             <div class="confirm-message" style="text-align: left;">
                 <label class="form-label fw-bold">Raison du rejet *</label>
                        <textarea 
                            class="form-control" 
                            v-model="rejectReason" 
                     rows="4"
                     placeholder="Indiquez la raison du rejet (minimum 10 caractères)"
                     minlength="10"
                        ></textarea>
                 <small class="text-muted">Cette raison sera visible par le créateur de l'amendement</small>
                    </div>
             <div class="confirm-actions">
                 <button 
                     type="button" 
                     class="btn btn-secondary confirm-btn"
                     @click="closeRejectModal"
                     :disabled="submittingReject"
                 >
                     <i class="ri-close-line me-1"></i>
                     Annuler
                 </button>
                 <button 
                     type="button" 
                     class="btn btn-danger confirm-btn"
                     @click="rejeterAmendement"
                     :disabled="!rejectReason || rejectReason.length < 10 || submittingReject"
                 >
                     <span v-if="submittingReject" class="spinner-border spinner-border-sm me-1"></span>
                     <i v-else class="ri-close-circle-line me-1"></i>
                     {{ submittingReject ? 'Rejet en cours...' : 'Confirmer le rejet' }}
                    </button>
            </div>
        </div>
    </div>

    <Footer/>
    
    <!-- Modal de modification -->
    <EditAmendementModal 
        :is-visible="showEditModal"
        :amendement-id="route.params.id"
        @close="showEditModal = false"
        @updated="handleAmendementUpdated"
    />

    <!-- Dialogues de confirmation -->
    <ConfirmDialog
        :is-visible="showSubmitConfirm"
        type="warning"
        title="Confirmer la soumission"
        message="Êtes-vous sûr de vouloir soumettre cet amendement ? Une fois soumis, vous ne pourrez plus le modifier."
        confirm-text="Soumettre"
        cancel-text="Annuler"
        @confirm="handleSubmitConfirm"
        @close="showSubmitConfirm = false"
    />

    <ConfirmDialog
        :is-visible="showValidateConfirm"
        type="success"
        title="Confirmer la validation"
        message="Êtes-vous sûr de vouloir valider cet amendement ?"
        confirm-text="Valider"
        cancel-text="Annuler"
        @confirm="handleValidateConfirm"
        @close="showValidateConfirm = false"
    />

    <!-- Dialogue de succès -->
    <ConfirmDialog
        :is-visible="showSuccessDialog"
        type="success"
        title="Succès !"
        message="Amendement soumis avec succès !"
        confirm-text="OK"
        :show-cancel="false"
        @confirm="showSuccessDialog = false"
        @close="showSuccessDialog = false"
    />

    <!-- Dialogue d'erreur -->
    <ConfirmDialog
        :is-visible="showErrorDialog"
        type="danger"
        title="Erreur"
        message="Une erreur est survenue lors de la soumission de l'amendement."
        confirm-text="OK"
        :show-cancel="false"
        @confirm="showErrorDialog = false"
        @close="showErrorDialog = false"
    />
</template>

<style scoped>
/* Styles pour la section AVANT/APRÈS */
.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

.text-danger del {
    color: #dc3545 !important;
    text-decoration: line-through;
}

.text-success strong {
    color: #28a745 !important;
    font-weight: 600;
}

.table-light th {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    font-weight: 600;
}

.table-bordered {
    border: 1px solid #dee2e6;
}

.table-bordered td,
.table-bordered th {
    border: 1px solid #dee2e6;
    vertical-align: middle;
}

 .card-header.bg-primary,
 .card-header.bg-primary *,
 .card-header.bg-info,
 .card-header.bg-info *,
 .card-header.bg-success,
 .card-header.bg-success *,
 .card-header.bg-warning,
 .card-header.bg-warning *,
 .card-header.bg-danger,
 .card-header.bg-danger * {
     color: #fff !important;
 }

 .card-header.bg-warning {
     background: linear-gradient(90deg, #f7b731, #f59f00);
 }

 .card-header.bg-info {
     background: linear-gradient(90deg, #17a2b8, #0d6efd);
 }

 .card-header.bg-success {
     background: linear-gradient(90deg, #34c759, #28a745);
 }

 .card-header.bg-primary {
     background: linear-gradient(90deg, #6f42c1, #4f46e5);
 }

 .card-header.bg-danger {
     background: linear-gradient(90deg, #ff3b30, #dc3545);
 }
 
 .summary-stack .card-body .row > [class*="col"] {
    display: flex;
    flex-direction: column;
}

.summary-stack .card-body .card {
    height: 100%;
}

.comparison-card {
    flex-grow: 1;
}

 .summary-card {
     max-width: 480px;
     margin: 0 auto;
}

/* Animation pour les modifications */
@keyframes highlightChange {
    0% { background-color: rgba(255, 193, 7, 0.1); }
    50% { background-color: rgba(255, 193, 7, 0.3); }
    100% { background-color: transparent; }
}

.table-hover tbody tr:hover {
    animation: highlightChange 0.5s ease-in-out;
}

/* Icônes colorées */
.text-primary .ri-exchange-line {
    color: #007bff;
}

.text-danger .ri-close-circle-line {
    color: #dc3545;
}

.text-success .ri-check-circle-line {
    color: #28a745;
}

/* Responsive */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.9rem;
    }
    
    .table th,
    .table td {
        padding: 0.5rem;
    }
}
</style>

<script setup>
import { UserStore } from '../../store/UserStore';
import { onMounted, ref, computed, watch } from 'vue'
import { useRoute } from 'vue-router'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import useAmendements from '../../composables/amendements'
import Footer from "../../components/layouts/Footer.vue"
import EditAmendementModal from "./EditAmendementModal.vue"
import ConfirmDialog from "../../components/ConfirmDialog.vue"
 import { useToast } from 'vue-toastification'

const store = UserStore();
const route = useRoute();
defineProps({
    id: {
        type: [String, Number],
        default: null,
    },
});
const role = computed(() => store.getRole)
 const toast = useToast()

const { 
    errors, 
    amendement, 
    loading,
    getAmendement,
    validerAmendement: validerAmendementAction,
    rejeterAmendement: rejeterAmendementAction,
    soumettreAmendement: soumettreAmendementAction
} = useAmendements()

const showRejectModal = ref(false)
const showEditModal = ref(false)
const rejectReason = ref('')
const submitting = ref(false)
 const submittingReject = ref(false)

// Variables pour les dialogues de confirmation
const showSubmitConfirm = ref(false)
const showValidateConfirm = ref(false)
const showDeleteConfirm = ref(false)

// Variables pour les dialogues de feedback
const showSuccessDialog = ref(false)
const showErrorDialog = ref(false)

onMounted(() => {
    if (route.params.id) {
        getAmendement(route.params.id)
    }
})

const normalizeDateForCompare = (value) => {
    if (!value) {
        return '';
    }
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) {
        return String(value);
    }
    return date.toISOString().split('T')[0];
};

const normalizeNumberForCompare = (value) => {
    if (value === null || value === undefined || value === '') {
        return null;
    }
    const num = Number(value);
    return Number.isNaN(num) ? null : num;
};

const buildSnapshotFromContract = (contract) => {
    if (!contract) {
        return null;
    }

    const marchandise = Array.isArray(contract.marchandises) && contract.marchandises.length > 0
        ? contract.marchandises[0]
        : null;

    return {
        motif: contract.motif ?? 'Modification des données du contrat',
        contrat: {
            partenaire_id: contract.partenaire_id ?? null,
            partenaire_nom: contract.partenaire?.NomPartenaire ?? null,
            garantie_id: contract.garantie_id ?? null,
            garantie_nom: contract.garantie?.NomGarantie ?? null,
            DateDebut: contract.DateDebut ?? null,
            DateFin: contract.DateFin ?? null,
            ValeurAssurance: contract.ValeurAssurance ?? null,
            Unite: contract.Unite ?? contract.Devise ?? 'XAF',
        },
        marchandise: {
            Designation: marchandise?.Designation ?? null,
            Nature: marchandise?.Nature ?? null,
            Conditionnement: marchandise?.Conditionnement ?? null,
            DescriptionConditionnement: marchandise?.DescriptionConditionnement ?? null,
            Marque: marchandise?.Marque ?? null,
            NumeroBL: marchandise?.NumeroBL ?? null,
            poids: marchandise?.poids ?? null,
        },
    };
};

const buildSnapshotFromAmendement = (source) => {
    if (!source) {
        return null;
    }

    const getNested = (obj, path, fallback = null) => {
        try {
            return path.split('.').reduce((acc, key) => (acc && acc[key] !== undefined ? acc[key] : null), obj) ?? fallback;
        } catch (e) {
            return fallback;
        }
    };

    // Lorsque data_apres est déjà structuré depuis l'API
    if (source.contrat && source.marchandise) {
        return {
            motif: source.motif ?? 'Modification des données du contrat',
            contrat: {
                partenaire_id: getNested(source, 'contrat.partenaire_id'),
                partenaire_nom: getNested(source, 'contrat.partenaire_nom'),
                garantie_id: getNested(source, 'contrat.garantie_id'),
                garantie_nom: getNested(source, 'contrat.garantie_nom'),
                DateDebut: getNested(source, 'contrat.DateDebut'),
                DateFin: getNested(source, 'contrat.DateFin'),
                ValeurAssurance: getNested(source, 'contrat.ValeurAssurance'),
                Unite: getNested(source, 'contrat.Unite', 'XAF'),
            },
            marchandise: {
                Designation: getNested(source, 'marchandise.Designation'),
                Nature: getNested(source, 'marchandise.Nature'),
                Conditionnement: getNested(source, 'marchandise.Conditionnement'),
                DescriptionConditionnement: getNested(source, 'marchandise.DescriptionConditionnement'),
                Marque: getNested(source, 'marchandise.Marque'),
                NumeroBL: getNested(source, 'marchandise.NumeroBL'),
                poids: getNested(source, 'marchandise.poids'),
            },
        };
    }

    // Fallback pour les anciens amendements (structure Eloquent)
    return {
        motif: source.motif ?? 'Modification des données du contrat',
        contrat: {
            partenaire_id: source.partenaire_id ?? null,
            partenaire_nom: source.partenaire?.NomPartenaire ?? null,
            garantie_id: source.garantie_id ?? null,
            garantie_nom: source.garantie?.NomGarantie ?? null,
            DateDebut: source.DateDebut ?? null,
            DateFin: source.DateFin ?? null,
            ValeurAssurance: source.ValeurDevise ?? null,
            Unite: source.Unite ?? 'XAF',
        },
        marchandise: {
            Designation: source.Designation ?? null,
            Nature: source.Nature ?? null,
            Conditionnement: source.Conditionnement ?? null,
            DescriptionConditionnement: source.DescriptionConditionnement ?? null,
            Marque: source.Marque ?? null,
            NumeroBL: source.NumeroBL ?? null,
            poids: source.poids ?? null,
        },
    };
};

const snapshotAvant = computed(() => {
    const amend = amendement.value;
    if (!amend) {
        return null;
    }

    if (amend.data_avant && Object.keys(amend.data_avant).length > 0) {
        return buildSnapshotFromAmendement(amend.data_avant);
    }

    if (amend.contrat) {
        return buildSnapshotFromContract(amend.contrat);
    }

    return buildSnapshotFromAmendement(amend);
});

const snapshotApres = computed(() => {
    const amend = amendement.value;
    if (!amend) {
        return null;
    }

    if (amend.data_apres && Object.keys(amend.data_apres).length > 0) {
        return buildSnapshotFromAmendement(amend.data_apres);
    }

    return buildSnapshotFromAmendement(amend);
});

const primeAmendement = computed(() => amendement.value?.prime_amendement ?? null);

const formatTaux = (value) => {
    if (value === null || value === undefined || value === '') {
        return '-';
    }

    const numeric = Number(value);
    if (Number.isNaN(numeric)) {
        return '-';
    }

    return `${(numeric * 100).toFixed(2)} %`;
};

const formatDisplayValue = (value, field, variant, snapshot) => {
    const emptyLabel = field.emptyLabel ?? 'Non spécifiée';

    if (field.type === 'currency') {
        const unitGetter = variant === 'old' ? field.getOldUnit : field.getNewUnit;
        const unit = unitGetter ? (unitGetter(snapshot) || field.unit || 'XAF') : (field.unit || 'XAF');

        if (value === null || value === undefined || value === '') {
            return `${formatNumber(0)} ${unit}`;
        }
        return `${formatNumber(value)} ${unit}`;
    }

    if (field.type === 'weight') {
        const unit = field.unit || 'kg';
        if (value === null || value === undefined || value === '') {
            return `${formatNumber(0)} ${unit}`;
        }
        return `${formatNumber(value)} ${unit}`;
    }

    if (field.type === 'number') {
        if (value === null || value === undefined || value === '') {
            return formatNumber(0);
        }
        return formatNumber(value);
    }

    if (field.type === 'date') {
        if (!value) {
            return emptyLabel;
        }
        return formatDate(value);
    }

    if (field.type === 'string') {
        if (value === null || value === undefined || value === '') {
            return emptyLabel;
        }
        return String(value);
    }

    return String(value ?? '');
};

const valuesAreDifferent = (field, oldVal, newVal) => {
    switch (field.type) {
        case 'currency':
        case 'number':
        case 'weight':
            return normalizeNumberForCompare(oldVal) !== normalizeNumberForCompare(newVal);
        case 'date':
            return normalizeDateForCompare(oldVal) !== normalizeDateForCompare(newVal);
        default:
            // Pour les strings, comparer après trim pour ignorer les espaces en début/fin
            const oldStr = String(oldVal ?? '').trim();
            const newStr = String(newVal ?? '').trim();
            return oldStr !== newStr;
    }
};

const comparisonRows = computed(() => {
    const before = snapshotAvant.value;
    const after = snapshotApres.value;

    if (!before || !after) {
        return [];
    }

    const fields = [
        {
            key: 'motif',
            label: 'Motif',
            type: 'string',
            getOld: (snap) => snap?.motif ?? '',
            getNew: (snap) => snap?.motif ?? ''
        },
        {
            key: 'Designation',
            label: 'Désignation',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.Designation ?? '',
            getNew: (snap) => snap?.marchandise?.Designation ?? ''
        },
        {
            key: 'Nature',
            label: 'Nature',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.Nature ?? '',
            getNew: (snap) => snap?.marchandise?.Nature ?? ''
        },
        {
            key: 'Conditionnement',
            label: 'Conditionnement',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.Conditionnement ?? '',
            getNew: (snap) => snap?.marchandise?.Conditionnement ?? ''
        },
        {
            key: 'DescriptionConditionnement',
            label: 'Description conditionnement',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.DescriptionConditionnement ?? '',
            getNew: (snap) => snap?.marchandise?.DescriptionConditionnement ?? ''
        },
        {
            key: 'Marque',
            label: 'Marque',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.Marque ?? '',
            getNew: (snap) => snap?.marchandise?.Marque ?? ''
        },
        {
            key: 'NumeroBL',
            label: 'Numéro BL',
            type: 'string',
            getOld: (snap) => snap?.marchandise?.NumeroBL ?? '',
            getNew: (snap) => snap?.marchandise?.NumeroBL ?? ''
        },
        {
            key: 'ValeurAssurance',
            label: 'Valeur assurée',
            type: 'currency',
            unit: 'XAF',
            getOld: (snap) => snap?.contrat?.ValeurAssurance,
            getNew: (snap) => snap?.contrat?.ValeurAssurance,
            getOldUnit: (snap) => snap?.contrat?.Unite ?? 'XAF',
            getNewUnit: (snap) => snap?.contrat?.Unite ?? 'XAF'
        },
        {
            key: 'poids',
            label: 'Poids',
            type: 'weight',
            unit: 'kg',
            getOld: (snap) => snap?.marchandise?.poids,
            getNew: (snap) => snap?.marchandise?.poids
        },
        {
            key: 'garantie',
            label: 'Garantie',
            type: 'string',
            emptyLabel: 'Non spécifiée',
            getOld: (snap) => snap?.contrat?.garantie_nom ?? '',
            getNew: (snap) => snap?.contrat?.garantie_nom ?? ''
        },
        {
            key: 'partenaire',
            label: "Compagnie d'assurance",
            type: 'string',
            emptyLabel: 'Non spécifiée',
            getOld: (snap) => snap?.contrat?.partenaire_nom ?? '',
            getNew: (snap) => snap?.contrat?.partenaire_nom ?? ''
        },
        {
            key: 'DateDebut',
            label: 'Date début garantie',
            type: 'date',
            getOld: (snap) => snap?.contrat?.DateDebut ?? null,
            getNew: (snap) => snap?.contrat?.DateDebut ?? null
        },
        {
            key: 'DateFin',
            label: 'Date fin garantie',
            type: 'date',
            getOld: (snap) => snap?.contrat?.DateFin ?? null,
            getNew: (snap) => snap?.contrat?.DateFin ?? null
        }
    ];

    return fields.reduce((rows, field) => {
        const oldVal = field.getOld(before);
        const newVal = field.getNew(after);

        if (valuesAreDifferent(field, oldVal, newVal)) {
            rows.push({
                key: field.key,
                label: field.label,
                oldDisplay: formatDisplayValue(oldVal, field, 'old', before),
                newDisplay: formatDisplayValue(newVal, field, 'new', after)
            });
        }

        return rows;
    }, []);
});

8
 // Computed properties pour les permissions
 const canEdit = computed(() => {
    // L'amendement doit être en statut ÉLABORÉ (18) pour être modifiable
    if (amendement.value?.statut_id !== 18) {
        return false;
    }
    
    // L'utilisateur doit être le créateur de l'amendement
    if (amendement.value?.user_id !== store.user?.id) {
        return false;
    }
    
     // Team 8+ (Assurés) peuvent modifier leurs amendements
     return store.user?.team_id >= 8;
})

const canSubmit = computed(() => {
    // Seuls les amendements ÉLABORÉS (statut_id = 18) peuvent être soumis
    // Par l'utilisateur qui l'a créé (rédacteurs OU validateurs)
    return amendement.value?.statut_id === 18 && 
           amendement.value?.user_id === store.user?.id &&
           (store.user?.team_id === 8 || (store.user?.team_id >= 1 && store.user?.team_id <= 7));
});

const canValidate = computed(() => {
    // Seuls les amendements SOUMIS (statut_id = 19) peuvent être validés
    // Par les validateurs autorisés
    return (store.user?.team_id === 1 || store.user?.team_id === 2 || 
            store.user?.team_id === 3 || store.user?.team_id === 4 || 
            store.user?.team_id === 5 || store.user?.team_id === 6 || 
            store.user?.team_id === 7) && amendement.value?.statut_id === 19;
})

const canReject = computed(() => {
    // Seuls les amendements SOUMIS (statut_id = 19) peuvent être rejetés
    // Par les validateurs autorisés
    return (store.user?.team_id === 1 || store.user?.team_id === 2 || 
            store.user?.team_id === 3 || store.user?.team_id === 4 || 
            store.user?.team_id === 5 || store.user?.team_id === 6 || 
            store.user?.team_id === 7) && amendement.value?.statut_id === 19;
})

const canDownload = computed(() => {
    const amend = amendement.value;
    const user = store.user;

    if (!amend || !user) {
        return false;
    }

    if (amend.statut_id !== 20) {
        return false;
    }

    // Créateur de l'amendement
    if (amend.user_id === user.id) {
        return true;
    }

    // Validateurs / partenaires (teams 1-7)
    if (user.team_id >= 1 && user.team_id <= 7) {
        // Si l'utilisateur est rattaché à un partenaire, vérifier la correspondance
        if (user.partenaire_id) {
            return amend.contrat?.partenaire_id === user.partenaire_id;
        }
        return true;
    }

    // Assurés : peuvent télécharger si appartenant à la même organisation
    if (user.team_id >= 8) {
        if (amend.contrat?.assure_id && user.assure_id) {
            return Number(amend.contrat.assure_id) === Number(user.assure_id);
        }
        return amend.user_id === user.id;
    }

    return false;
})

// Propriété calculée pour vérifier s'il y a des modifications
const hasModifications = computed(() => comparisonRows.value.length > 0);

// Fonction pour compter le nombre de modifications
const getModificationCount = () => comparisonRows.value.length;

// Fonctions utilitaires
const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
};

const getStatusBadgeClass = (statutId) => {
    switch (statutId) {
        case 18: return 'badge-soft-warning'; // ÉLABORÉ
        case 19: return 'badge-soft-info';    // SOUMIS
        case 20: return 'badge-soft-success'; // VALIDÉ
        case 21: return 'badge-soft-danger';  // REJETÉ
        default: return 'badge-soft-secondary';
    }
};

const getPartenaireType = (partenaireId) => {
    switch (partenaireId) {
        case '2': return 'Partenaire';
        case '4': return 'Agent général';
        case '5': return 'Courtier';
        default: return 'Non spécifié';
    }
};

const editAmendement = () => {
    // Rediriger vers la page d'édition
    // router.push({ name: 'amendements.edit', params: { id: route.params.id } });
};

const soumettreAmendement = () => {
    showSubmitConfirm.value = true;
};

const handleSubmitConfirm = async () => {
    showSubmitConfirm.value = false;
    submitting.value = true;
    try {
        // Appeler l'API pour soumettre l'amendement (changer le statut de 18 à 19)
        await soumettreAmendementAction(route.params.id);
        // Recharger l'amendement pour mettre à jour l'interface
        await getAmendement(route.params.id);
        // Afficher le dialogue de succès
        showSuccessDialog.value = true;
    } catch (error) {
        console.error('Erreur lors de la soumission:', error);
        showErrorDialog.value = true;
    } finally {
        submitting.value = false;
    }
};

const validerAmendement = () => {
    showValidateConfirm.value = true;
};

const handleValidateConfirm = async () => {
    showValidateConfirm.value = false;
    try {
        await validerAmendementAction(route.params.id);
        // Recharger l'amendement pour mettre à jour l'interface
        await getAmendement(route.params.id);
    } catch (error) {
        console.error('Erreur lors de la validation:', error);
    }
};

 const closeRejectModal = () => {
     if (!submittingReject.value) {
         showRejectModal.value = false;
         rejectReason.value = '';
    }
};

const rejeterAmendement = async () => {
     if (!rejectReason.value.trim() || rejectReason.value.length < 10) {
         toast.error('Veuillez indiquer une raison pour le rejet (minimum 10 caractères)');
        return;
    }
    
     submittingReject.value = true;
     
     try {
    await rejeterAmendementAction(route.params.id, rejectReason.value);
    showRejectModal.value = false;
    rejectReason.value = '';
         // Recharger l'amendement pour mettre à jour l'interface
         await getAmendement(route.params.id);
     } catch (error) {
         console.error('Erreur lors du rejet:', error);
         showRejectModal.value = false;
     } finally {
         submittingReject.value = false;
     }
};

const handleAmendementUpdated = () => {
    // Recharger l'amendement après modification
    getAmendement(route.params.id);
};

const telechargerAvis = async () => {
    try {
        // Appeler l'API pour générer et télécharger l'avis
        const response = await fetch(`http://127.0.0.1:8000/api/amendements/${route.params.id}/telecharger-avis`, {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'Accept': 'text/html,application/xhtml+xml',
            },
        });

        if (response.ok) {
            // Créer un blob et télécharger le fichier HTML
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `avis-amendement-${amendement.value?.NoAmendement}.html`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            toast.success('Avis téléchargé avec succès !');
        } else {
            throw new Error('Erreur lors du téléchargement');
        }
    } catch (error) {
         console.error('Erreur téléchargement:', error);
        toast.error('Erreur lors du téléchargement de l\'avis');
    }
};

 // Formater les nombres avec séparateurs de milliers
function formatNumber(number) {
    if (number === undefined || number === null || number === '') return '0';
    const num = Number(number);
    if (Number.isNaN(num)) return '0';
    return new Intl.NumberFormat('fr-FR').format(num);
}
</script>

<style scoped>
.badge-soft-warning {
    background-color: rgba(255, 193, 7, 0.18);
    color: #856404;
}

.badge-soft-info {
    background-color: rgba(23, 162, 184, 0.18);
    color: #0c5460;
}

.badge-soft-success {
    background-color: rgba(40, 167, 69, 0.18);
    color: #155724;
}

.badge-soft-danger {
    background-color: rgba(220, 53, 69, 0.18);
    color: #721c24;
}

.badge-soft-secondary {
    background-color: rgba(108, 117, 125, 0.18);
    color: #495057;
}

 /* Styles pour le modal de rejet personnalisé */
 .confirm-dialog-overlay {
     position: fixed;
     top: 0;
     left: 0;
     right: 0;
     bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
     display: flex;
     align-items: center;
     justify-content: center;
     z-index: 9999;
     animation: fadeIn 0.2s ease-out;
 }

 .confirm-dialog {
     background: white;
     border-radius: 12px;
     padding: 2rem;
     max-width: 500px;
     width: 90%;
     text-align: center;
     box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
     animation: slideIn 0.3s ease-out;
 }

 .confirm-icon {
     margin-bottom: 1.5rem;
 }

 .confirm-icon i {
     font-size: 3rem;
     padding: 1rem;
     border-radius: 50%;
 }

 .confirm-dialog.danger .confirm-icon i {
     color: #721c24;
     background-color: rgba(220, 53, 69, 0.18);
 }

 .confirm-title {
     margin-bottom: 1rem;
     color: #2c3e50;
     font-weight: 600;
     font-size: 1.25rem;
 }

 .confirm-message {
     margin-bottom: 1.5rem;
     color: #6c757d;
     line-height: 1.6;
     font-size: 1rem;
 }

 .confirm-actions {
     display: flex;
     gap: 1rem;
     justify-content: center;
     flex-wrap: wrap;
     margin-top: 1.5rem;
 }

 .confirm-btn {
     min-width: 130px;
     padding: 0.75rem 1.5rem;
     border-radius: 8px;
     font-weight: 500;
     transition: all 0.2s ease;
     border: none;
 }

 .confirm-btn:hover:not(:disabled) {
     transform: translateY(-1px);
     box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
 }

 .confirm-btn:active:not(:disabled) {
     transform: translateY(0);
 }

 @keyframes fadeIn {
     from {
         opacity: 0;
     }
     to {
         opacity: 1;
     }
 }

 @keyframes slideIn {
     from {
         opacity: 0;
         transform: translateY(-20px) scale(0.95);
     }
     to {
         opacity: 1;
         transform: translateY(0) scale(1);
     }
}

.modal-dialog {
    margin-top: 10vh;
}
</style> 
