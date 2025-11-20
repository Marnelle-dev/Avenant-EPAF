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
                                <!-- <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">
                                                <input type="text" class="form-control" v-model="searchQuery" @input="handInput" placeholder="Rechercher..." />
                                            </h4>
                                            <div class="flex-shrink-0">
                                                <button v-if="role == 'UtilisateurAssu'"
                                                    type="button" class="btn btn-info" data-bs-toggle="modal" 
                                                    data-bs-target=".createprime">
                                                    Nouvelle cotation
                                                </button>
                                                 <button v-if="role == 'Transitaire'"
                                                    type="button" class="btn btn-info" data-bs-toggle="modal" 
                                                    data-bs-target=".createprime">
                                                    Nouvelle cotation
                                                </button> 
                                                
                                            </div>
                                        </div>
                                        <Theloader v-if="loading"></Theloader>
                                        <div v-else class="card-body">
                                            <div class="table-responsive table-card">
                                                <table id="example" class="table table-borderless table-centered align-middle table-nowrap table-striped mb-0">
                                                    <thead class="text-muted table-light">
                                                        <tr>
                                                            <th scope="col">TAUX</th>  
                                                            <th scope="col">PRIME TOTALE</th>
                                                            <th scope="col">VALEUR MARCHANDISE</th>
                                                             <th scope="col">ASSUREUR</th>
                                                            <th scope="col">IMPORTATEUR/TRANSITAIRE</th> 
                                                            <th scope="col">ASSURE</th>
                                                            <th scope="col">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody v-if="role === 'agent-general' || role ==='courtier'">
                                                        <tr v-for="prime in primes" :key="prime.id">
                                                            <td>{{ prime.Taux }}</td>
                                                            <td>{{ prime.PrimeTotale }} XAF</td>
                                                            <td>{{ prime.ValeurAssurance }} XAF</td>
                                                            <td>{{ prime.NomPartenaire }}</td>
                                                            <td>{{ prime.Nom }}</td>
                                                            <td>{{ prime.NomAssure}} </td>
                                                           
                                                           <td v-if="role === 'agent-general' || role ==='courtier'">
                                                                <router-link :to="{ name: 'Inter.cotation', params: { id: prime.id }}" class="btn btn-warning">
                                                                   Afficher=>
                                                                </router-link> 
                                                            </td>
                                                                
                                                        </tr> 
                                                    </tbody> 
                                                    <tbody v-else-if="role === 'superviseur'">
                                                        <tr v-for="prime in primes" :key="prime.id">
                                                            <td>{{ prime.Taux }} %</td>
                                                            <td>{{ prime.PrimeTotale }} XAF</td>
                                                            <td>{{ prime.Montant }} XAF</td>
                                                            <td>{{ prime.NomPartenaire }}</td>
                                                            <td>{{ prime.Nom }} </td>
                                                            <td>{{ prime.NomAssure}} </td>
                                                            <td>
                                                                <router-link :to="{ name: 'primes.edit', params: { id: prime.id }}" class="btn btn-success">
                                                                    Afficher
                                                                </router-link>
                                                                
                                                            </td>     
                                                        </tr>
                                                    </tbody>>
                                                    <tbody v-else-if="role === 'UtilisateurAssu'">
                                                        <tr v-for="prime in primes" :key="prime.id">
                                                            <td>{{ prime.Taux }}</td>
                                                            <td>{{ prime.PrimeTotale }} XAF</td>
                                                            <td>{{ prime.ValeurAssurance }} XAF</td>
                                                            <td>{{ prime.NomPartenaire }}</td>
                                                            <td>{{ prime.Nom}} </td>
                                                             <td>{{ prime.NomAssure}} </td>
                                                            <td>
                                                                <router-link :to="{ name: 'primes.edit', params: { id: prime.id }}" class="btn btn-success">
                                                                    Afficher
                                                                </router-link>
                                                            </td>     
                                                        </tr>
                                                    </tbody>
                                                    
                                                    <tbody v-else>
                                                        <tr v-for="prime in primes" :key="prime.id">
                                                            <td>{{ prime.Taux }}</td>
                                                            <td>{{ prime.PrimeTotale }} XAF</td>
                                                            <td>{{ prime.ValeurAssurance }} XAF</td>
                                                            <td>{{ prime.NomPartenaire }}</td>
                                                            <td>{{ prime.Nom}} </td>
                                                             <td>{{ prime.NomAssure}} </td>
                                                          
                                                            <td>
                                                                <router-link :to="{ name: 'primes.edit', params: { id: prime.id }}" class="btn btn-success">
                                                                    Afficher
                                                                </router-link>
                                                                
                                                            </td>     
                                                        </tr>
                                                    </tbody> 
                                                </table>
                                                 
                                                <div>
                                                <button class="btn btn-info m-2"  @click="goToPage(currentPage - 1)" :disabled="currentPage === 1">Précédent</button>
                                                <span class="btn btn-primary btn-icon">{{ currentPage }}</span>
                                                <button class="btn btn-info m-2" @click="goToPage(currentPage + 1)" :disabled="currentPage === totalPages">Suivant</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div> <!-- end row-->

                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="card">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">
                                                <!-- <input type="text" class="form-control" v-model="searchQuery" @input="handInput" placeholder="Rechercher..." /> -->
                                            </h4>
                                            <div class="flex-shrink-0"> 
                                            </div>
                                        </div>
                                        <div class="card-body">
                                           <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                        <div v-if="errors">
                            <div v-for="(v, k) in errors" :key="k" style="color:red; font-bold">
                                <p v-for="error in v" :key="error" class="text-sm">
                                    {{ error }}
                                </p>
                            </div>
                        </div>
                        <nav>
                            <div class="step-arrow-nav mb-4">
                                <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                        type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                        :class="{'active': step == 1 }">TYPE PARTENAIRE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                        type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                        :class="{'active': step == 2 }">VOYAGE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 3 }">MARCHANDISE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 4 }">CONTRAT</button>
                                    </li>
                                     <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 5 }">PARTENAIRES</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 6}" aria-selected="false">RESUME</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>
                        <form v-on:submit.prevent="saveContrat">
                        <section v-if="step ==1">
                             <div class="row">
                               
                           
                            <div class="col-xl-6 mb-3" style="size:40px;">
                            <label for="type" class="form-label">Assuré <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.NIU"
                                :options="assures"
                                :reduce="assure => assure.NIU"
                                @search="getAssureList"
                                label="Nom"
                                placeholder="Le nom de l'assuré(Importateur bénéficiaire)"/> 
                            </div>

                            <div class="col-xl-6 mb-3" style="size:40px;">
                            <label for="type" class="form-label">Type de Partenaire <span class="text-danger">*</span></label>
                                <select name="type_assure_id"
                                class="form-control js-example-basic-single" v-model="form.partenaire">
                                <option value="">Choisir le Type de Partenaire</option>
                                <option value="2">COMPAGNIE D'ASSURANCES</option>
                                <option value="4">AGENT GENERAL</option>
                                <option value="5">COURTIER D'ASSURANCE</option>
                                </select>
                            </div>
                         </div>
                        </section>
                        <section v-if="step ==2">
                        <div class="row mt-4">
                            <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Mode de transport <span class="text-danger">*</span></label>
                                <select name="module_id" class="form-control js-example-basic-single" v-model="form.module_id">
                                    <option value="">Choisir le mode de transport</option>
                                <option v-for="mod in modules" :key="mod.id" :value="mod.id">{{ mod.Description }}</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getPorts"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart A<span class="text-danger">*</span></label>
                                 <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getAeroports"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getFleuves"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getCorridors"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options="ports"
                                :reduce="port => port.Code"
                                label="Description"
                                placeholder="Choisir le port d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGPNR">PORT DE POINTE-NOIRE</option>
                                </select>
                            </div> 
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options="aeroports"
                                :reduce="aeroport => aeroport.Code"
                                label="Description"
                                placeholder="Choisir l'aeroport d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="BZV">AEROPORT DE BRAZZAVILLE</option>
                                <option value="PNR">AEROPORT DE POINTE-NOIRE</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Fleuve de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options=" fleuves"
                                :reduce=" fleuve => fleuve.Code"
                                label="Description"
                                placeholder="Choisir le lieu d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Fleuve de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGBZV">BRAZZAVILLE</option>
                                <option value="CGOUE">OUESSO</option>
                                <option value="CGION">IMPFONDO</option>
                                <option value="CGMOS">MOSSAKA</option>
                                <option value="CGOUE">CGOYO</option>
                                </select>
                            </div> 
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Point d'embarquement<span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="form.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="cor in corridors" :key="cor.ID" :value="cor.Code">{{ cor.Code }} - {{ cor.Description }}</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Point de débarquement<span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="COR1">Brazzaville - Yaoundé</option>
                                <option value="COR2">Pointe Noire - Cabinda</option>
                                <option value="COR4">Brazzaville - Pointe Noire - Libreville</option>
                                <option value="COR5">Brazzaville - Pointe Noire - Frontière RDC</option>
                                </select>
                            </div> 
                            <div class="col-xl-6 mb-3">
                            <label for="LieuSejour" class="form-label">Lieu du transit: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="LieuSejour"
                                placeholder="Lieu du Sejour"
                                v-model="form.LieuSejour">
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="AssureNIU" class="form-label">Durée du transit (en jour)<span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="DureeSejour"
                                placeholder="Durée du Séjour"
                                v-model="form.DureeSejour" required>
                            </div>                    
                            <div class="col-xl-6 mb-3">
                            <label for="NomTransporteur" class="form-label">Nom du Transporteur: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomTransporteur"
                                placeholder="Nom du Transporteur" 
                                v-model="form.NomTransporteur" required>
                            </div>
                            <div v-if="form.module_id == '4'  || form.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">Nom du Navire <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="Nom du Navire"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">numéro de vol <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="numéro de vol"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">immatriculation véhicule<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder=" immatriculation véhicule"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '4' || form.module_id == '2'"  class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">Type du Navire <span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le type de navire</option>
                                <option value="Cargos polyvalents">Cargos polyvalents </option>
                                <option value="Porte-conteneurs">Porte-conteneurs</option>
                                <option value="Vraquiers">Vraquiers</option>
                                <option value="rouliers (Ro-Ro)">rouliers (Ro-Ro)</option>
                                <option value="Con-Ro">Navires Con-Ro</option>
                                <option value="Frigorifiques">Frigorifiques</option>
                                <option value="Pétroliers">Pétroliers</option>
                                <option value="Chimiquiers">Chimiquiers</option>
                                <option value="Gaziers ou méthaniers">Gaziers ou méthaniers</option>
                                <option value="Frigorifiques">Frigorifiques</option>
                                <option value="Pétroliers">Pétroliers</option>
                                </select>
                            </div>

                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label"> Type d'avion<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le type d'avion</option>
                                <option value="Cargo">Cargo</option>
                                <option value="charter">charter</option>
                                <option value="Airbus A320">Airbus A320</option>
                                <option value="Boeing 737">Boeing 737</option>
                                <option value="Boeing 747 Cargo">Boeing 747 Cargo</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>

                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">  Type de véhicule<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le  type de véhicule</option>
                                <option value="semi-remorque">semi-remorque</option>
                                <option value="camion citerne">camion citerne</option>
                                <option value="Fourgon">Fourgon</option>
                                <option value="camion à benne">camion à benne</option>
                                <option value="autres véhicules utilitaires">autres véhicules utilitaires</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>
                        </div>
                        </section>
                        <section v-if="step ==3">
                        <div class="row  mt-4">
                                <div class="col-xl-6 mb-3">
                                <label for="AssureAdresse" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Designation"
                                    placeholder="Designation"
                                    v-model="form.Designation" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Nature" class="form-label">Nature <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Nature"
                                    placeholder="Nature"
                                    v-model="form.Nature" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Specifictes" class="form-label">Spécificités(fragilité, périsables, dangérosité...) <span class="text-danger">*</span></label>
                                <select class="form-control" id="Specifictes"
                                    v-model="form.Specifictes" required>
                                    <option value="">Choisir la Spécificté</option>
                                    <option value="Aucune spécification">Aucune spécification </option>
                                    <option value="Fragile">Fragile</option>
                                    <option value="Dangereux">Dangereux</option>
                                    <option value="Périssable">Périssable</option>
                                    <option value="Sensible au choc">Sensible au choc</option>
                                    <option value="Sensible à l’eau">Sensible à l’eau</option>
                                    <option value="Sensible à la lumière">Sensible à la lumière</option>
                                    <option value="Flexible">Flexible</option>
                                    <option value="Pondéreux">Pondéreux</option>
                                    <option value="Volumineux">Volumineux</option>
                                    <option value="Autres">Autres</option>
                                </select>  
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Conditionnement" class="form-label">Conditionnement <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Conditionnement"
                                    placeholder="Conditionnement"
                                    v-model="form.Conditionnement" required>
                                </div>  
                                <div class="col-xl-3 mb-3">
                                <label for="valeur" class="form-label">Valeur Devise <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Prix"
                                    placeholder="Valeur de la marchandise"
                                    v-model="form.ValeurDevise" required>
                                </div>
                                <div class="col-xl-3 mb-3">
                                <label for="valeur" class="form-label">Devise<span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Unite"
                                :options="devises"
                                :reduce="dev => dev.id"
                                @blur="getChanges"
                                label="Code"
                                placeholder="Choisir la dévise"/>
                                </div>
                                <!--  <div class="col-xl-2 mb-3">
                                <label for="valeur" class="form-label">Valeur FCFA <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Prix"
                                    placeholder="Valeur de la marchandise"
                                    v-model="form.Valeur" required>
                                </div>  -->
                                <div class="col-xl-6 mb-3">
                                <label for="poids" class="form-label">Masse en Kg<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="poids"
                                    placeholder="le Poids en kg"
                                    v-model="form.poids" required>
                                </div>
                                 <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Feuille de route<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero de la feuille de route" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">numéro LTA<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero LTA" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="form.module_id == '4' || form.module_id == '2'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Numero BL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero BL" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Marque"
                                    placeholder="Marque"
                                    v-model="form.Marque" required>
                                </div>  
                                <div class="col-xl-12 mb-3">
                                <label for="DescriptionConditionnement" class="form-label">Description Conditionnement <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="DescriptionConditionnement" rows="5"
                                    placeholder="Description du conditionnement ici ..."
                                    v-model="form.DescriptionConditionnement" required></textarea> 
                                </div>  
                        </div>
                        </section>
                        <section v-if="step ==4">
                        <div class="row mt-4">
                           
                            <div class="col-xl-6 mb-3">
                                <label for="username" class="form-label">Date du Debut<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateDebut"
                                placeholder="DateDebut" required
                                v-model="form.DateDebut">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="DateFin" class="form-label">Date de fin:<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateFin"
                                placeholder="Date de fin" required
                                v-model="form.DateFin">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="Duree" class="form-label">Durée <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Duree"
                                placeholder="Durée" readonly
                                v-model="form.Duree">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="TypeContrat" class="form-label">Type Contrat <span class="text-danger">*</span></label>
                                
                                 <select name="TypeContrat" class="form-control" v-model="form.TypeContrat">
                                <option value="">Choisir le type de contrat</option>
                                <option value="Police au voyage">Police au voyage</option>
                                <option value="Police d’abonnement">Police d’abonnement</option>
                                <option value="Police à alimenter">Police à alimenter</option>
                                </select>
                               
                            </div>
                             <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Garanties <span class="text-danger">*</span></label>
                                <select name="garantie_id"
                                class="form-control" v-model="form.garantie_id">
                                <option value="">Choisir la Garantie</option>
                                <option v-for="gar in garanties" :key="gar.id" :value="gar.id">{{ gar.NomGarantie }}  ({{ gar.Taux  }}%)</option>
                                </select>
                            </div>
                            <div v-if="form.garanties == 'Autres'" class="col-xl-6 mb-3">
                                <label for="Autres risques" class="form-label">Autres risques:<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Autres risques"
                                placeholder="Autres risques" required
                                v-model="form.AutreGaranties"
                                >
                            </div>
                            
                        </div>
                        </section>
                        <section v-if="step ==5">
                        <div class="row mt-4">
                            <div v-if="form.partenaire == '2'">
                            <label for="type" class="form-label">Compagnies d'assurances <span class="text-danger">*</span></label>
                             <div v-for="part in partenaires" :key="part.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="part.id"
                                v-bind:value="part.id" v-model="form.partenaire_id">
                                <label class="form-check-label" v-bind:for="part.id">
                                    {{ part.NomPartenaire }}
                                </label>
                            </div>
                            </div>
                            <div v-if="form.partenaire == '4'">
                            <label for="type" class="form-label">Agents generaux <span class="text-danger">*</span></label>
                             <div v-for="agent in agents" :key="agent.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="agent.id"
                                v-bind:value="agent.id" v-model="form.intermediaire">
                                    <label class="form-check-label" v-bind:for="agent.id">
                                    {{ agent.NomPartenaire }}
                                </label>
                            </div>
                             </div>
                             <div v-if="form.partenaire == '5'">
                            <label for="type" class="form-label">Courtiers d'assurances<span class="text-danger">*</span></label>
                            <div v-for="courtier in courtiers" :key="courtier.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="courtier.id"
                                v-bind:value="courtier.id" v-model="form.intermediaire">
                                <label class="form-check-label" v-bind:for="courtier.id">
                                {{ courtier.NomPartenaire }}
                                </label>
                            </div>
                            </div>
                            <hr>
                            <div class="col-xl-6 mb-3">
                                <label for="file" class="form-label">Facture de la marchandise<span class="text-danger">*</span></label>
                                <input type="file" name="document" class="form-control" @change="onFileChange">
                            </div>
                        </div>
                        </section>
                        <section v-if="step ==6">
                        <div class="mt-4">
                            <div class="text-center mt-2">      
                            <!-- <p class="text-muted"><b>RECAPITULATIF DE VOTRE SAISIE</b></p> -->
                            </div>                          
                            <div class="p-2 mt-1"> 
                            
                            </div>
                        </div>
                        <div class="p-2 mt-1">
                            <!-- <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button> -->
                            <button type="submit" class="btn w-100 btn-success" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>SOUMETTRE LA DEMANDE</span>
                            </button></div>
                        </section>                   
                        </form>
                        </div>               
                    <div class="flex items-center justify-content-between"
                    >
                    <button v-on:click="previewStep" class="btn btn-primary"
                    type="submit" v-if="step > 1">
                        <i class="ri-arrow-left-line align-middle ms-1"></i>
                        Précedent
                        </button>
                    <button v-on:click="nextStep" class="btn btn-primary"
                    style="float: inline-end;" type="submit" v-if="step <6">
                        Suivant 
                        <i class="ri-arrow-right-line align-middle ms-1"></i>
                    </button>
                    </div>
                </div>
                    </div>  
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div> <!-- end .h-100-->
                    </div>
                </div>
            </div>
        </div>
        
    <div class="modal fade createprime" tabindex="-1" aria-labelledby="createprime" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content ">
                <div class="modal-header p-3 bg-soft-info">
                    <h5 class="modal-title" id="createprime">Demande de cotation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-0 mt-sm-1 pt-sm-1">            
                        <div class="card-body p-0">
                        <div v-if="errors">
                            <div v-for="(v, k) in errors" :key="k" style="color:red; font-bold">
                                <p v-for="error in v" :key="error" class="text-sm">
                                    {{ error }}
                                </p>
                            </div>
                        </div>
                        <nav>
                            <div class="step-arrow-nav mb-4">
                                <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                        type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                        :class="{'active': step == 1 }">TYPE PARTENAIRE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-gen-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-gen-info"
                                        type="button" role="tab" aria-controls="steparrow-gen-info" aria-selected="true"
                                        :class="{'active': step == 2 }">VOYAGE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 3 }">MARCHANDISE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 4 }">CONTRAT</button>
                                    </li>
                                     <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 5 }">PARTENAIRES</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 6}" aria-selected="false">RESUME</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>
                        <form v-on:submit.prevent="saveContrat">
                        <section v-if="step ==1">
                             <div class="row">
                               
                           
                            <div class="col-xl-6 mb-3" style="size:40px;">
                            <label for="type" class="form-label">Assuré <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.NIU"
                                :options="assures"
                                :reduce="assure => assure.NIU"
                                @search="getAssureList"
                                label="Nom"
                                placeholder="Le nom de l'assuré(Importateur bénéficiaire)"/> 
                            </div>

                            <div class="col-xl-6 mb-3" style="size:40px;">
                            <label for="type" class="form-label">Type de Partenaire <span class="text-danger">*</span></label>
                                <select name="type_assure_id"
                                class="form-control js-example-basic-single" v-model="form.partenaire">
                                <option value="">Choisir le Type de Partenaire</option>
                                <option value="2">COMPAGNIE D'ASSURANCES</option>
                                <option value="4">AGENT GENERAL</option>
                                <option value="5">COURTIER D'ASSURANCE</option>
                                </select>
                            </div>
                         </div>
                        </section>
                        <section v-if="step ==2">
                        <div class="row mt-4">
                            <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Mode de transport <span class="text-danger">*</span></label>
                                <select name="module_id" class="form-control js-example-basic-single" v-model="form.module_id">
                                    <option value="">Choisir le mode de transport</option>
                                <option v-for="mod in modules" :key="mod.id" :value="mod.id">{{ mod.Description }}</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getPorts"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart A<span class="text-danger">*</span></label>
                                 <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getAeroports"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getFleuves"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                             <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getCorridors"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/>
                            </div>  
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options="ports"
                                :reduce="port => port.Code"
                                label="Description"
                                placeholder="Choisir le port d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGPNR">PORT DE POINTE-NOIRE</option>
                                </select>
                            </div> 
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options="aeroports"
                                :reduce="aeroport => aeroport.Code"
                                label="Description"
                                placeholder="Choisir l'aeroport d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="BZV">AEROPORT DE BRAZZAVILLE</option>
                                <option value="PNR">AEROPORT DE POINTE-NOIRE</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Fleuve de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="form.LieuChargement"
                                :options=" fleuves"
                                :reduce=" fleuve => fleuve.Code"
                                label="Description"
                                placeholder="Choisir le lieu d'embarquement"/>
                            </div>
                            <div v-if="form.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Fleuve de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGBZV">BRAZZAVILLE</option>
                                <option value="CGOUE">OUESSO</option>
                                <option value="CGION">IMPFONDO</option>
                                <option value="CGMOS">MOSSAKA</option>
                                <option value="CGOUE">CGOYO</option>
                                </select>
                            </div> 
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Point d'embarquement<span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="form.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="cor in corridors" :key="cor.ID" :value="cor.Code">{{ cor.Code }} - {{ cor.Description }}</option>
                                </select>
                            </div>
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Point de débarquement<span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="form.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="COR1">Brazzaville - Yaoundé</option>
                                <option value="COR2">Pointe Noire - Cabinda</option>
                                <option value="COR4">Brazzaville - Pointe Noire - Libreville</option>
                                <option value="COR5">Brazzaville - Pointe Noire - Frontière RDC</option>
                                </select>
                            </div> 
                            <div class="col-xl-6 mb-3">
                            <label for="LieuSejour" class="form-label">Lieu du transit: <span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="LieuSejour"
                                placeholder="Lieu du Sejour"
                                v-model="form.LieuSejour">
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="AssureNIU" class="form-label">Durée du transit (en jour)<span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="DureeSejour"
                                placeholder="Durée du Séjour"
                                v-model="form.DureeSejour" required>
                            </div>                    
                            <div class="col-xl-6 mb-3">
                            <label for="NomTransporteur" class="form-label">Nom du Transporteur: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomTransporteur"
                                placeholder="Nom du Transporteur" 
                                v-model="form.NomTransporteur" required>
                            </div>
                            <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">Nom du Navire <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="Nom du Navire"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">numéro de vol <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="numéro de vol"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">immatriculation véhicule<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder=" immatriculation véhicule"
                                v-model="form.NomNavire" required>
                            </div>
                            <div v-if="form.module_id == '4'"  class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">Type du Navire <span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le type de navire</option>
                                <option value="Cargos polyvalents">Cargos polyvalents </option>
                                <option value="Porte-conteneurs">Porte-conteneurs</option>
                                <option value="Vraquiers">Vraquiers</option>
                                <option value="rouliers (Ro-Ro)">rouliers (Ro-Ro)</option>
                                <option value="Con-Ro">Navires Con-Ro</option>
                                <option value="Frigorifiques">Frigorifiques</option>
                                <option value="Pétroliers">Pétroliers</option>
                                <option value="Chimiquiers">Chimiquiers</option>
                                <option value="Gaziers ou méthaniers">Gaziers ou méthaniers</option>
                                <option value="Frigorifiques">Frigorifiques</option>
                                <option value="Pétroliers">Pétroliers</option>
                                </select>
                            </div>

                            <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label"> Type d'avion<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le type d'avion</option>
                                <option value="Cargo">Cargo</option>
                                <option value="charter">charter</option>
                                <option value="Airbus A320">Airbus A320</option>
                                <option value="Boeing 737">Boeing 737</option>
                                <option value="Boeing 747 Cargo">Boeing 747 Cargo</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>

                            <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">  Type de véhicule<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="form.TypeNavire">
                                <option value="">Choisir le  type de véhicule</option>
                                <option value="semi-remorque">semi-remorque</option>
                                <option value="camion citerne">camion citerne</option>
                                <option value="Fourgon">Fourgon</option>
                                <option value="camion à benne">camion à benne</option>
                                <option value="autres véhicules utilitaires">autres véhicules utilitaires</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>
                        </div>
                        </section>
                        <section v-if="step ==3">
                        <div class="row  mt-4">
                                <div class="col-xl-6 mb-3">
                                <label for="AssureAdresse" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Designation"
                                    placeholder="Designation"
                                    v-model="form.Designation" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Nature" class="form-label">Nature <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Nature"
                                    placeholder="Nature"
                                    v-model="form.Nature" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Specifictes" class="form-label">Spécificités(fragilité, périsables, dangérosité...) <span class="text-danger">*</span></label>
                                <select class="form-control" id="Specifictes"
                                    v-model="form.Specifictes" required>
                                    <option value="">Choisir la Spécificté</option>
                                    <option value="Aucune spécification">Aucune spécification </option>
                                    <option value="Fragile">Fragile</option>
                                    <option value="Dangereux">Dangereux</option>
                                    <option value="Périssable">Périssable</option>
                                    <option value="Sensible au choc">Sensible au choc</option>
                                    <option value="Sensible à l’eau">Sensible à l’eau</option>
                                    <option value="Sensible à la lumière">Sensible à la lumière</option>
                                    <option value="Flexible">Flexible</option>
                                    <option value="Pondéreux">Pondéreux</option>
                                    <option value="Volumineux">Volumineux</option>
                                    <option value="Autres">Autres</option>
                                </select>  
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Conditionnement" class="form-label">Conditionnement <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Conditionnement"
                                    placeholder="Conditionnement"
                                    v-model="form.Conditionnement" required>
                                </div>  
                                <div class="col-xl-4 mb-3">
                                <label for="valeur" class="form-label">Valeur en Devise <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Prix"
                                    placeholder="Valeur de la marchandise en devise"
                                    v-model="form.ValeurDevise" required>
                                </div>
                                <div class="col-xl-2 mb-3">
                                <label for="valeur" class="form-label">Devise<span class="text-danger">*</span></label>
                                <select name="garantie_id"
                                class="form-control" v-model="form.madevise">
                                <option value="">La dévise</option>
                                <!-- <option v-for="dev in devises" :key="dev.id" :value="dev.id">{{ dev.Nom }} - {{ dev.Code }}</option> -->
                                </select>
                                </div> 
                                <div class="col-xl-6 mb-3">
                                <label for="poids" class="form-label">Masse en Kg<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="poids"
                                    placeholder="le Poids en kg"
                                    v-model="form.poids" required>
                                </div>
                                 <div v-if="form.module_id == '1'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Feuille de route<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero de la feuille de route" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="form.module_id == '3'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">numéro LTA<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero LTA" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="form.module_id == '4'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Numero BL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero BL" v-model="form.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Marque"
                                    placeholder="Marque"
                                    v-model="form.Marque" required>
                                </div>  
                                <div class="col-xl-12 mb-3">
                                <label for="DescriptionConditionnement" class="form-label">Description Conditionnement <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="DescriptionConditionnement" rows="5"
                                    placeholder="Description du conditionnement ici ..."
                                    v-model="form.DescriptionConditionnement" required></textarea> 
                                </div>  
                        </div>
                        </section>
                        <section v-if="step ==4">
                        <div class="row mt-4">
                           
                            <div class="col-xl-6 mb-3">
                                <label for="username" class="form-label">Date du Debut<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateDebut"
                                placeholder="DateDebut" required
                                v-model="form.DateDebut">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="DateFin" class="form-label">Date de fin:<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateFin"
                                placeholder="Date de fin" required
                                v-model="form.DateFin">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="Duree" class="form-label">Durée <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Duree"
                                placeholder="Durée" readonly
                                v-model="form.Duree">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="TypeContrat" class="form-label">Type Contrat <span class="text-danger">*</span></label>
                                
                                 <select name="TypeContrat" class="form-control" v-model="form.TypeContrat">
                                <option value="">Choisir le type de contrat</option>
                                <option value="Police au voyage">Police au voyage</option>
                                <option value="Police d’abonnement">Police d’abonnement</option>
                                <option value="Police à alimenter">Police à alimenter</option>
                                </select>
                               
                            </div>
                             <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Garanties <span class="text-danger">*</span></label>
                                <select name="garantie_id"
                                class="form-control" v-model="form.garantie_id">
                                <option value="">Choisir la Garantie</option>
                                <option v-for="gar in garanties" :key="gar.id" :value="gar.id">{{ gar.NomGarantie }}  ({{ gar.Taux  }}%)</option>
                                </select>
                            </div>
                            <div v-if="form.garanties == 'Autres'" class="col-xl-6 mb-3">
                                <label for="Autres risques" class="form-label">Autres risques:<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Autres risques"
                                placeholder="Autres risques" required
                                v-model="form.AutreGaranties"
                                >
                            </div>
                            
                        </div>
                        </section>
                        <section v-if="step ==5">
                        <div class="row mt-4">
                            <div v-if="form.partenaire == '2'">
                            <label for="type" class="form-label">Compagnies d'assurances <span class="text-danger">*</span></label>
                             <div v-for="part in partenaires" :key="part.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="part.id"
                                v-bind:value="part.id" v-model="form.partenaire_id">
                                <label class="form-check-label" v-bind:for="part.id">
                                    {{ part.NomPartenaire }}
                                </label>
                            </div>
                            </div>
                            <div v-if="form.partenaire == '4'">
                            <label for="type" class="form-label">Agents generaux <span class="text-danger">*</span></label>
                             <div v-for="agent in agents" :key="agent.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="agent.id"
                                v-bind:value="agent.id" v-model="form.intermediaire">
                                    <label class="form-check-label" v-bind:for="agent.id">
                                    {{ agent.NomPartenaire }}
                                </label>
                            </div>
                             </div>
                             <div v-if="form.partenaire == '5'">
                            <label for="type" class="form-label">Courtiers d'assurances<span class="text-danger">*</span></label>
                            <div v-for="courtier in courtiers" :key="courtier.id" class="form-check form-check-success mb-3 col-xl-4">
                                <input class="form-check-input radio-large" type="radio" v-bind:id="courtier.id"
                                v-bind:value="courtier.id" v-model="form.intermediaire">
                                <label class="form-check-label" v-bind:for="courtier.id">
                                {{ courtier.NomPartenaire }}
                                </label>
                            </div>
                            </div>
                            <hr>
                            <div class="col-xl-6 mb-3">
                                <label for="file" class="form-label">Facture de la marchandise<span class="text-danger">*</span></label>
                                <input type="file" name="document" class="form-control" @change="onFileChange">
                            </div>
                        </div>
                        </section>
                        <section v-if="step ==6">
                        <div class="mt-4">
                            <div class="text-center mt-2">      
                            <!-- <p class="text-muted"><b>RECAPITULATIF DE VOTRE SAISIE</b></p> -->
                            </div>                          
                            <div class="p-2 mt-1"> 
                            
                            </div>
                        </div>
                        <div class="p-2 mt-1">
                            <!-- <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button> -->
                            <button type="submit" class="btn w-100 btn-success" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>SOUMETTRE LA DEMANDE</span>
                            </button></div>
                        </section>                   
                        </form>
                        </div>               
                    <div class="flex items-center justify-content-between"
                    >
                    <button v-on:click="previewStep" class="btn btn-primary"
                    type="submit" v-if="step > 1">
                        <i class="ri-arrow-left-line align-middle ms-1"></i>
                        Précedent
                        </button>
                    <button v-on:click="nextStep" class="btn btn-primary"
                    style="float: inline-end;" type="submit" v-if="step <6">
                        Suivant 
                        <i class="ri-arrow-right-line align-middle ms-1"></i>
                    </button>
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
import { reactive, onMounted, ref, toRefs, computed, watch } from 'vue';
//import Select2 from 'vue3-select2-component';
//import 'select2';
//import Select2Component from '@/components/Select2Component.vue';
import { parseISO, differenceInDays } from 'date-fns';
import { UserStore } from '../../store/UserStore';

