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
                                            <h4 class="card-title mb-0 flex-grow-1">Liste des amendements</h4>
                                            <div class="flex-shrink-0 d-flex gap-2">
                                                <div class="btn-group" role="group">
                                                    <button 
                                                        type="button" 
                                                        class="btn btn-success btn-sm dropdown-toggle" 
                                                        data-bs-toggle="dropdown" 
                                                        aria-expanded="false"
                                                        v-if="canCreateAmendement"
                                                    >
                                                        <i class="ri-add-line align-middle me-1"></i>
                                                        Nouvelle Opération
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <router-link :to="{name:'CreateAmendement'}" class="dropdown-item">
                                                                <i class="ri-edit-line me-2"></i>
                                                                Modification
                                                            </router-link>
                                                        </li>
                                                        <li>
                                                            <router-link :to="{name:'contrats.prorogation'}" class="dropdown-item">
                                                                <i class="ri-calendar-check-line me-2"></i>
                                                                Prorogation
                                                            </router-link>
                                                        </li>
                                                        <li v-if="canAnnulerContrat"><hr class="dropdown-divider"></li>
                                                        <li v-if="canAnnulerContrat">
                                                            <router-link :to="{name:'contrats.annulation'}" class="dropdown-item text-danger">
                                                                <i class="ri-close-circle-line me-2"></i>
                                                                Annulation
                                                            </router-link>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Rechercher..." style="max-width: 250px;" />
                                            </div>
                                        </div>
                                        <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div v-if="amendements && amendements.length > 0" class="table-responsive table-card">
                                                <table class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">N&ordm; Police</th>
                                                            <th scope="col">N&ordm; Amendement</th>
                                                            <th scope="col">Type</th>
                                                            <th scope="col">Motif</th>
                                                            <th scope="col">Statut</th>
                                                            <th scope="col">Date cr&eacute;ation</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="amend in amendements" :key="amend.id">
                                                            <td>{{ amend.NoPolice }}</td>
                                                            <td>{{ amend.NoAmendement }}</td>
                                                            <td>
                                                                <span class="badge" :class="getTypeBadgeClass(amend.motif)">
                                                                    {{ getTypeAmendement(amend.motif) }}
                                                                </span>
                                                            </td>
                                                            <td>{{ amend.motif }}</td>
                                                            <td>
                                                                <span class="badge" :class="getStatusBadgeClass(amend.statut_id)">
                                                                    {{ amend.nomstatut }}
                                                                </span>
                                                            </td>
                                                            <td>{{ formatDate(amend.created_at) }}</td>
                                                            <td>
                                                                <router-link :to="{ name: 'amendements.show', params: { id: amend.id }}" class="btn btn-info">
                                                                    Afficher
                                                                </router-link>
                                                            </td>       
                                                        </tr><!-- end tr -->
                                                    </tbody><!-- end tbody -->
                                                </table><!-- end table -->
                                                
                                                <button class="btn btn-info m-2" @click="goToPage(currentPage - 1)" :disabled="currentPage === 1">Précédent</button>
                                                <span class="btn btn-primary btn-icon">{{ currentPage }}</span>
                                                <button class="btn btn-info m-2" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages">Suivant</button>
                                            </div>
                                            
                                            <!-- Message si aucun amendement -->
                                            <div v-else class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="ri-file-list-3-line" style="font-size: 3rem;"></i>
                                                    <h5 class="mt-3">Aucun amendement trouvé</h5>
                                                    <p v-if="canCreateAmendement">Commencez par créer votre premier amendement en cliquant sur le bouton "Nouvel amendement".</p>
                                                    <p v-else>Vous n'avez pas les permissions pour créer des amendements. Contactez votre administrateur.</p>
                                                    <router-link v-if="canCreateAmendement" :to="{name:'CreateAmendement'}" class="btn btn-primary">
                                                        <i class="ri-add-line me-1"></i>
                                                        Créer un amendement
                                                    </router-link>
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
    </div>
    <Footer/>
</div>
</template>

<script setup>
import { UserStore } from '../../store/UserStore';
import { onMounted, ref, computed, watch } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import Footer from "../../components/layouts/Footer.vue";
import useAmendements from '../../composables/amendements';

const store = UserStore();

// Vérification des permissions pour créer des amendements
const canCreateAmendement = computed(() => {
    const userTeamId = store.user?.team_id;
    // Seuls les utilisateurs des équipes 8 et plus peuvent créer des amendements
    return userTeamId && userTeamId >= 8;
});

// Vérification des permissions pour voir le menu annulation
const canAnnulerContrat = computed(() => {
    const userTeamId = store.user?.team_id;
    // Tous les utilisateurs connectés peuvent voir le menu (mais seuls les validateurs team_id 1-7 pourront annuler)
    return userTeamId && userTeamId >= 1;
});

let debounceTimer = null;

const { 
    loading, 
    amendements, 
    searchQuery, 
    currentPage, 
    totalPages, 
    goToPage, 
    getAmendements
} = useAmendements()

// Ajouter un message si aucun amendement
const hasAmendements = computed(() => amendements.value && amendements.value.length > 0)

onMounted(() => {
    getAmendements();
});

// Gérer l'événement d'entrée de texte avec un délai de debounce
const handleInput = () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        getAmendements();
    }, 800);
};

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

// Fonction pour déterminer le type d'amendement
const getTypeAmendement = (motif) => {
    if (!motif) return 'Modification';
    
    const motifUpper = motif.toUpperCase();
    
    if (motifUpper.includes('PROROGATION')) {
        return 'Prorogation';
    } else if (motifUpper.includes('ANNULATION')) {
        return 'Annulation';
    } else {
        return 'Modification';
    }
};

// Fonction pour la classe CSS du badge de type
const getTypeBadgeClass = (motif) => {
    const type = getTypeAmendement(motif);
    
    switch (type) {
        case 'Prorogation':
            return 'badge-soft-primary'; // Bleu
        case 'Annulation':
            return 'badge-soft-danger';  // Rouge
        case 'Modification':
            return 'badge-soft-info';    // Cyan
        default:
            return 'badge-soft-secondary';
    }
};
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

.badge-soft-primary {
    background-color: rgba(13, 110, 253, 0.18);
    color: #084298;
}
</style> 