<template>
<div id="layout-wrapper">
<Topbar/>
 <Sidebar/>
<div class="vertical-overlay"></div>
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-xl-9">
                         <section >
                          <div class="card">   
                          <div class="card-header align-items-center d-flex"> 
                          </div>
                          <div class="card-body" ref="elementToConvert" id="elementToConvert">
                        <center>
                         <div class="table-responsive table-card pt-3">
                          <table class="full-width-table demo table-centered" border="1" cellspacing="0" cellpadding="0">
                          <tr>
                         <td valign="top" class="logo-cell">
                             <div class="logo-container">
                               <img :src="amendement?.partenaire?.LogoPath" :width="150" alt="LOGO ASSUREUR" id="logo-img">
                               <p class="logo-text">
                                 Plateforme Électronique de Gestion des Assurances Facultés<br>
                                 République du Congo
                               </p>
                             </div>
                           </td>
                           <td colspan="4" class="qrcode-cell">
                           <p class="qrcode-text"><qrcode-vue :value="qrcodeValue" :size="size" level="H" /></p>
                           </td>
                           </tr>
                           <tr>
                           <td width="473" colspan="2" rowspan="2" valign="top" class="title-cell">
                           <p class="title-text"><b><span lang="EN-US" class="title-span">{{ titreAvis }}</span></b></p>
                                                   
                           </td>
                           <td width="246" colspan="3" valign="top" class="notice-cell">
                           <p class="notice-text"><b><span class="notice-span">Sauf indication
                           contraire, le present avis est établi en un seul exemplaire ORIGINAL.</span></b></p>
                           </td>
                           </tr>
                           <tr>
                           <td width="331" valign="top" class="assure-cell">
                           <p class="assure-text"><b><span class="assure-span">Assuré agissant tant
                           pour son compte que pour le compte de qui il appartiendra : {{amendement?.NomAssure}}</span></b></p>
 
                           </td>
                           <td width="247" colspan="2" valign="top" class="police-cell">
                           <p class="police-text"><b><span lang="EN-US" class="police-span">Application à la police
                           n°: {{amendement?.NoPolice}}</span></b></p>
                          
                           </td>
                           <td width="141" colspan="2" valign="top" class="date-cell">
                           <p class="date-text"><b><span lang="EN-US" class="date-span">Date: {{ formatDate(amendement?.updated_at) }}</span></b></p>
                           </td>
                           </tr>
                           <tr>
                           <td width="331" rowspan="2" valign="top" class="marchandises-cell">
                           <p class="marchandises-text"><b><span class="marchandises-span">Marchandises (nature et nombre de colis): Designation: {{ amendement?.Designation }}, nature: {{ amendement?.Nature }}, Conditionnement: {{ amendement?.Conditionnement }}</span></b></p>
                                                   
                           </td>
                           <td width="142" valign="top" class="poids-cell">
                           <p class="poids-text"><b>Poids: {{amendement?.poids}} kg</b></p>
                          
                           </td>
                           <td width="246" colspan="3" valign="top" class="valeur-cell">
                           <p class="valeur-text"><b><span class="valeur-span">Valeur: {{ amendement?.ValeurDevise }} {{ amendement?.Unite }}</span></b></p>
                           </td>
                           </tr>
                           <tr>
                           <td width="387" colspan="4" valign="top" class="marques-cell">
                           <p class="marques-text"><b><span class="marques-span">Marques: {{amendement?.Marque}}</span></b></p>
                          
                           </td>
                           </tr>
                           <tr>
                           <td width="331" valign="top" class="motif-label-cell">
                           <p class="motif-label-text"><b><span lang="EN-US" class="motif-label-span">Motif de l'amendement</span></b></p>
                          
                           </td>
                           <td width="387" colspan="4" valign="top" class="motif-value-cell">
                           <p class="motif-value-text"><b><span class="motif-value-span">{{ amendement?.motif || 'Non spécifié' }}</span></b></p>
                          
                           </td>
                           </tr>
                           <tr>
                           <td width="331" valign="top" class="garantie-label-cell">
                           <p class="garantie-label-text"><b><span lang="EN-US" class="garantie-label-span">Garantie</span></b></p>
                          
                           </td>
                           <td width="387" colspan="4" valign="top" class="garantie-value-cell">
                           <p class="garantie-value-text"><b><span class="garantie-value-span">{{ amendement?.garantie?.nomGarantie || 'Non spécifiée' }}</span></b></p>
                          
                           </td>
                           </tr>
                           <tr>
                           <td width="331" valign="top" class="periode-label-cell">
                           <p class="periode-label-text"><b><span lang="EN-US" class="periode-label-span">Période de garantie</span></b></p>
                          
                           </td>
                           <td width="387" colspan="4" valign="top" class="periode-value-cell">
                           <p class="periode-value-text"><b><span class="periode-value-span">Du {{ formatDate(amendement?.DateDebut) }} au {{ formatDate(amendement?.DateFin) }}</span></b></p>
                          
                           </td>
                           </tr>
                           <tr>
                           <td width="331" valign="top" class="statut-label-cell">
                           <p class="statut-label-text"><b><span lang="EN-US" class="statut-label-span">Statut de validation</span></b></p>
                          
                           </td>
                           <td width="387" colspan="4" valign="top" class="statut-value-cell">
                           <p class="statut-value-text"><b><span class="statut-value-span"><span class="statut-validated">VALIDÉ</span> - Amendement approuvé et validé</span></b></p>
                          
                           </td>
                           </tr>
                           <tr class="reference-row">
                           <td width="331" valign="top" class="reference-label-cell">
                           <p class="reference-label-text"><b><span lang="EN-US" class="reference-label-span">Référence Amendement</span></b></p>
                           </td>
                           <td width="271" colspan="3" class="date-validation-label-cell">
                           <p class="date-validation-label-text"><b><span lang="EN-US" class="date-validation-label-span">Date de validation</span></b></p>
                           </td>
                           <td width="116" valign="top" class="date-validation-cell">
                                                      <p class="MsoTitle date-text"><span class="date-value">{{ formatDate(amendement?.updated_at) }}</span></p>
                           </td>
                           </tr>
                           <tr height="0">
                                                       <td width="331" class="no-border"></td>
                             <td width="142" class="no-border"></td>
                             <td width="105" class="no-border"></td>
                             <td width="24" class="no-border"></td>
                             <td width="116" class="no-border"></td>
                           </tr>
                          </table>

                          <div v-if="primeValues.exists" style="margin-top: 1.5rem; width: 95%;">
                              <table class="full-width-table demo table-centered" border="1" cellspacing="0" cellpadding="0">
                                  <tr>
                                      <td colspan="2" style="border: solid windowtext 1.0pt; padding: 0.3rem; background-color: #f2f2f2;">
                                          <p style="margin: 0; text-align: center;"><b>Décompte de prime</b></p>
                                      </td>
                                  </tr>
                                  <tr>
                                      <td style="width: 70%; border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;"><b>Taux appliqué</b></td>
                                      <td style="width: 30%; border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;">{{ primeValues.taux || '-' }}</td>
                                  </tr>
                                  <tr>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;"><b>Prime nette</b></td>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;">{{ primeValues.primeNette }} XAF</td>
                                  </tr>
                                  <tr>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;"><b>Accessoires</b></td>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;">{{ primeValues.accessoires }} XAF</td>
                                  </tr>
                                  <tr>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;"><b>Taxe</b></td>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;">{{ primeValues.taxe }} XAF</td>
                                  </tr>
                                  <tr>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;"><b>Prime totale</b></td>
                                      <td style="border: solid windowtext 1.0pt; border-top: none; padding: 0.3rem;">{{ primeValues.primeTotale }} XAF</td>
                                  </tr>
                              </table>
                          </div>
 
                             <div class="col-xl-10">
                                 <p class="MsoTitle footer-text"><b><span lang="EN-US" class="footer-span">Cet avis d'amendement a été validé conformément aux procédures en vigueur. Les informations contenues dans cet avis sont conformes aux données enregistrées dans la plateforme.</span></b></p>
 
                                 <p class="MsoTitle footer-text-english"><i><span lang="EN-US" class="footer-span-english">This amendment notice has been validated in accordance with current procedures. The information contained in this notice complies with the data recorded in the platform.</span></i></p>
                             </div>
 
                                     
                          </div>
                         </center>
                     </div>
                     </div>
                          </section>
                     </div>
                     <div class="col-xl-3">
                       
                         <div class="card">
                           <div class="card-header align-items-center d-flex">
                               <h3 class="card-title mb-0 flex-grow-1">INFORMATIONS</h3>
                               <div class="flex-shrink-0">      
                               </div>
                           </div>
                                     <div class="card-body">
                                         <div class="mt-0">                         
                                     <div class="p-2 mt-1"> 
                                     <div class="row">
                                             <p class="recap">N&ordm; de police: {{amendement?.NoPolice}} </p>
                                             <p class="recap">N&ordm; Amendement: {{amendement?.NoAmendement}}</p>
                                             <p class="recap">Statut: VALIDÉ</p>
                                             <p class="recap">Date validation: {{ formatDate(amendement?.updated_at) }}</p>
                                             <template v-if="primeValues.exists">
                                                 <p class="recap">Prime nette: {{ primeValues.primeNette }} XAF</p>
                                                 <p class="recap">Accessoires: {{ primeValues.accessoires }} XAF</p>
                                                 <p class="recap">Taxe: {{ primeValues.taxe }} XAF</p>
                                                 <p class="recap">Prime totale: {{ primeValues.primeTotale }} XAF</p>
                                             </template>
                                             <button type="button" class="btn w-100 mb-1 btn-info" @click="generatePDF">TÉLÉCHARGER L'AVIS</button> 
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
import html2pdf from 'html2pdf.js';
import { onMounted, ref, computed } from 'vue'
import { useRoute } from 'vue-router'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue";
import QrcodeVue from 'qrcode.vue';