import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Theloader from "../../components/Theloader.vue";
import usePrimes from '../../composables/primes'
import useContrats from '../../composables/contrats'
import useMarchandises from '../../composables/Marchandises'
import useTransports  from '../../composables/transports'
import useModules  from '../../composables/modules'
import useGaranties  from '../../composables/garanties'
import usePartenaires  from '../../composables/partenaires'
import Footer from "../../components/layouts/Footer.vue"
const store = UserStore();
const role = computed(() => store.getRole)

const step = ref(1);
const fileInput = ref(null);

const form = reactive({
    NIU:'',	
    Duree: '',
    Paysdepart:'',
    LieuSejour:'',
    DureeSejour: '',
    NomTransporteur:'',
    NomNavire:'',
    TypeNavire:'',
    TypeTransport:'',
    LieuChargement: '',
    LieuDechargement:'',
    module_id:'',
    Designation:'',
    Nature: '',
    DateDebut:'',
    DateFin: '',
    madevise: '',
    Specifictes:'',
    Conditionnement:'',
    DescriptionConditionnement:'',
    ValeurDevise: '',
    ValeurFCFA: '',
    Unite: '',
    poids:'',
    NumeroBL:'',
    Marque:'',
    garantie_id: '',
    partenaire_id:'',
    TypeContrat:'',
    Conditionnement:'',
    DescriptionConditionnement: '',
    intermediaire: '',
    document:null
});

