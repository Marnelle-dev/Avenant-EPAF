<template>
    <div class="historique-amendement">
        <!-- En-tête avec filtres -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-history-line me-2 text-primary"></i>
                    Historique des modifications
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Type de modification</label>
                        <select v-model="filtres.type" class="form-select" @change="appliquerFiltres">
                            <option value="">Tous les types</option>
                            <option value="creation">Création</option>
                            <option value="modification">Modification</option>
                            <option value="soumission">Soumission</option>
                            <option value="validation">Validation</option>
                            <option value="rejet">Rejet</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Champ modifié</label>
                        <select v-model="filtres.champ" class="form-select" @change="appliquerFiltres">
                            <option value="">Tous les champs</option>
                            <option value="Designation">Désignation</option>
                            <option value="Nature">Nature</option>
                            <option value="Conditionnement">Conditionnement</option>
                            <option value="ValeurDevise">Valeur</option>
                            <option value="poids">Poids</option>
                            <option value="Marque">Marque</option>
                            <option value="garantie_id">Garantie</option>
                            <option value="DateDebut">Date début</option>
                            <option value="DateFin">Date fin</option>
                            <option value="statut">Statut</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date début</label>
                        <input 
                            type="date" 
                            v-model="filtres.dateDebut" 
                            class="form-control"
                            @change="appliquerFiltres"
                        >
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Date fin</label>
                        <input 
                            type="date" 
                            v-model="filtres.dateFin" 
                            class="form-control"
                            @change="appliquerFiltres"
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- Contenu de l'historique -->
        <div class="card">
            <div class="card-body">
                <div v-if="loading" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement de l'historique...</p>
                </div>

                <div v-else-if="error" class="alert alert-danger">
                    <i class="ri-error-warning-line me-2"></i>
                    {{ error }}
                </div>

                <div v-else-if="historiqueFiltre.length === 0" class="text-center py-4">
                    <i class="ri-information-line text-muted" style="font-size: 3rem;"></i>
                    <p class="mt-2 text-muted">Aucun historique trouvé pour les critères sélectionnés</p>
                </div>

                <div v-else>
                    <!-- Statistiques -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ historiqueFiltre.length }}</h4>
                                    <small>Total des modifications</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>{{ statistiques.creation }}</h4>
                                    <small>Créations</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h4>{{ statistiques.modification }}</h4>
                                    <small>Modifications</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ statistiques.validation }}</h4>
                                    <small>Validations</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau de l'historique -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Champ</th>
                                    <th>Valeur avant</th>
                                    <th>Valeur après</th>
                                    <th>Utilisateur</th>
                                    <th>Commentaire</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="entree in historiqueFiltre" :key="entree.id" class="align-middle">
                                    <td>
                                        <small class="text-muted">
                                            {{ formaterDate(entree.created_at) }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge" :class="getBadgeClass(entree.type_modification)">
                                            {{ formaterType(entree.type_modification) }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ formaterChamp(entree.champ_modifie) }}</strong>
                                    </td>
                                    <td>
                                        <span v-if="entree.valeur_avant" class="text-danger">
                                            <del>{{ entree.valeur_avant }}</del>
                                        </span>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>
                                        <span v-if="entree.valeur_apres" class="text-success">
                                            <strong>{{ entree.valeur_apres }}</strong>
                                        </span>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>
                                        <small>{{ entree.user?.name || 'Utilisateur inconnu' }}</small>
                                    </td>
                                    <td>
                                        <small v-if="entree.commentaire" class="text-muted">
                                            {{ entree.commentaire }}
                                        </small>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination si nécessaire -->
                    <div v-if="historiqueFiltre.length > 10" class="d-flex justify-content-center mt-4">
                        <nav>
                            <ul class="pagination">
                                <li class="page-item" :class="{ disabled: pageCourante === 1 }">
                                    <a class="page-link" href="#" @click.prevent="pagePrecedente">
                                        Précédent
                                    </a>
                                </li>
                                <li class="page-item" :class="{ disabled: pageCourante === totalPages }">
                                    <a class="page-link" href="#" @click.prevent="pageSuivante">
                                        Suivant
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import useHistoriqueAmendements from '../composables/historiqueAmendements'

const props = defineProps({
    noAmendement: {
        type: String,
        required: false
    },
    noPolice: {
        type: String,
        required: false
    },
    autoLoad: {
        type: Boolean,
        default: true
    }
})

const {
    historique,
    loading,
    error,
    getHistoriqueAmendement,
    getHistoriquePolice
} = useHistoriqueAmendements()

// Filtres
const filtres = ref({
    type: '',
    champ: '',
    dateDebut: '',
    dateFin: ''
})

// Pagination
const pageCourante = ref(1)
const elementsParPage = 10

