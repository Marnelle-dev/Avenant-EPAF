<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <!-- Vérification des permissions -->
                <div v-if="!canCreateAmendement" class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <div class="mb-4">
                                    <i class="ri-error-warning-line" style="font-size: 4rem; color: #dc3545;"></i>
                                    <h3 class="mt-3 text-danger">Accès Restreint</h3>
                                    <p class="text-muted">Vous n'avez pas les permissions nécessaires pour créer des amendements.</p>
                                    <p class="text-muted">Seuls les utilisateurs des équipes 8 et plus peuvent créer des amendements.</p>
                                </div>
                                <router-link :to="{name:'Amendement'}" class="btn btn-primary">
                                    <i class="ri-arrow-left-line align-middle me-1"></i>
                                    Retour à la liste des amendements
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Formulaire de création (visible seulement si autorisé) -->
                <div v-else>
                    <div class="row">
                        <div class="col">
                            <div class="h-100">
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="card">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">{{ isEditMode ? 'Modifier l\'amendement' : 'Nouvel amendement' }}</h4>
                                                <div class="flex-shrink-0">
                                                    <router-link :to="{name:'Amendement'}" class="btn btn-warning btn-sm">
                                                        <i class="ri-arrow-left-line align-middle me-1"></i>
                                                        Retour
                                                    </router-link>
                                                </div>
                                            </div>
                                            
                                            <div class="card-body">
                                                <!-- Étape 1: Recherche de police -->
                                                <div v-if="!contratInfo" class="text-center py-5">
                                                    <div class="mb-4">
                                                        <i class="ri-search-line" style="font-size: 4rem; color: #6c757d;"></i>
                                                        <h4 class="mt-3">Rechercher un contrat</h4>
                                                        <p class="text-muted">Entrez le numéro de police pour commencer la création de l'amendement</p>
                                                    </div>
                                                    
                                                    <div class="row justify-content-center">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Numéro de police *</label>
                                                                <div class="input-group">
                                                                    <input 
                                                                        type="text" 
                                                                        v-model="form.NoPolice" 
                                                                        list="contrats-disponibles"
                                                                        autocomplete="off"
                                                                        @input="handleNoPoliceInput"
                                                                        @keyup.enter="searchContrat"
                                                                        @focus="handleNoPoliceFocus"
                                                                        placeholder="Ex: POL001, CON2025001..."
                                                                        :class="[
                                                                            'form-control form-control-lg',
                                                                            { 'is-invalid': errors.NoPolice }
                                                                        ]"
                                                                    />
                                                                    <datalist id="contrats-disponibles">
                                                                        <option 
                                                                            v-for="contrat in contratSuggestions" 
                                                                            :key="contrat.NoPolice" 
                                                                            :value="contrat.NoPolice"
                                                                        >
                                                                            {{ formatContratSuggestion(contrat) }}
                                                                        </option>
                                                                    </datalist>
                                                                    <button type="button" class="btn btn-success btn-lg" @click="searchContrat" :disabled="searchLoading || !form.NoPolice || !form.NoPolice.trim()">
                                                                        <span v-if="searchLoading" class="spinner-border spinner-border-sm me-1"></span>
                                                                        <i v-else class="ri-search-line me-1"></i>
                                                                        {{ searchLoading ? 'Recherche...' : 'Rechercher' }}
                                                                    </button>
                                                                </div>
                                                                <div class="form-text text-muted mt-1">
                                                                    <span v-if="suggestionsLoading">Chargement des polices disponibles...</span>
                                                                    <span v-else-if="contratSuggestions.length">Sélectionnez une police parmi les {{ Math.min(contratSuggestions.length, 25) }} suggestions proposées.</span>
                                                                    <span v-else>Commencez à taper pour afficher les polices accessibles.</span>
                                                                </div>
                                                                <div class="invalid-feedback" v-if="errors.NoPolice">
                                                                    {{ errors.NoPolice[0] }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Étape 2: Formulaire d'amendement (après avoir trouvé le contrat) -->
                                                <div v-if="contratInfo">
                                                    <!-- Informations du contrat trouvé -->
                                                    <div class="alert alert-success mb-4">
                                                        <div class="d-flex align-items-center">
                                                            <i class="ri-check-line me-2" style="font-size: 1.5rem;"></i>
                                                            <div>
                                                                <h6 class="alert-heading mb-1">Contrat trouvé !</h6>
                                                                <p class="mb-0">Modifiez les informations nécessaires dans les différentes sections ci-dessous.</p>
                                                            </div>
                                                            <button type="button" class="btn-close ms-auto" @click="resetSearch"></button>
                                                        </div>
                                                    </div>

                                                    <!-- Multi-step Navigation -->
                                                    <nav>
                                                        <div class="step-arrow-nav mb-4">
                                                            <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" type="button" @click="formStep = 1" :class="{'active': formStep === 1}">
                                                                        <i class="ri-file-text-line me-2"></i>INFORMATIONS CONTRAT
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" type="button" @click="formStep = 2" :class="{'active': formStep === 2}">
                                                                        <i class="ri-user-line me-2"></i>ASSURÉ
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" type="button" @click="formStep = 3" :class="{'active': formStep === 3}">
                                                                        <i class="ri-box-3-line me-2"></i>MARCHANDISE
                                                                    </button>
                                                                </li>
                                                                <li class="nav-item" role="presentation">
                                                                    <button class="nav-link" type="button" @click="formStep = 4" :class="{'active': formStep === 4}">
                                                                        <i class="ri-calendar-line me-2"></i>DATES & GARANTIE
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                                </div>
                                                    </nav>

                                                    <form @submit.prevent="submitForm">
                                                        <!-- Section 1: Informations du contrat -->
                                                        <section v-if="formStep === 1">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                    <h5 class="mb-3"><i class="ri-file-text-line me-2"></i>Informations du contrat</h5>
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">Numéro de police</label>
                                                                    <input 
                                                                        type="text" 
                                                                        class="form-control-plaintext" 
                                                                        :value="contratInfo.NoPolice" 
                                                                        readonly
                                                                    />
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Motif de l'amendement *</label>
                                                                    <textarea 
                                                                        v-model="form.motif" 
                                                                        rows="3"
                                                                        placeholder="Décrivez le motif de l'amendement"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.motif }
                                                                        ]"
                                                                    ></textarea>
                                                                    <div class="invalid-feedback" v-if="errors.motif">
                                                                        {{ errors.motif[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- Informations de l'assuré -->
                                                            <div class="col-md-6">
                                                                <h5 class="mb-3">Informations de l'assuré</h5>
                                                                
                                                                <div class="mb-3">
                                                                    <label class="form-label">NIU</label>
                                                                    <input 
                                                                        type="text" 
                                                                        :value="contratInfo.NIUAssure" 
                                                                        readonly
                                                                        :class="['form-control-plaintext']"
                                                                    />
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Nom de l'assuré</label>
                                                                    <input 
                                                                        type="text" 
                                                                        :value="contratInfo.NomAssure" 
                                                                        readonly
                                                                        :class="['form-control-plaintext']"
                                                                    />
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Partenaire *</label>
                                                                    <select 
                                                                        v-model="form.partenaire_id"
                                                                        :class="[
                                                                            'form-select',
                                                                            { 'is-invalid': errors.partenaire_id }
                                                                        ]"
                                                                    >
                                                                        <option value="">Sélectionnez un partenaire...</option>
                                                                        <option v-for="partenaire in partenaires" :key="partenaire.id" :value="partenaire.id">
                                        {{ partenaire.NomPartenaire }}
                                    </option>
                                                                    </select>
                                                                    <!-- Affichage du partenaire actuel du contrat -->
                                                                    <div v-if="contratInfo.partenaire" class="form-text text-success">
                                                                        <i class="ri-check-line me-1"></i>
                                    Partenaire actuel : <strong>{{ contratInfo.partenaire.NomPartenaire }}</strong>
                                                                    </div>
                                                                    <div class="invalid-feedback" v-if="errors.partenaire_id">
                                                                        {{ errors.partenaire_id[0] }}
                                </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Boutons navigation Section 1 -->
                                                        <div class="d-flex justify-content-end gap-2 mt-4">
                                                            <button type="button" class="btn btn-success" @click="formStep = 2">
                                                                Suivant <i class="ri-arrow-right-line ms-1"></i>
                                                            </button>
                                                        </div>
                                                        </section>

                                                        <!-- Section 2: Assuré -->
                                                        <section v-if="formStep === 2">
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <h5 class="mb-3"><i class="ri-user-line me-2"></i>Informations de l'assuré</h5>
                                                                    
                                                                    <div class="mb-3">
                                                                        <label class="form-label">NIU</label>
                                                                        <input 
                                                                            type="text" 
                                                                            :value="contratInfo.NIUAssure" 
                                                                            readonly
                                                                            class="form-control-plaintext"
                                                                        />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label class="form-label">Nom de l'assuré</label>
                                                                        <input 
                                                                            type="text" 
                                                                            :value="contratInfo.NomAssure" 
                                                                            readonly
                                                                            class="form-control-plaintext"
                                                                        />
                                                                    </div>

                                                                    <div class="mb-3">
                                                                        <label class="form-label">Partenaire *</label>
                                                                        <select 
                                                                            v-model="form.partenaire_id"
                                                                            :class="['form-select', { 'is-invalid': errors.partenaire_id }]"
                                                                        >
                                                                            <option value="">Sélectionnez un partenaire...</option>
                                                                            <option v-for="partenaire in partenaires" :key="partenaire.id" :value="partenaire.id">
                                                                                {{ partenaire.NomPartenaire }}
                                                                            </option>
                                                                        </select>
                                                                        <div v-if="contratInfo.partenaire" class="form-text text-success">
                                                                            <i class="ri-check-line me-1"></i>
                                                                            Partenaire actuel : <strong>{{ contratInfo.partenaire.NomPartenaire }}</strong>
                                                                        </div>
                                                                        <div class="invalid-feedback" v-if="errors.partenaire_id">
                                                                            {{ errors.partenaire_id[0] }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            
                                                            <!-- Boutons navigation Section 2 -->
                                                            <div class="d-flex justify-content-between gap-2 mt-4">
                                                                <button type="button" class="btn btn-warning" @click="formStep = 1">
                                                                    <i class="ri-arrow-left-line me-1"></i> Précédent
                                                                </button>
                                                                <button type="button" class="btn btn-success" @click="formStep = 3">
                                                                    Suivant <i class="ri-arrow-right-line ms-1"></i>
                                                                </button>
                                                            </div>
                                                        </section>

                                                        <!-- Section 3: Marchandise -->
                                                        <section v-if="formStep === 3">
                                                        <div class="row">
                                                            <div class="col-12">
                                                                <h5 class="mb-3"><i class="ri-box-3-line me-2"></i>Informations de la marchandise</h5>
                                                            </div>
                                                            
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Désignation *</label>
                                                                    <input 
                                                                        type="text" 
                                                                        v-model="form.Designation" 
                                                                        placeholder="Désignation de la marchandise"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.Designation }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.Designation">
                                                                        {{ errors.Designation[0] }}
                                                                    </div>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Nature *</label>
                                                                    <input 
                                                                        type="text" 
                                                                        v-model="form.Nature" 
                                                                        placeholder="Nature de la marchandise"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.Nature }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.Nature">
                                                                        {{ errors.Nature[0] }}
                                                                    </div>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Conditionnement *</label>
                                                                    <input 
                                                                        type="text" 
                                                                        v-model="form.Conditionnement" 
                                                                        placeholder="Type de conditionnement"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.Conditionnement }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.Conditionnement">
                                                                        {{ errors.Conditionnement[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Valeur en devise *</label>
                                                                    <input 
                                                                        type="number" 
                                                                        v-model="form.ValeurDevise" 
                                                                        placeholder="0.00"
                                                                        step="0.01"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.ValeurDevise }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.ValeurDevise">
                                                                        {{ errors.ValeurDevise[0] }}
                                                                    </div>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Unité *</label>
                                                                    <select 
                                                                        v-model="form.Unite"
                                                                        :class="[
                                                                            'form-select',
                                                                            { 'is-invalid': errors.Unite }
                                                                        ]"
                                                                    >
                                                                        <option value="">Sélectionnez...</option>
                                                                        <option value="USD">USD</option>
                                                                        <option value="EUR">EUR</option>
                                                                        <option value="XAF">XAF</option>
                                                                    </select>
                                                                    <div class="invalid-feedback" v-if="errors.Unite">
                                                                        {{ errors.Unite[0] }}
                                                                    </div>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label">Poids (kg) *</label>
                                                                    <input 
                                                                        type="number" 
                                                                        v-model.number="form.poids" 
                                                                        placeholder="0.00"
                                                                        step="0.01"
                                                                        min="0"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.poids }
                                                                        ]"
                                                                        @input="validatePoids"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.poids">
                                                                        {{ errors.poids[0] }}
                                                                    </div>
                                                                    <div class="form-text">
                                                                        <small class="text-muted">
                                                                            Valeur actuelle: <strong>{{ form.poids }}</strong> kg 
                                                                            (Type: {{ typeof form.poids }})
                                                                        </small>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Marque *</label>
                                                                    <input 
                                                                        type="text" 
                                                                        v-model="form.Marque" 
                                                                        placeholder="Marque de la marchandise"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.Marque }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.Marque">
                                                                        {{ errors.Marque[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Description du conditionnement *</label>
                                                                    <textarea 
                                                                        v-model="form.DescriptionConditionnement" 
                                                                        rows="2"
                                                                        placeholder="Description détaillée du conditionnement"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.DescriptionConditionnement }
                                                                        ]"
                                                                    ></textarea>
                                                                    <div class="invalid-feedback" v-if="errors.DescriptionConditionnement">
                                                                        {{ errors.DescriptionConditionnement[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Boutons navigation Section 3 -->
                                                        <div class="d-flex justify-content-between gap-2 mt-4">
                                                            <button type="button" class="btn btn-warning" @click="formStep = 2">
                                                                <i class="ri-arrow-left-line me-1"></i> Précédent
                                                            </button>
                                                            <button type="button" class="btn btn-success" @click="formStep = 4">
                                                                Suivant <i class="ri-arrow-right-line ms-1"></i>
                                                            </button>
                                                        </div>
                                                        </section>

                                                        <!-- Section 4: Dates & Garantie -->
                                                        <section v-if="formStep === 4">
                                                            <h5 class="mb-3"><i class="ri-calendar-line me-2"></i>Dates & Garantie</h5>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Garantie *</label>
                                                                    <select 
                                                                        v-model="form.garantie_id"
                                                                        :class="[
                                                                            'form-select',
                                                                            { 'is-invalid': errors.garantie_id }
                                                                        ]"
                                                                    >
                                                                        <option value="">Sélectionnez une garantie...</option>
                                                                                                        <option v-for="garantie in garanties" :key="garantie.id" :value="garantie.id">
                                        {{ garantie.NomGarantie }}
                                    </option>
                                                                    </select>
                                                                    <!-- Affichage de la garantie actuelle du contrat -->
                                                                    <div v-if="contratInfo.garantie" class="form-text text-success">
                                                                        <i class="ri-check-line me-1"></i>
                                    Garantie actuelle : <strong>{{ contratInfo.garantie.NomGarantie }}</strong>
                                                                    </div>
                                                                    <div class="invalid-feedback" v-if="errors.garantie_id">
                                                                        {{ errors.garantie_id[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Date de début *</label>
                                                                    <input 
                                                                        type="date" 
                                                                        v-model="form.DateDebut"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.DateDebut }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.DateDebut">
                                                                        {{ errors.DateDebut[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="mb-3">
                                                                    <label class="form-label">Date de fin *</label>
                                                                    <input 
                                                                        type="date" 
                                                                        v-model="form.DateFin"
                                                                        :class="[
                                                                            'form-control',
                                                                            { 'is-invalid': errors.DateFin }
                                                                        ]"
                                                                    />
                                                                    <div class="invalid-feedback" v-if="errors.DateFin">
                                                                        {{ errors.DateFin[0] }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Boutons navigation Section 4 -->
                                                        <div class="d-flex justify-content-between gap-2 mt-4">
                                                            <button type="button" class="btn btn-warning" @click="formStep = 3">
                                                                <i class="ri-arrow-left-line me-1"></i> Précédent
                                                            </button>
                                                            <div class="d-flex gap-2">
                                                                <button type="button" class="btn btn-secondary" @click="resetSearch">
                                                                    <i class="ri-refresh-line me-1"></i> Nouvelle recherche
                                                                </button>
                                                                <button type="submit" class="btn btn-success" :disabled="isSubmitting">
                                                                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
                                                                    <i v-else class="ri-check-line me-1"></i>
                                                                {{ isSubmitting ? 'Création...' : 'Créer l\'amendement' }}
                                                            </button>
                                                        </div>
                                                        </div>
                                                        </section>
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
</template>

<script setup>
import { UserStore } from '../../store/UserStore';
import { onMounted, ref, computed, watch, onBeforeUnmount } from 'vue'
import { useRoute } from 'vue-router'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import useAmendements from '../../composables/amendements'
import useGaranties from '../../composables/garanties'
import usePartenaires from '../../composables/partenaires'
import Footer from "../../components/layouts/Footer.vue"
import { useToast } from 'vue-toastification'

const store = UserStore();
const route = useRoute();
const role = computed(() => store.getRole)
const toast = useToast()

// Vérification des permissions pour créer des amendements
const canCreateAmendement = computed(() => {
    const userTeamId = store.user?.team_id;
    // Seuls les utilisateurs des équipes 8 et plus peuvent créer des amendements
    // Les équipes 1, 2, 3, 4, 5, 6, 7 sont restreintes
    return userTeamId && userTeamId >= 8;
});

// Détecter si on est en mode édition
const isEditMode = computed(() => route.name === 'amendements.edit')
const amendementId = computed(() => route.params.id)

const { 
    errors, 
    form, 
    isSubmitting,
    storeAmendement,
    rechercherContrat,
    fetchContratsDisponibles
} = useAmendements()

const { garanties, getGaranties } = useGaranties()
const { partenaires, getPartenaires } = usePartenaires()

const contratInfo = ref(null)
const searchLoading = ref(false)
const formStep = ref(1) // Étape du formulaire multi-step (contrat/assuré/marchandise/dates)

const contratSuggestions = ref([])
const suggestionsLoading = ref(false)
let suggestionTimer = null
let lastFetchedTerm = null

const formatContratSuggestion = (contrat) => {
    if (!contrat) {
        return ''
    }

    const montant = typeof contrat.ValeurAssurance === 'number'
        ? new Intl.NumberFormat('fr-FR', { maximumFractionDigits: 0 }).format(contrat.ValeurAssurance)
        : contrat.ValeurAssurance

    return montant ? `${contrat.NoPolice} • ${montant} XAF` : contrat.NoPolice
}

const updateContratSuggestions = (term) => {
    const normalizedTerm = (term || '').trim().toUpperCase()
    clearTimeout(suggestionTimer)

    suggestionTimer = setTimeout(async () => {
        try {
            if (normalizedTerm === lastFetchedTerm && contratSuggestions.value.length > 0) {
                return
            }

            suggestionsLoading.value = true
            const results = await fetchContratsDisponibles(normalizedTerm)
            contratSuggestions.value = results
            lastFetchedTerm = normalizedTerm
        } catch (error) {
            console.error('Erreur suggestions polices:', error)
        } finally {
            suggestionsLoading.value = false
        }
    }, 250)
}

const handleNoPoliceInput = (event) => {
    updateContratSuggestions(event.target.value)
}

const handleNoPoliceFocus = () => {
    if (!contratSuggestions.value.length) {
        updateContratSuggestions(form.value.NoPolice || '')
    }
}

watch(
    () => form.value.NoPolice,
    (newVal, oldVal) => {
        if (newVal === oldVal) {
            return
        }
        updateContratSuggestions(newVal)
    }
)

onBeforeUnmount(() => {
    clearTimeout(suggestionTimer)
})

// Initialiser le formulaire immédiatement avec des valeurs par défaut
form.value = {
    NoPolice: '',
    motif: '',
    NIU: '',
    partenaire_id: '',
    Designation: '',
    Nature: '',
    Conditionnement: '',
    ValeurDevise: '',
    Unite: 'XAF',
    poids: 0, // Initialiser comme nombre, pas comme string
    Marque: '',
    DescriptionConditionnement: '',
    garantie_id: '',
    DateDebut: '',
    DateFin: ''
}

onMounted(async () => {
    try {
        await getGaranties();
        await getPartenaires();
        
        // Si on est en mode édition, charger l'amendement existant
        if (isEditMode.value && amendementId.value) {
            await loadAmendementForEdit();
        }
    } catch (error) {
        console.error('Erreur lors du chargement des données:', error);
    }
})

const searchContrat = async () => {
    if (!form.value.NoPolice || form.value.NoPolice.length < 3) {
        return;
    }
    
    searchLoading.value = true;
    try {
        // S'assurer que les partenaires et garanties sont chargés
        if (partenaires.value.length === 0) {
            await getPartenaires();
        }
        
        if (garanties.value.length === 0) {
            await getGaranties();
        }
        
        const contrat = await rechercherContrat(form.value.NoPolice);
        
        if (contrat && contrat.id) {
            contratInfo.value = contrat;
            prefillFormWithContrat(contrat);
            formStep.value = 1; // Commencer au début du formulaire multi-step
        } else {
            toast.error('Aucun contrat trouvé avec ce numéro de police. Veuillez vérifier le numéro et réessayer.');
        }
    } catch (error) {
        console.error('Erreur lors de la recherche:', error);
        toast.error('Erreur lors de la recherche du contrat. Veuillez réessayer.');
    } finally {
        searchLoading.value = false;
    }
}

// Charger l'amendement existant pour édition
const loadAmendementForEdit = async () => {
    try {
        const response = await fetch(`/api/amendements/${amendementId.value}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`
            }
        });
        
        if (response.ok) {
            const amendement = await response.json();
            prefillFormWithAmendement(amendement);
            form.value.NoPolice = amendement.NoPolice;
            await searchContrat();
        } else {
            toast.error('Erreur lors du chargement de l\'amendement');
        }
    } catch (error) {
        console.error('Erreur lors du chargement de l\'amendement:', error);
        alert('Erreur lors du chargement de l\'amendement');
    }
}

const prefillFormWithContrat = (contrat) => {
    // Pré-remplir les champs avec les données du contrat
    form.value.NIU = contrat.NIUAssure || contrat.NIU || '';
    form.value.motif = 'Modification des données du contrat';
    
    // Utiliser l'ID du partenaire depuis la relation
    if (contrat.partenaire && contrat.partenaire.id) {
        form.value.partenaire_id = contrat.partenaire.id;
    } else if (contrat.partenaire_id) {
        form.value.partenaire_id = contrat.partenaire_id;
    } else {
        form.value.partenaire_id = '';
    }

    // Si le contrat a des marchandises, utiliser la première
    if (contrat.marchandises && contrat.marchandises.length > 0) {
        const marchandise = contrat.marchandises[0];
        
        form.value.Designation = marchandise.Designation || '';
        form.value.Nature = marchandise.Nature || '';
        form.value.Conditionnement = marchandise.Conditionnement || '';
        form.value.ValeurDevise = marchandise.ValeurDevise || '';
        form.value.Unite = marchandise.Unite || 'XAF';
        
        // Conversion du poids en nombre
        const poidsValue = marchandise.poids || 0;
        if (typeof poidsValue === 'string') {
            form.value.poids = parseFloat(poidsValue.replace(',', '.'));
        } else {
            form.value.poids = Number(poidsValue);
        }
        
        form.value.Marque = marchandise.Marque || '';
        form.value.DescriptionConditionnement = marchandise.DescriptionConditionnement || '';
    }
    
    // Utiliser la garantie du contrat
        if (contrat.garantie && contrat.garantie.id) {
            form.value.garantie_id = contrat.garantie.id;
        } else if (contrat.garantie_id) {
            form.value.garantie_id = contrat.garantie_id;
    }
    
    // Convertir les dates pour l'input HTML5
    if (contrat.DateDebut) {
        form.value.DateDebut = formatDateForInput(contrat.DateDebut);
    }
    
    if (contrat.DateFin) {
        form.value.DateFin = formatDateForInput(contrat.DateFin);
    }
    
    // Valeur d'assurance
    if (contrat.ValeurAssurance) {
        form.value.ValeurDevise = contrat.ValeurAssurance;
    }
}

const prefillFormWithAmendement = (amendement) => {
    form.value.motif = amendement.motif || '';
    form.value.NIU = amendement.NIU || '';
    form.value.partenaire_id = amendement.partenaire_id || '';
    form.value.Designation = amendement.Designation || '';
    form.value.Nature = amendement.Nature || '';
    form.value.Conditionnement = amendement.Conditionnement || '';
    form.value.ValeurDevise = amendement.ValeurDevise || '';
    form.value.Unite = amendement.Unite || '';
    
    // Conversion du poids en nombre
    const poidsValue = amendement.poids || 0;
    if (typeof poidsValue === 'string') {
        form.value.poids = parseFloat(poidsValue.replace(',', '.'));
    } else {
        form.value.poids = Number(poidsValue);
    }
    
    form.value.Marque = amendement.Marque || '';
    form.value.DescriptionConditionnement = amendement.DescriptionConditionnement || '';
    form.value.garantie_id = amendement.garantie_id || '';
    form.value.DateDebut = amendement.DateDebut || '';
    form.value.DateFin = amendement.DateFin || '';
}

const resetSearch = () => {
    contratInfo.value = null;
    formStep.value = 1; // Réinitialiser le formulaire multi-step
    form.value = {
        NoPolice: form.value.NoPolice, // Garder le numéro de police
        motif: '',
        NIU: '',
        partenaire_id: '',
        Designation: '',
        Nature: '',
        Conditionnement: '',
        ValeurDevise: '',
        Unite: 'XAF',
        poids: 0, // Initialiser comme nombre, pas comme string
        Marque: '',
        DescriptionConditionnement: '',
        garantie_id: '',
        DateDebut: '',
        DateFin: ''
    };
}

const submitForm = async () => {
    if (!contratInfo.value) {
        toast.warning('Veuillez d\'abord rechercher et sélectionner un contrat valide');
        return;
    }
    
    // Ajouter les informations du contrat à la demande
    const formData = {
        ...form.value,
        contrat_id: contratInfo.value.id,
        assure_id: contratInfo.value.assure_id || contratInfo.value.NIU,
        partenaire_id: form.value.partenaire_id
    };
    
    try {
        if (isEditMode.value) {
            // Mode édition : mettre à jour l'amendement existant
            const response = await fetch(`/api/amendements/${amendementId.value}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                body: JSON.stringify(formData)
            });
            
            if (response.ok) {
                toast.success('Amendement modifié avec succès !');
                window.location.href = '/amendements';
            } else {
                const error = await response.json();
                toast.error('Erreur lors de la modification : ' + (error.message || 'Erreur inconnue'));
            }
        } else {
            // Mode création : créer un nouvel amendement
            await storeAmendement(formData);
        }
    } catch (error) {
        console.error('Erreur lors de la soumission:', error);
        toast.error('Erreur lors de la soumission du formulaire');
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

// Validation du champ poids
const validatePoids = () => {
    if (form.value.poids !== null && form.value.poids !== undefined) {
        // S'assurer que le poids est un nombre positif
        if (isNaN(form.value.poids) || form.value.poids < 0) {
            form.value.poids = 0;
        } else {
            // Limiter à 2 décimales
            const poidsString = form.value.poids.toString();
            const decimalPlaces = poidsString.includes('.') ? poidsString.split('.')[1].length : 0;
            
            if (decimalPlaces > 2) {
                form.value.poids = Math.round(form.value.poids * 100) / 100;
            }
        }
    }
}
</script> 