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
                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                <h4 class="mb-0">Historique des amendements</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item">
                                            <router-link :to="{name:'Amendement'}">Amendements</router-link>
                                        </li>
                                        <li class="breadcrumb-item active">Historique</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">
                                        <i class="ri-history-line me-2 text-primary"></i>
                                        Suivi des modifications
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <!-- Filtres avancés -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-2">
                                            <label class="form-label">Police</label>
                                            <input 
                                                type="text" 
                                                v-model="filtres.noPolice" 
                                                class="form-control"
                                                placeholder="N&ordm; Police"
                                                @keyup.enter="appliquerFiltres"
                                            >
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Amendement</label>
                                            <input 
                                                type="text" 
                                                v-model="filtres.noAmendement" 
                                                class="form-control"
                                                placeholder="N&ordm; Amendement"
                                                @keyup.enter="appliquerFiltres"
                                            >
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Type</label>
                                            <select v-model="filtres.type" class="form-select">
                                                <option value="">Tous</option>
                                                <option value="creation">Création</option>
                                                <option value="modification">Modification</option>
                                                <option value="soumission">Soumission</option>
                                                <option value="validation">Validation</option>
                                                <option value="rejet">Rejet</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Champ</label>
                                            <select v-model="filtres.champ" class="form-select">
                                                <option value="">Tous</option>
                                                <option value="Designation">Désignation</option>
                                                <option value="Nature">Nature</option>
                                                <option value="Specifictes">Spécificités</option>
                                                <option value="Conditionnement">Conditionnement</option>
                                                <option value="DescriptionConditionnement">Description du conditionnement</option>
                                                <option value="ValeurDevise">Valeur</option>
                                                <option value="Unite">Unité</option>
                                                <option value="poids">Poids</option>
                                                <option value="Marque">Marque</option>
                                                <option value="NumeroBL">Numéro BL</option>
                                                <option value="garantie_id">Garantie</option>
                                                <option value="DateDebut">Date début</option>
                                                <option value="DateFin">Date fin</option>
                                                <option value="statut">Statut</option>
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Date début</label>
                                            <input 
                                                type="date" 
                                                v-model="filtres.dateDebut" 
                                                class="form-control"
                                            >
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label">Date fin</label>
                                            <input 
                                                type="date" 
                                                v-model="filtres.dateFin" 
                                                class="form-control"
                                            >
                                        </div>
                                    </div>

                                    <!-- Boutons d'action -->
                                    <div class="row mb-4">
                                        <div class="col-12">
                                            <button @click="appliquerFiltres" class="btn btn-primary me-2">
                                                <i class="ri-search-line me-1"></i>
                                                Appliquer les filtres
                                            </button>
                                            <button @click="reinitialiserFiltres" class="btn btn-secondary me-2">
                                                <i class="ri-refresh-line me-1"></i>
                                                Réinitialiser
                                            </button>
                                            <button @click="exporterHistorique" class="btn btn-success">
                                                <i class="ri-download-line me-1"></i>
                                                Exporter
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Composant d'historique -->
                                    <HistoriqueAmendement 
                                        ref="historiqueComponent"
                                        :auto-load="false"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Footer/>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue"
import Sidebar from "../../components/layouts/Sidebar.vue"
import Footer from "../../components/layouts/Footer.vue"
import HistoriqueAmendement from "../../components/HistoriqueAmendement.vue"
import useHistoriqueAmendements from '../../composables/historiqueAmendements'

// Référence au composant d'historique
const historiqueComponent = ref(null)

// Filtres
const filtres = ref({
    noPolice: '',
    noAmendement: '',
    type: '',
    champ: '',
    dateDebut: '',
    dateFin: ''
})

// Composable pour l'historique
const { getHistoriqueParType, getHistoriqueParChamp } = useHistoriqueAmendements()

// Méthodes
const appliquerFiltres = async () => {
    try {
        let historique = []
        
        // Appliquer les filtres selon les critères
        if (filtres.value.type) {
            historique = await getHistoriqueParType(filtres.value.type, filtres.value.noAmendement)
        } else if (filtres.value.champ) {
            historique = await getHistoriqueParChamp(filtres.value.champ, filtres.value.noAmendement)
        } else {
            // Si aucun filtre spécifique, charger l'historique complet
            if (historiqueComponent.value) {
                await historiqueComponent.value.chargerHistorique()
            }
        }
        
        console.log('Filtres appliqués:', filtres.value)
    } catch (error) {
        console.error('Erreur lors de l\'application des filtres:', error)
    }
}

const reinitialiserFiltres = () => {
    filtres.value = {
        noPolice: '',
        noAmendement: '',
        type: '',
        champ: '',
        dateDebut: '',
        dateFin: ''
    }
    
    if (historiqueComponent.value) {
        historiqueComponent.value.reinitialiserFiltres()
    }
}

const exporterHistorique = () => {
    // TODO: Implémenter l'export en CSV/Excel
    console.log('Export de l\'historique...')
}

// Lifecycle
onMounted(() => {
    // Charger l'historique au montage du composant
    if (historiqueComponent.value) {
        historiqueComponent.value.chargerHistorique()
    }
})
</script>

<style scoped>
.page-title-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 1.5rem;
    border-radius: 0.5rem;
    margin-bottom: 2rem;
}

.page-title-box h4 {
    color: white;
    margin: 0;
}

.breadcrumb-item a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}

.breadcrumb-item.active {
    color: white;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.6);
}

.card {
    border: 1px solid #e9ecef;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
}

.form-label {
    font-weight: 600;
    color: #495057;
}

.btn {
    border-radius: 0.375rem;
    font-weight: 500;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

@media (max-width: 768px) {
    .page-title-box {
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    .btn {
        margin-bottom: 0.5rem;
        width: 100%;
    }
}
</style>