let debounceTimer = null;

const maxCharacters = 25

const onFileChange = (e) => {
      form.document = e.target.files[0];
    };

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

const { devises, assures, search, loading, getAssureList,  getDevises, getChanges, change } = usePrimes()

onMounted(() => {
      getDevises()
    })
//onMounted(getAssures)

const { errors, contrats, getContrats,  storeContrat, isSubmitting } = useContrats()
const {marchandises, getMarchandises } = useMarchandises()
const {partenaires, agents, courtiers, getPartenaires } = usePartenaires()
const { pays,
        ports,
        fleuves,
        aeroports,
        corridors,
        getPays,
        getPorts,
        getFleuves,
        getAeroports,
        getCorridors } = useTransports()
const {modules, getModules } = useModules()
const {garanties, getGaranties} = useGaranties()
onMounted(getContrats)
onMounted(getPartenaires)
onMounted(getModules)
onMounted(getMarchandises)
//onMounted(getRoutenationales)
onMounted(getPays)

onMounted(getGaranties)

const saveContrat = async () => {
   // await storeContrat({ ...form});

   const formData = new FormData();
    
    //formData.append('NomAssure', form.NomAssure);
    formData.append('NIU', form.NIU);
    formData.append('Duree', form.Duree);
    formData.append('Duree', form.Duree);
    formData.append('Paysdepart', form.Paysdepart);
    formData.append('LieuSejour', form.LieuSejour);
    formData.append('DureeSejour', form.DureeSejour);
    formData.append('NomTransporteur', form.NomTransporteur);
    formData.append('NomNavire', form.NomNavire);
    formData.append('TypeNavire', form.TypeNavire);
    formData.append('TypeTransport', form.TypeTransport);
    formData.append('LieuChargement', form.LieuChargement);
    formData.append('LieuDechargement', form.LieuDechargement);
    formData.append('module_id', form.module_id);
    formData.append('Designation', form.Designation);
    formData.append('Nature', form.Nature);
    formData.append('DateDebut', form.DateDebut);
    formData.append('DateFin', form.DateFin);
    formData.append('Specifictes', form.Specifictes);
    formData.append('Conditionnement', form.Conditionnement);
    formData.append('DescriptionConditionnement', form.DescriptionConditionnement);
    formData.append('ValeurDevise', form.ValeurDevise);
    formData.append('ValeurFCFA', form.ValeurFCFA);
    formData.append('Unite', form.Unite);
    formData.append('poids', form.poids);
    formData.append('NumeroBL', form.NumeroBL);
    formData.append('Marque', form.Marque);
    formData.append('garantie_id', form.garantie_id);
    formData.append('partenaire_id', form.partenaire_id);
    formData.append('TypeContrat', form.TypeContrat);
    formData.append('intermediaire', form.intermediaire);
    if (form.document) {
      formData.append('document', form.document);
    }
    
    //formData.append('partenaire_id', JSON.stringify(form.partenaire_id));
    await storeContrat(formData);

    resetForm();
}  