const route = useRoute();

const size = ref(100);
const elementToConvert = ref(null);
const loading = ref(true);
const amendement = ref(null);

const formatCurrency = (value) => {
    if (value === null || value === undefined || value === '') {
        return '';
    }

    const numeric = Number(value);
    if (Number.isNaN(numeric)) {
        return String(value);
    }

    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(numeric);
};

const formatPercent = (value) => {
    if (value === null || value === undefined || value === '') {
        return '';
    }

    const numeric = Number(value);
    if (Number.isNaN(numeric)) {
        return '';
    }

    return `${(numeric * 100).toFixed(2)} %`;
};

const primeValues = computed(() => {
    const source = amendement.value?.prime_amendement
        || amendement.value?.contrat?.primeContrats?.[0]
        || null;

    return {
        exists: !!source,
        taux: formatPercent(source?.Taux),
        primeNette: formatCurrency(source?.PrimeNette),
        accessoires: formatCurrency(source?.Accessoires),
        taxe: formatCurrency(source?.Taxe),
        primeTotale: formatCurrency(source?.PrimeTotale),
    };
});
// Déterminer le type d'amendement et le titre approprié
const typeAmendement = computed(() => {
    if (!amendement.value?.motif) return 'MODIFICATION';
    
    const motif = amendement.value.motif.toUpperCase();
    
    if (motif.includes('PROROGATION')) {
        return 'PROROGATION';
    } else if (motif.includes('ANNULATION')) {
        return 'ANNULATION';
    } else {
        return 'MODIFICATION';
    }
});