// Computed properties
const historiqueFiltre = computed(() => {
    let resultat = historique.value

    // Filtre par type
    if (filtres.value.type) {
        resultat = resultat.filter(entree => entree.type_modification === filtres.value.type)
    }

    // Filtre par champ
    if (filtres.value.champ) {
        resultat = resultat.filter(entree => entree.champ_modifie === filtres.value.champ)
    }

    // Filtre par date
    if (filtres.value.dateDebut) {
        const dateDebut = new Date(filtres.value.dateDebut)
        resultat = resultat.filter(entree => new Date(entree.created_at) >= dateDebut)
    }

    if (filtres.value.dateFin) {
        const dateFin = new Date(filtres.value.dateFin)
        resultat = resultat.filter(entree => new Date(entree.created_at) <= dateFin)
    }

    return resultat
})

const totalPages = computed(() => Math.ceil(historiqueFiltre.value.length / elementsParPage))

const statistiques = computed(() => {
    const stats = {
        creation: 0,
        modification: 0,
        soumission: 0,
        validation: 0,
        rejet: 0
    }

    historiqueFiltre.value.forEach(entree => {
        if (stats.hasOwnProperty(entree.type_modification)) {
            stats[entree.type_modification]++
        }
    })

    return stats
})

// Méthodes
const chargerHistorique = async () => {
    try {
        if (props.noAmendement) {
            await getHistoriqueAmendement(props.noAmendement)
        } else if (props.noPolice) {
            await getHistoriquePolice(props.noPolice)
        }
    } catch (err) {
        console.error('Erreur lors du chargement de l\'historique:', err)
    }
}

const appliquerFiltres = () => {
    pageCourante.value = 1
}

const formaterDate = (dateString) => {
    return new Date(dateString).toLocaleString('fr-FR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const formaterType = (type) => {
    const types = {
        'creation': 'Création',
        'modification': 'Modification',
        'soumission': 'Soumission',
        'validation': 'Validation',
        'rejet': 'Rejet'
    }
    return types[type] || type
}

const formaterChamp = (champ) => {
    const champs = {
        'Designation': 'Désignation',
        'Nature': 'Nature',
        'Specifictes': 'Spécificités',
        'Conditionnement': 'Conditionnement',
        'DescriptionConditionnement': 'Description du conditionnement',
        'ValeurDevise': 'Valeur',
        'Unite': 'Unité',
        'poids': 'Poids',
        'Marque': 'Marque',
        'NumeroBL': 'Numéro BL',
        'garantie_id': 'Garantie',
        'DateDebut': 'Date début',
        'DateFin': 'Date fin',
        'statut': 'Statut'
    }
    return champs[champ] || champ
}

const getBadgeClass = (type) => {
    const classes = {
        'creation': 'bg-success',
        'modification': 'bg-warning',
        'soumission': 'bg-info',
        'validation': 'bg-primary',
        'rejet': 'bg-danger'
    }
    return classes[type] || 'bg-secondary'
}

const pagePrecedente = () => {
    if (pageCourante.value > 1) {
        pageCourante.value--
    }
}

const pageSuivante = () => {
    if (pageCourante.value < totalPages.value) {
        pageCourante.value++
    }
}

// Lifecycle
onMounted(() => {
    if (props.autoLoad) {
        chargerHistorique()
    }
})

// Watchers
watch(() => props.noAmendement, (newVal) => {
    if (newVal && props.autoLoad) {
        chargerHistorique()
    }
})

watch(() => props.noPolice, (newVal) => {
    if (newVal && props.autoLoad) {
        chargerHistorique()
    }
})

// Exposer des méthodes pour le composant parent
defineExpose({
    chargerHistorique,
    reinitialiserFiltres: () => {
        filtres.value = {
            type: '',
            champ: '',
            dateDebut: '',
            dateFin: ''
        }
        pageCourante.value = 1
    }
})
</script>

<style scoped>
.historique-amendement .card {
    border: 1px solid #e9ecef;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.historique-amendement .table th {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    font-weight: 600;
    font-size: 0.875rem;
}

.historique-amendement .table td {
    font-size: 0.875rem;
    vertical-align: middle;
}

.historique-amendement .badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

.historique-amendement .card.bg-primary,
.historique-amendement .card.bg-success,
.historique-amendement .card.bg-warning,
.historique-amendement .card.bg-info {
    border: none;
}

.historique-amendement .card.bg-primary .card-body,
.historique-amendement .card.bg-success .card-body,
.historique-amendement .card.bg-warning .card-body,
.historique-amendement .card.bg-info .card-body {
    padding: 1rem;
}

.historique-amendement .table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.05);
}

@media (max-width: 768px) {
    .historique-amendement .table-responsive {
        font-size: 0.8rem;
    }
    
    .historique-amendement .card-body {
        padding: 0.75rem;
    }
}
</style>