function handleInput(event) {
      const inputValue = event.target.value;
      if (inputValue.length > maxCharacters) {
        event.target.value = inputValue.slice(0, maxCharacters);
        form.NumeroBL = inputValue.slice(0, maxCharacters);
      } else {
        form.NumeroBL = inputValue;
      }
    }

const duree = computed(() => {
      if (form.DateDebut && form.DateFin) {
        const dateDebut = parseISO(form.DateDebut);
        const dateFin = parseISO(form.DateFin);
        //return differenceInDays(dateDebut, dateFin);
         return differenceInDays(dateFin, dateDebut);
      }
      return null;
    });

    // Écoute les changements sur les dates et met à jour la durée en conséquence
    watch(
      [() => form.DateDebut, () => form.DateFin],
      () => {
        form.Duree = duree.value;
      },
    );

const previewStep = () => {
    step.value--;
}

const nextStep = () => {
    step.value++;
}


const moduleOptions = modules.value.map(module => ({
  id: module.id,
  text: module.Description
}));

watch(() => form.Paysdepart, (newValue) => {
      // Appelez votre fonction getPorts() ici ou effectuez toute autre action nécessaire
      getPorts(newValue);
      getAeroports(newValue);
      getFleuves(newValue);
      getCorridors(newValue);
      getChanges(newValue);
    });

   
