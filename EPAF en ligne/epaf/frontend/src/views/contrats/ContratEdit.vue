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
                                        :class="{'active': step == 1 }">VOYAGE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 2 }">MARCHANDISE</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 3 }">CONTRAT</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="steparrow-description-info-tab" data-bs-toggle="pill" data-bs-target="#steparrow-description-info" type="button" role="tab" aria-controls="steparrow-description-info" aria-selected="false"
                                        :class="{'active': step == 4 }">FACTURE</button>
                                    </li>
                                    
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill" data-bs-target="#pills-experience" type="button" role="tab" aria-controls="pills-experience"
                                        :class="{'active': step == 5}" aria-selected="false">CONFIRMATION</button>
                                    </li>
                                </ul>
                            </div>
                        </nav>
                        <div>

                          
                        

                        <section v-if="step ==1">
                        <form v-on:submit.prevent="saveVoyage">
                        <div class="row mt-4">
                            <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Mode de transport <span class="text-danger">*</span></label>
                                <select name="module_id" class="form-control js-example-basic-single" v-model="contrat.module_id">
                                    <option value="">Choisir le mode de transport</option>
                                <option v-for="mod in modules" :key="mod.id" :value="mod.id">{{ mod.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                            <select class="form-control" v-model="contrat.Paysdepart" @change="getPortsHandler">
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID">{{ pay.Nom }}</option>
                            </select>  
                            <!-- <v-select
                                v-model="contrat.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getPortsHandler"
                                :id="contrat.Paysdepart"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/> -->
                            </div>  
                             <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart A<span class="text-danger">*</span></label>
                             <select class="form-control" v-model="contrat.Paysdepart" @change="getPortsHandler">
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID">{{ pay.Nom }}</option>
                            </select>  
                                <!-- <v-select
                                v-model="contrat.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getAeroports"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/> -->
                            </div>  
                             <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                              <select class="form-control" v-model="contrat.Paysdepart" @change="getPortsHandler">
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID">{{ pay.Nom }}</option>
                            </select>  
                               <!-- <v-select
                                v-model="contrat.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                @blur="getFleuves"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/> -->
                            </div>  
                             <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Pays de depart <span class="text-danger">*</span></label>
                            <select class="form-control" v-model="contrat.Paysdepart" @change="getPortsHandler">
                                <option v-for="pay in pays" :key="pay.ID" :value="pay.ID">{{ pay.Nom }}</option>
                            </select>  
                           <!--  <v-select
                                v-model="contrat.Paysdepart"
                                :options="pays"
                                :reduce="pay => pay.ID"
                                id="Paysdepart"
                                @blur="getCorridors"
                                label="Nom"
                                placeholder="Choisir le pays d'embarquement"/> -->
                            </div>  
                            <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="contrat.LieuChargement"
                                :options="ports"
                                :reduce="port => port.Code"
                                label="Description"
                                placeholder="Choisir le port d'embarquement"/>
                            </div>
                            <div v-if="contrat.module_id == '4'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Port de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGPNR">PORT DE POINTE-NOIRE</option>
                                </select>
                            </div> 
                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="contrat.LieuChargement"
                                :options="aeroports"
                                :reduce="aeroport => aeroport.Code"
                                label="Description"
                                placeholder="Choisir l'aeroport d'embarquement"/>
                            </div>
                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Aeroport de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="BZV">AEROPORT DE BRAZZAVILLE</option>
                                <option value="PNR">AEROPORT DE POINTE-NOIRE</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Fleuve de Chargement <span class="text-danger">*</span></label>
                                <v-select
                                v-model="contrat.LieuChargement"
                                :options=" fleuves"
                                :reduce=" fleuve => fleuve.Code"
                                label="Description"
                                placeholder="Choisir le lieu d'embarquement"/>
                            </div>
                            <div v-if="contrat.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Fleuve de Déchargement <span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
                                <option value="">Choisir le lieu de déchargement</option>
                                <option value="CGBZV">BRAZZAVILLE</option>
                                <option value="CGOUE">OUESSO</option>
                                <option value="CGION">IMPFONDO</option>
                                <option value="CGMOS">MOSSAKA</option>
                                <option value="CGOUE">CGOYO</option>
                                </select>
                            </div> 
                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                             <label for="type" class="form-label">Point d'embarquement<span class="text-danger">*</span></label>
                                <select name="LieuChargement"
                                class="form-control" v-model="contrat.LieuChargement">
                                <option value="">Choisir le lieu d'embarquement</option>
                                <option v-for="cor in corridors" :key="cor.ID" :value="cor.Code">{{ cor.Code }} - {{ cor.Description }}</option>
                                </select>
                            </div>
                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Point de débarquement<span class="text-danger">*</span></label>
                                <select name="LieuDechargement"
                                class="form-control" v-model="contrat.LieuDechargement">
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
                                v-model="contrat.LieuSejour">
                            </div>
                            <div class="col-xl-6 mb-3">
                            <label for="AssureNIU" class="form-label">Durée du transit (en jour)<span class="text-danger"></span></label>
                            <input type="text" class="form-control" id="DureeSejour"
                                placeholder="Durée du Séjour"
                                v-model="contrat.DureeSejour" required>
                            </div>                    
                            <div class="col-xl-6 mb-3">
                            <label for="NomTransporteur" class="form-label">Nom du Transporteur: <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomTransporteur"
                                placeholder="Nom du Transporteur" 
                                v-model="contrat.NomTransporteur" required>
                            </div>
                            <div v-if="contrat.module_id == '4'  || contrat.module_id == '2'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">Nom du Navire <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="Nom du Navire"
                                v-model="contrat.NomNavire" required>
                            </div>
                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">numéro de vol <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder="numéro de vol"
                                v-model="contrat.NomNavire" required>
                            </div>
                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="NomNavire" class="form-label">immatriculation véhicule<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="NomNavire"
                                placeholder=" immatriculation véhicule"
                                v-model="contrat.NomNavire" required>
                            </div>
                            <div v-if="contrat.module_id == '4' || contrat.module_id == '2'"  class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">Type du Navire <span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="contrat.TypeNavire">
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

                            <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label"> Type d'avion<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="contrat.TypeNavire">
                                <option value="">Choisir le type d'avion</option>
                                <option value="Cargo">Cargo</option>
                                <option value="charter">charter</option>
                                <option value="Airbus A320">Airbus A320</option>
                                <option value="Boeing 737">Boeing 737</option>
                                <option value="Boeing 747 Cargo">Boeing 747 Cargo</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>

                            <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                            <label for="TypeNavire" class="form-label">  Type de véhicule<span class="text-danger">*</span></label>             
                                <select name="TypeNavireLieuDechargement" class="form-control" v-model="contrat.TypeNavire">
                                <option value="">Choisir le  type de véhicule</option>
                                <option value="semi-remorque">semi-remorque</option>
                                <option value="camion citerne">camion citerne</option>
                                <option value="Fourgon">Fourgon</option>
                                <option value="camion à benne">camion à benne</option>
                                <option value="autres véhicules utilitaires">autres véhicules utilitaires</option>
                                <option value="Autres">Autres</option>
                                </select>
                            </div>
                             <div class="p-2 mt-1">
                           
                            <button type="submit" class="btn w-100 btn-warning" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>ENREGISTRER LES MODIFICATIONS</span>
                            </button></div>
                        </div>
                        </form>
                        </section>
                        <section v-if="step ==2">
                        <form v-on:submit.prevent="saveMarchandise">
                        <div class="row  mt-4">
                                <div class="col-xl-6 mb-3">
                                <label for="AssureAdresse" class="form-label">Designation <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Designation"
                                    placeholder="Designation"
                                    v-model="contrat.Designation" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Nature" class="form-label">Nature <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Nature"
                                    placeholder="Nature"
                                    v-model="contrat.Nature" required>
                                </div>
                                <div class="col-xl-6 mb-3">
                                <label for="Specifictes" class="form-label">Spécificités(fragilité, périsables, dangérosité...) <span class="text-danger">*</span></label>
                                <select class="form-control" id="Specifictes"
                                    v-model="contrat.Specifictes" required>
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
                                    v-model="contrat.Conditionnement" required>
                                </div>  
                                <div class="col-xl-3 mb-3">
                                <label for="valeur" class="form-label">Valeur Devise <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="ValeurDevise"
                                    placeholder="Valeur de la marchandise"
                                    v-model="contrat.ValeurDevise" required>
                                </div>
                                <div class="col-xl-3 mb-3">
                                <label for="valeur" class="form-label">Devise<span class="text-danger">*</span></label>
                                <v-select
                                v-model="contrat.Unite"
                                :options="devises"
                                :reduce="dev => dev.id"
                                label="Code"
                                />
                                </div>
                               
                                <div class="col-xl-6 mb-3">
                                <label for="poids" class="form-label">Masse en Kg<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="poids"
                                    placeholder="le Poids en kg"
                                    v-model="contrat.poids" required>
                                </div>
                                 <div v-if="contrat.module_id == '1'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Feuille de route<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero de la feuille de route" v-model="contrat.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="contrat.module_id == '3'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">numéro LTA<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero LTA" v-model="contrat.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div v-if="contrat.module_id == '4' || contrat.module_id == '2'" class="col-xl-6 mb-3">
                                <label for="NumeroBL" class="form-label">Numero BL <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="NumeroBL"
                                  placeholder="Numero BL" v-model="contrat.NumeroBL" @input="handleInput" required>
                                </div>  
                                <div class="col-xl-6 mb-3">
                                <label for="Marque" class="form-label">Marque <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Marque"
                                    placeholder="Marque"
                                    v-model="contrat.Marque" required>
                                </div>  
                                <div class="col-xl-12 mb-3">
                                <label for="DescriptionConditionnement" class="form-label">Description Conditionnement <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="DescriptionConditionnement" rows="5"
                                    placeholder="Description du conditionnement ici ..."
                                    v-model="contrat.DescriptionConditionnement" required></textarea> 
                                </div>  
                                 <div class="p-2 mt-1">
                            <!-- <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button> -->
                            <button type="submit" class="btn w-100 btn-warning" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>ENREGISTRER LES MODIFICATIONS</span>
                            </button></div>
                        </div>
                        </form>
                        </section>
                        <section v-if="step ==3">
                        <form v-on:submit.prevent="saveContrat">
                        <div class="row mt-4">
                           
                            <div class="col-xl-6 mb-3">
                                <label for="username" class="form-label">Date du Debut<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateDebut"
                                placeholder="DateDebut" required
                                v-model="contrat.DateDebut">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="DateFin" class="form-label">Date de fin:<span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="DateFin"
                                placeholder="Date de fin" required
                                v-model="contrat.DateFin">
                            </div>
                             <div class="col-xl-6 mb-3">
                                <label for="Duree" class="form-label">Durée <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Duree"
                                placeholder="Durée" readonly
                                v-model="contrat.Duree">
                            </div>
                            <div class="col-xl-6 mb-3">
                                <label for="TypeContrat" class="form-label">Type Contrat <span class="text-danger">*</span></label>
                                
                                 <select name="TypeContrat" class="form-control" v-model="contrat.TypeContrat">
                                <option value="">Choisir le type de contrat</option>
                                <option value="Police au voyage">Police au voyage</option>
                                <option value="Police d’abonnement">Police d’abonnement</option>
                                <option value="Police à alimenter">Police à alimenter</option>
                                </select>
                               
                            </div>
                             <div class="col-xl-6 mb-3">
                            <label for="type" class="form-label">Garanties <span class="text-danger">*</span></label>
                                <select name="garantie_id"
                                class="form-control" v-model="contrat.garantie_id">
                                <option value="">Choisir la Garantie</option>
                                <option v-for="gar in garanties" :key="gar.id" :value="gar.id">{{ gar.NomGarantie }}  ({{ gar.Taux  }}%)</option>
                                </select>
                            </div>
                            <div v-if="contrat.garanties == 'Autres'" class="col-xl-6 mb-3">
                                <label for="Autres risques" class="form-label">Autres risques:<span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="Autres risques"
                                placeholder="Autres risques" required
                                v-model="contrat.AutreGaranties"
                                >
                            </div>
                            <div class="p-2 mt-1">
                            <!-- <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button> -->
                            <button type="submit" class="btn w-100 btn-warning" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>ENREGISTRER LES MODIFICATIONS</span>
                            </button></div>
                            
                        </div>
                        </form>
                        </section>
                        <section v-if="step ==4">
                            <br> <br> <br> <br>
                        <form v-on:submit.prevent="saveFacture">
                        <div class="row mt-3">
                            
                            <div class="col-xl-12 mb-3 file-input-container">
                                <label for="file" class="form-label file-input-label">Sélectionnez la facture que vous souhaitez modifier:</label>
                                <input type="file" ref="fileInput" class="form-control" id="document" placeholder="Facture de la marchandise" required @change="handleFileChange">
                            </div>
                            <input type="hidden" id="contrat_id" v-model="contrat.contrat_id" ref="contrat_id">
                            <br> <br> <br>
                            <div class="p-2 mt-1">
                            <!-- <button class="btn w-100 btn-success" type="submit"><h3>Soumettre ma demande</h3></button> -->
                            <button type="submit" class="btn w-100 btn-warning" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>ENREGISTRER LES MODIFICATIONS</span>
                            </button></div>
                             
                        </div>
                        </form>
                         <br> <br> <br>
                        </section>
                        <section v-if="step ==5">
                        <form v-on:submit.prevent="submitForm">
                        <div class="p-2 mt-1">
                             <input type="hidden" id="contrat_id" v-model="contrat.contrat_id" ref="contrat_id">
                            <button type="submit" class="btn w-100 btn-success" :disabled="isSubmitting">
                            <span v-if="isSubmitting">Envoi en cours patientez s'il vous plait...</span>
                            <span v-else>SOUMETTRE LA DEMANDE</span>
                            </button></div>
                        </form>
                        </section>                   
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
import useTransports  from '../../composables/transports'
import useModules  from '../../composables/modules'
import useGaranties  from '../../composables/garanties'
import usePartenaires  from '../../composables/partenaires'
import Footer from "../../components/layouts/Footer.vue"

const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
const store = UserStore();
const role = computed(() => store.getRole)

const step = ref(1);
const fileInput = ref(null);
const document = ref(null);
let debounceTimer = null;

const maxCharacters = 25

const handleFileChange = (e) => {
      document.value = e.target.files[0];
    };

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};




const { devises, assures, search, loading, getAssureList,  getDevises, getChanges, change } = usePrimes()

onMounted(() => {
      getDevises()
    })

const { errors, contrat, updateConfirm,  getContrat, storeFacture, updateContrat, updateVoyage, updateMarchandise, isSubmitting } = useContrats()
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

onMounted(getPartenaires)
onMounted(getModules)
onMounted(getPays)
onMounted(getGaranties)
//onMounted(getPorts)

onMounted(() =>getContrat(props.id))

const saveContrat = async () => {
    await updateContrat(props.id);
}

const saveVoyage = async () => {
    await updateVoyage(props.id);
}

const saveMarchandise = async () => {
    await updateMarchandise(props.id);
}

async function submitForm(){
    const data = {
        statut: 9,
        contrat_id: props.id
    }
    
    await updateConfirm(data);
}

async function saveFacture() {
    const formData = new FormData();
    formData.append('document', document.value);
    formData.append('contrat_id', props.id);
    await storeFacture(formData);
}


 const getPortsHandler = async () => {
     await getPorts(contrat.value.Paysdepart);
     await getAeroports(contrat.value.Paysdepart);
     await getFleuves(contrat.value.Paysdepart);
     await getCorridors(contrat.value.Paysdepart);
}; 



const duree = computed(() => {
      if (contrat.DateDebut && contrat.DateFin) {
        const dateDebut = parseISO(contrat.DateDebut);
        const dateFin = parseISO(contrat.DateFin);
        //return differenceInDays(dateDebut, dateFin);
         return differenceInDays(dateFin, dateDebut);
      }
      return null;
    });

    // Écoute les changements sur les dates et met à jour la durée en conséquence
    watch(
      [() => contrat.DateDebut, () => contrat.DateFin],
      () => {
        contrat.Duree = duree.value;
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

// Gérer l'événement d'entrée de texte avec un délai de debounce
 const handInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    getPrimes();
   }, 600); // Délai de 300 millisecondes (ajustez selon vos besoins)
 };

    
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
   
    /* Définir une hauteur pour le bouton "Parcourir" */
    height: 40px;
    /* Cacher la bordure par défaut */
    border: #ccc;
    /* Définir la couleur de fond */
    background-color: #c5c8c8a8;
    /* Définir la couleur du texte */
    color: white;
    /* Ajouter du rembourrage pour espacer le texte du bord */
    padding: 25px 10px 25px 10px;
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
