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
                                            <h4 class="card-title mb-0">Demande de Prorogation</h4>
                                        </div>
                            <div class="card-body">
                                <!-- Étape 1: Recherche du contrat -->
                                <div v-if="!contratTrouve" class="row">
                                    <div class="col-md-6 offset-md-3">
                                        <div class="alert alert-info">
                                            <i class="ri-information-line me-2"></i>
                                            <strong>Information:</strong> Seuls les contrats dont la date de fin n'est pas encore expirée peuvent être prorogés (date de fin ≥ aujourd'hui).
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

                                <!-- Étape 2: Formulaire de prorogation -->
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
                                                                <p><strong>Date début:</strong> {{ formatDate(contrat.DateDebut) }}</p>
                                                                <p class="text-success"><strong>Date fin actuelle:</strong> {{ formatDate(contrat.DateFin) }} 
                                                                    <span class="badge bg-success">Valide</span>
                                                                </p>
                                                                <p><strong>Valeur:</strong> {{ formatNumber(contrat.ValeurAssurance) }} XAF</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Colonne droite: Formulaire de prorogation -->
                                            <div class="col-md-6 mb-4">
                                                <div class="card h-100">
                                                    <div class="card-header">
                                                        <h5 class="mb-0">
                                                            <i class="ri-calendar-check-line me-2"></i>
                                                            Détails de la Prorogation
                                                        </h5>
                                                    </div>
                                                    <div class="card-body d-flex flex-column">
                                                        <form @submit.prevent="submitProrogation" class="flex-grow-1 d-flex flex-column">
                                                            <div class="mb-3">
                                                                <label class="form-label">Nouvelle Date de Fin *</label>
                                                                <input 
                                                                    type="date" 
                                                                    class="form-control" 
                                                                    v-model="nouvelleDateFin"
                                                                    :min="minDate"
                                                                    required
                                                                >
                                                                <small class="text-muted">La nouvelle date doit être postérieure à aujourd'hui</small>
                                                            </div>

                                                            <div class="mb-3 flex-grow-1">
                                                                <label class="form-label">Motif de la Prorogation *</label>
                                                                <textarea 
                                                                    class="form-control h-100" 
                                                                    v-model="motif"
                                                                    rows="6"
                                                                    placeholder="Expliquez la raison de la prorogation (minimum 10 caractères)"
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
                                                                    type="submit" 
                                                                    class="btn btn-success"
                                                                    :disabled="submitting || !nouvelleDateFin || !motif"
                                                                >
                                                                    <span v-if="submitting" class="spinner-border spinner-border-sm me-1"></span>
                                                                    <i v-else class="ri-calendar-check-line me-1"></i>
                                                                    {{ submitting ? 'Création...' : 'Créer la Prorogation' }}
                                                                </button>
                                                            </div>
                                                        </form>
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
</div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue";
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

const nouvelleDateFin = ref('');
const motif = ref('');

// Date minimum = demain
const minDate = computed(() => {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    return tomorrow.toISOString().split('T')[0];
});

const rechercherContrat = async () => {
    if (!noPolice.value) return;
    
    searching.value = true;
    errorMessage.value = '';
    
    try {
        const { data } = await server.get(`/api/amendements/rechercher-contrat/${noPolice.value}`);
        
        if (data.success) {
            contrat.value = data.contrat;
            
            // Vérifier que la date de fin N'EST PAS ENCORE EXPIRÉE (>= aujourd'hui)
            const dateFin = new Date(data.contrat.DateFin);
            dateFin.setHours(0, 0, 0, 0);
            const aujourdhui = new Date();
            aujourdhui.setHours(0, 0, 0, 0);
            
            if (dateFin < aujourdhui) {
                errorMessage.value = `La date de fin du contrat (${formatDate(data.contrat.DateFin)}) est déjà expirée. Il n'est plus possible de proroger ce contrat.`;
                contratTrouve.value = false;
            } else {
                contratTrouve.value = true;
            }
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

const submitProrogation = async () => {
    if (!nouvelleDateFin.value || !motif.value) {
        toast.error('Veuillez remplir tous les champs obligatoires');
        return;
    }
    
    submitting.value = true;
    
    try {
        const { data } = await server.post('/api/contrats/proroger', {
            NoPolice: noPolice.value,
            NouvelleDateFin: nouvelleDateFin.value,
            motif: motif.value
        });
        
        toast.success(data.message || 'Demande de prorogation créée avec succès !');
        
        // Rediriger vers la liste des amendements
        setTimeout(() => {
            router.push({ name: 'Amendement' });
        }, 1500);
        
    } catch (error) {
        console.error('Erreur:', error);
        toast.error(error.response?.data?.error || 'Erreur lors de la création de la prorogation');
    } finally {
        submitting.value = false;
    }
};

const annulerRecherche = () => {
    contratTrouve.value = false;
    contrat.value = null;
    noPolice.value = '';
    nouvelleDateFin.value = '';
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