/*  const handleSearch = (search) => {
      // Ne fait rien ici, le watcher se charge de l'appel à l'API
};
    
 watch(form, (newValue) => {
      const searchValue = newValue.Nom || '';
      getAssureList(searchValue);
    });
 */

// Gérer l'événement d'entrée de texte avec un délai de debounce
 const handInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getPrimes();
   }, 600); // Délai de 300 millisecondes (ajustez selon vos besoins)
 };

 
const resetForm = () => {
    form.NIU ='';	
    form.Duree = '';
    form.Paysdepart ='';
    form.LieuSejour ='';
    form.DureeSejour = '';
    form.NomTransporteur ='';
    form.NomNavire ='';
    form.TypeNavire ='';
    form.LieuChargement ='';
    form.LieuDechargement ='';
    form.module_id ='';
    form.Designation ='';
    form.Nature = '';
    form.DateDebut ='';
    form.DateFin ='';
    form.Specifictes ='';
    form.Conditionnement ='';
    form.DescriptionConditionnement ='';
    form.Valeur = '';
    form.madevise = '';
    form.poids ='';
    form.NumeroBL ='';
    form.Marque ='';
    form.garantie_id = '';
    form.partenaire_id ='';
    form.TypeContrat = '';
    form.Conditionnement ='';
    form.DescriptionConditionnement = '';
    form.intermediaire = '';
    form.document = ''
};


  // formData.append('partenaire_id', JSON.stringify(form.partenaire_id)); 
    
