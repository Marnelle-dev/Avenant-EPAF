<template>
<div id="layout-wrapper">
    <Topbar/>
    <Sidebar/>
    <div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                                        <div class="card-header">
                                            <h4 class="card-title mb-0">Annulation de Contrat</h4>
                                        </div>
                            <div class="card-body">
                                <!-- Étape 1: Recherche du contrat -->
                                <div v-if="!contratTrouve" class="row">
                                    <div class="col-md-6 offset-md-3">
                                        <div class="alert alert-info">
                                            <i class="ri-information-line me-2"></i>
                                            <strong>Information:</strong> La demande d'annulation suivra le même processus qu'une modification : ÉLABORÉ → SOUMIS → VALIDÉ par le partenaire.
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Numéro de Police *</label>
                                            <div class="input-group">
                                                <input 
                                                    type="text" 
                                                    class="form-control" 
                                                    v-model="noPolice"
                                                    placeholder="Ex: NSC100148240723"
                                                    @keyup.enter="rechercherContrat"
                                                >
                                                <button 
                                                    class="btn btn-success" 
                                                    @click="rechercherContrat"
                                                    :disabled="!noPolice || searching"
                                                >
                                                    <span v-if="searching" class="spinner-border spinner-border-sm me-1"></span>
                                                    <i v-else class="ri-search-line me-1"></i>
                                                    {{ searching ? 'Recherche...' : 'Rechercher' }}
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <div v-if="errorMessage" class="alert alert-danger">
                                            {{ errorMessage }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Étape 2: Confirmation d'annulation -->
                                <div v-if="contratTrouve" class="row">
                                    <div class="col-12">
                                        <div class="row">
                                            <!-- Colonne gauche: Infos du contrat -->
                                            <div class="col-md-6 mb-4">
                                                <div class="card border border-success h-100">
                                                    <div class="card-header bg-success text-white">
                                                        <h5 class="mb-0">
                                                            <i class="ri-file-text-line me-2"></i>
                                                            Informations du Contrat
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <p><strong>N&ordm; Police:</strong> {{ contrat.NoPolice }}</p>
                                                                <p><strong>Assuré:</strong> {{ contrat.NomAssure }}</p>
                                                                <p><strong>NIU:</strong> {{ contrat.NIUAssure }}</p>
                                                                <p><strong>Compagnie:</strong> {{ contrat.partenaire?.NomPartenaire }}</p>
                                                                <p><strong>Date début:</strong> {{ formatDate(contrat.DateDebut) }}</p>
                                                                <p><strong>Date fin:</strong> {{ formatDate(contrat.DateFin) }}</p>
                                                                <p><strong>Valeur:</strong> {{ formatNumber(contrat.ValeurAssurance) }} XAF</p>
                                                                <p><strong>Statut actuel:</strong> <span class="badge bg-success">Validé</span></p>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="alert alert-warning mt-3 mb-0">
                                                            <i class="ri-alert-line me-2"></i>
                                                            <strong>Attention:</strong> Une fois validée par le partenaire, l'annulation est irréversible. Le contrat passera au statut <strong>"Annulé"</strong>.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Colonne droite: Formulaire de saisie du motif -->
                                            <div class="col-md-6 mb-4">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">
                                                            <i class="ri-edit-line me-2"></i>
                                                            Motif de l'Annulation
                                                        </h5>
                                                    </div>
                                                    <div class="card-body d-flex flex-column">
                                                        <div class="mb-3 flex-grow-1">
                                                            <label class="form-label">Motif de l'Annulation *</label>
                                                            <textarea 
                                                                class="form-control h-100" 
                                                                v-model="motif"
                                                                rows="10"
                                                                placeholder="Expliquez la raison de l'annulation du contrat (minimum 10 caractères)"
                                                                required
                                                                minlength="10"
                                                            ></textarea>
                                                        </div>

                                                        <div class="d-flex gap-2 justify-content-end mt-auto">
                                                            <button 
                                                                type="button" 
                                                                class="btn btn-warning"
                                                                @click="annulerRecherche"
                                                            >
                                                                <i class="ri-arrow-left-line me-1"></i>
                                                                Retour
                                                            </button>
                                                            <button 
                                                                type="button" 
                                                                class="btn btn-danger"
                                                                @click="showConfirmDialog"
                                                                :disabled="!motif || motif.length < 10"
                                                            >
                                                                <i class="ri-file-add-line me-1"></i>
                                                                Créer la Demande d'Annulation
                                                            </button>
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
        <Footer/>
    </div>

    <!-- Dialogue de confirmation -->
    <ConfirmDialog
        :is-visible="showAnnulationConfirm"
        type="warning"
        title="⚠️ Confirmer la demande d'annulation"
        :message="`Êtes-vous sûr de vouloir créer une demande d'annulation pour le contrat ${noPolice} ?\n\nLa demande sera soumise au partenaire pour validation. Une fois validée, l'annulation sera irréversible.`"
        confirm-text="Oui, créer la demande"
        cancel-text="Non, revenir"
        :loading="submitting"
        loading-text="Création en cours..."
        @confirm="handleConfirmAnnulation"
        @close="showAnnulationConfirm = false"
    />
</div>
</template>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue";
import ConfirmDialog from "../../components/ConfirmDialog.vue";
import server from '../../axios';
import { useToast } from 'vue-toastification';

const router = useRouter();
const toast = useToast();

const noPolice = ref('');
const contrat = ref(null);
const contratTrouve = ref(false);
const searching = ref(false);
const submitting = ref(false);
const errorMessage = ref('');

const motif = ref('');
const showAnnulationConfirm = ref(false);

const rechercherContrat = async () => {
    if (!noPolice.value) return;
    
    searching.value = true;
    errorMessage.value = '';
    
    try {
        const { data } = await server.get(`/api/amendements/rechercher-contrat/${noPolice.value}`);
        
        if (data.success) {
            contrat.value = data.contrat;
            contratTrouve.value = true;
        } else {
            errorMessage.value = data.message || 'Contrat non trouvé';
        }
    } catch (error) {
        console.error('Erreur:', error);
        if (error.response?.status === 403) {
            errorMessage.value = 'Vous n\'avez pas accès à ce contrat.';
        } else if (error.response?.status === 404) {
            errorMessage.value = 'Contrat non trouvé ou non validé.';
        } else {
            errorMessage.value = error.response?.data?.message || 'Erreur lors de la recherche du contrat.';
        }
    } finally {
        searching.value = false;
    }
};

const showConfirmDialog = () => {
    if (!motif.value || motif.value.length < 10) {
        toast.error('Veuillez saisir un motif d\'au moins 10 caractères');
        return;
    }
    showAnnulationConfirm.value = true;
};

const handleConfirmAnnulation = async () => {
    submitting.value = true;
    
    try {
        const { data } = await server.post('/api/contrats/annuler', {
            NoPolice: noPolice.value,
            motif: motif.value
        });
        
        showAnnulationConfirm.value = false;
        toast.success(data.message || 'Demande d\'annulation créée avec succès ! Vous devez maintenant la soumettre pour validation.');
        
        // Rediriger vers la liste des amendements
        setTimeout(() => {
            router.push({ name: 'Amendement' });
        }, 2000);
        
    } catch (error) {
        console.error('Erreur:', error);
        showAnnulationConfirm.value = false;
        toast.error(error.response?.data?.error || 'Erreur lors de l\'annulation du contrat');
    } finally {
        submitting.value = false;
    }
};

const annulerRecherche = () => {
    contratTrouve.value = false;
    contrat.value = null;
    noPolice.value = '';
    motif.value = '';
    errorMessage.value = '';
};

const formatDate = (dateString) => {
    if (!dateString) return '';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
};

const formatNumber = (number) => {
    if (!number) return '0';
    return new Intl.NumberFormat('fr-FR').format(number);
};
</script>

<style scoped>
.recap {
    font-size: 14px;
    margin-bottom: 8px;
}
</style>