const titreAvis = computed(() => {
    const type = typeAmendement.value;
    
    if (type === 'PROROGATION') {
        return "AVIS DE PROROGATION VALIDÉ";
    } else if (type === 'ANNULATION') {
        return "AVIS D'ANNULATION VALIDÉ";
    } else {
        return "AVIS DE MODIFICATION VALIDÉ";
    }
});

// QR Code value pour l'authentification (même format que le certificat)
const qrcodeValue = computed(() => {
    if (!amendement.value) return '';
         const lienAuthentification = `https://guot.cg/amendement/${amendement.value.id}/auth`;
    const messageAuthentification = "Cliquez sur le lien pour authentifier l'amendement";
    const numeroAmendement = "Le Numéro d'amendement est:";
    return `${numeroAmendement} ${amendement.value.NoAmendement} ${messageAuthentification} ${lienAuthentification}`;
});

onMounted(async () => {
    if (route.params.id) {
        await getAmendement(route.params.id);
    }
});

const getAmendement = async (id) => {
    try {
        loading.value = true;
        const response = await fetch(`http://127.0.0.1:8000/api/amendements/${id}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'Accept': 'application/json',
            },
        });
        
        if (response.ok) {
            const data = await response.json();
            amendement.value = data.data;
        } else {
            throw new Error('Erreur lors du chargement de l\'amendement');
        }
    } catch (error) {
        console.error('Erreur:', error);
    } finally {
        loading.value = false;
    }
};

const generatePDF = () => {
    if (!amendement.value) return;
    
    const element = document.getElementById('elementToConvert');
    if (!element) return;
    
    html2pdf().from(element).set({
        margin: [5, 5, 5, 5],
        filename: `avis-amendement-${amendement.value.NoAmendement}.pdf`,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2, useCORS: true },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
    }).save();
};

const formatDate = (dateString) => {
    if (!dateString) return 'Non spécifiée';
    const date = new Date(dateString);
    return date.toLocaleDateString('fr-FR');
};
</script>

<style scoped>
.watermark {
    background-image: url('../../assets/images/E-pafguot-17-07-2023.png');
    background-repeat: repeat;
    opacity: 0.9;
    z-index: 1;
}

.full-width-table.demo td {
    margin-bottom: 0.1rem;
}

.demo {
    background-color: rgba(255, 255, 255, 0.9);
    background-image: linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%), linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%);
    background-size: 5px 5px;
    background-position: 0 0, 5px 5px;
    width: 95%;
    z-index: -1;
}

.container {
    display: flex;
    justify-content: center;
    align-items: center;
}

.logo {
    flex: 1;
}

.qrcode {
    flex: 1;
    text-align: right;
}

.clearfix:after {
    content: "";
    display: table;
    clear: both;
}

/* Table styles */
.table-centered {
    border-collapse: collapse;
    border: none;
}

/* Logo cell */
.logo-cell {
    width: 48.1pt;
    border: solid 1.0pt;
    border-right: solid windowtext 1.0pt;
    text-align: left;
}

.logo-container {
    display: flex;
    align-items: center;
}

.logo-text {
    margin-left: 10px;
    margin-right: 0;
    font-size: 12px;
    font-weight: bold;
}

/* QR Code cell */
.qrcode-cell {
    width: 29.6pt;
    border: solid 1.0pt;
    border-right: solid windowtext 1.0pt;
    text-align: right;
}

.qrcode-text {
    margin-left: 0cm;
}

/* Title cell */
.title-cell {
    width: 354.4pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: -10cm 1pt 0cm 1pt;
}

.title-text {
    margin-right: 0cm;
    text-align: left;
}

.title-span {
    font-size: 18.0pt;
}

/* Notice cell */
.notice-cell {
    width: 184.3pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.notice-text {
    margin-left: 0cm;
    text-align: left;
}

.notice-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Assure cell */
.assure-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 1pt 0cm 1pt;
    text-align: left;
}

.assure-text {
    margin-left: 0cm;
    text-align: left;
}

.assure-span {
    font-size: 10.0pt;
    font-family: "Arial", sans-serif;
}

/* Police cell */
.police-cell {
    width: 185.1pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 5.4pt 0cm 5.4pt;
}

.police-text {
    margin-left: 0cm;
    text-align: left;
}

.police-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Date cell */
.date-cell {
    width: 105.5pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 1pt 0cm 1pt;
}

.date-text {
    margin-left: 0cm;
    text-align: left;
}

.date-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Marchandises cell */
.marchandises-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 1pt 0cm -1pt;
    height: 1pt;
}

.marchandises-text {
    margin-left: 0cm;
    text-align: left;
}

.marchandises-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Poids cell */
.poids-cell {
    width: 106.3pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.poids-text {
    margin-left: 1cm;
    text-align: left;
}

/* Valeur cell */
.valeur-cell {
    width: 184.3pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 5.4pt 0cm 5.4pt;
    height: 1.0pt;
}

.valeur-text {
    margin-left: 0cm;
    text-align: left;
}

.valeur-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Marques cell */
.marques-cell {
    width: 290.6pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 5.4pt 0cm 5.4pt;
    height: 1.5pt;
}

.marques-text {
    margin-left: 0cm;
    text-align: left;
}

.marques-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Motif label cell */
.motif-label-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 5.4pt 0cm 5.4pt;
}

.motif-label-text {
    margin-left: 0cm;
    text-align: left;
}

.motif-label-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Motif value cell */
.motif-value-cell {
    width: 290.6pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.motif-value-text {
    margin-left: 0cm;
    text-align: left;
}

.motif-value-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Garantie label cell */
.garantie-label-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 5.4pt 0cm 5.4pt;
}

.garantie-label-text {
    margin-left: 0cm;
    text-align: left;
}

.garantie-label-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Garantie value cell */
.garantie-value-cell {
    width: 290.6pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.garantie-value-text {
    margin-left: 0cm;
    text-align: left;
}

.garantie-value-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Période label cell */
.periode-label-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 5.4pt 0cm 5.4pt;
}

.periode-label-text {
    margin-left: 0cm;
    text-align: left;
}

.periode-label-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Période value cell */
.periode-value-cell {
    width: 290.6pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.periode-value-text {
    margin-left: 0cm;
    text-align: left;
}

.periode-value-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Statut label cell */
.statut-label-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 5.4pt 0cm 5.4pt;
}

.statut-label-text {
    margin-left: 0cm;
    text-align: left;
}

.statut-label-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Statut value cell */
.statut-value-cell {
    width: 290.6pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
}

.statut-value-text {
    margin-left: 0cm;
    text-align: left;
}

.statut-value-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

.statut-validated {
    color: #28a745;
    font-weight: bold;
}

/* Reference row */
.reference-row {
    height: 14.2pt;
}

/* Reference label cell */
.reference-label-cell {
    width: 248.1pt;
    border: solid windowtext 1.0pt;
    border-top: none;
    padding: 0cm 5.4pt 0cm 5.4pt;
    height: 14.2pt;
}

.reference-label-text {
    margin-left: 0cm;
    text-align: left;
}

.reference-label-span {
    font-size: 7.0pt;
    font-family: "Arial", sans-serif;
}

/* Date validation label cell */
.date-validation-label-cell {
    width: 203.45pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 1.4pt 0cm 1.4pt;
    height: 1.2pt;
}

.date-validation-label-text {
    margin-left: 0cm;
}

.date-validation-label-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

/* Date validation cell */
.date-validation-cell {
    width: 87.15pt;
    border-top: none;
    border-left: none;
    border-bottom: solid windowtext 1.0pt;
    border-right: solid windowtext 1.0pt;
    padding: 0cm 5.4pt 0cm 5.4pt;
    height: 14.2pt;
}

.date-text {
    margin-left: 0cm;
}

.date-value {
    font-size: 10.0pt;
    font-family: "Arial", sans-serif;
}

/* No border cells */
.no-border {
    border: none;
}

/* Footer text */
.footer-text {
    margin-top: 0cm;
    margin-right: -42.45pt;
    margin-bottom: 0cm;
    margin-left: -42.55pt;
    margin-bottom: .0001pt;
}

.footer-span {
    font-size: 8.0pt;
    font-family: "Arial", sans-serif;
}

.footer-text-english {
    margin-top: 0cm;
    margin-right: -42.45pt;
    margin-bottom: 0cm;
    margin-left: -42.55pt;
    margin-bottom: .0001pt;
}

.footer-span-english {
    font-size: 7.0pt;
    font-family: "Arial", sans-serif;
}

@media print {
    body { background: white; }
    .container { box-shadow: none; }
}
</style>