</script>

<style scoped>
/* Ajoutez cette règle CSS dans votre feuille de style */
.radio-large {
    transform: scale(1.5); /* Ajustez la valeur pour augmenter ou réduire la taille */
}

/* Stylisation du champ de fichier */
input[type="file"] {
    /* Cacher le texte par défaut du bouton "Parcourir" */
    overflow: hidden;
    /* Définir une largeur pour le bouton "Parcourir" */
    width: 500px;
    /* Définir une hauteur pour le bouton "Parcourir" */
    height: 40px;
    /* Cacher la bordure par défaut */
    border: none;
    /* Définir la couleur de fond */
    background-color: #5bc4d8a8;
    /* Définir la couleur du texte */
    color: white;
    /* Ajouter du rembourrage pour espacer le texte du bord */
    padding: 5px 10px 5px 10px;
    /* Définir le curseur de la souris sur pointer au survol */
    cursor: pointer;
}

/* Stylisation du texte du bouton "Parcourir" */
input[type="file"]::-webkit-file-upload-button {
    visibility: hidden;
}

/* Style du label pour le champ de fichier */
label[for="file"] {
    display: block; /* Permet au label d'occuper toute la largeur disponible */
    margin-bottom: 10px; /* Ajouter de l'espace sous le label */
    font-weight: bold; /* Appliquer une mise en forme en gras au texte */
}

/* Style du texte d'erreur */
.text-danger {
    color: red; /* Vous pouvez personnaliser la couleur */
}

</style>
