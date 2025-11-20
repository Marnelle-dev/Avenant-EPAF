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
                          <header class="clearfix">
                      
                       <!--   <div class="container">
                              <div class="logo">
                                <img src="data:image/png;base64,{{primecontrat.LogoBase64}}" width="150" alt="LOGO ASSUREUR" id="logo-img">
                            
                              </div>
                              <div class="title">
                                <h1>CERTIFICAT</h1>
                              </div>
                              <div class="qrcode">
                                <qrcode-vue :value="primecontrat.NoPolice" :size="size" level="H" />
                              </div>
                            </div> -->
                                                              
                          </header>
                          <main>
                           
                          <!-- <p>Adresse et coordonnés de l'assureur</p> -->

                          <table>
                              <tr>
                                  <td class="service">
                                                                       
                                  <img v-bind:src="primecontrat.LogoPath" :width="100" alt="LOGO ASSUREUR" id="logo-img">
                                  </td>
                                  <td class="qrcode">
                                      <qrcode-vue :value="primecontrat.NoPolice" :size="size" level="H" />
                                      
                                  </td>
                                  
                              </tr>
                              <tr>
                                  <td class="service">
                                  <h1> <center>CERTIFICAT D'ASSURANCE</center> </h1>
                                  </td>
                                  <td class="desc">
                                      <p>  <h3>N°: {{primecontrat.NoPolice}}</h3> </p> <hr>
                                      sauf indication contraire, le présent certificat est établi en un seul exemplaire ORIGINAL
                                  </td>
                                  
                              </tr>
                              <tr colspan="3">
                                  <td class="service">Assuré agissant tant pour le compte de qui il appartiendra: {{ primecontrat.AssureNom }}</td>
                                  <td class="desc">
                                  <p> Application à la police N°: {{primecontrat.NoPolice}} |   Date: {{ formatDate(primecontrat.updated_at) }} </p>
                                  </td>
                                  
                              </tr>
                              <tr>
                                  <td class="service">
                                  Marchandises (nature et nombre de colis):
                                  {{primecontrat.DescriptionConditionnement}}

                                  </td>
                                  <td class="desc">
                                      <p>Poids: {{primecontrat.poids}} KG  | N° 234</p>
                                      Marques: {{primecontrat.Marque}}
                                  </td>
                              </tr>
                              <tr>
                                  <td class="service">
                                      <p>Navire et ou moyen de transport:</p> 
                                      Transport: {{primecontrat.NomTransporteur}} Nom Navire: {{primecontrat.NomNavire}} Type de navire:{{primecontrat.TypeNavire}}
                                  </td>
                                  <td class="desc">
                                      Voyage: (lieu de transit ou transbordement éventuel) : Lieu du séjour: {{primecontrat.LieuSejour}} Dureé du séjour: {{primecontrat.DureeSejour}}
                                  </td>
                              </tr>
                              <tr>
                                  <td class="service">En cas d'avaries à destination pour les constatations s'adresser à: {{ primecontrat.AssureNom }} Adresse: {{primecontrat.AssureAdresse}}</td>
                                  <td class="desc">Pour le paiement des dommages suceptibless d'être mis à la charge des assureurs, adreesser le dossier complet à:</td>
                              </tr>
                              
                              <tr>
                                  <td class="service">Valeur d'assurance (en chiffres): {{primecontrat.ValeurAssurance}} FCFA</td>
                                  <td class="desc">(En lettres): <b>{{ primecontrat.ValeurAssurance ? enLettres(primecontrat.ValeurAssurance).toUpperCase() : '' }}</b> </td>
                              </tr>
                              <tr>
                                  <td class="service">Condition générales </td>
                                  <td class="desc">Date de debut du voyage : {{formatDate(primecontrat.DateDebut)}}

                                  </td>
                              </tr>
                          
                              <tr>
                                  <td class="service"><h5>RESUME DES PRINCIPALES CONDITIONS D'ASSURANCE</h5> </td>
                                  <td>
                                  <div class="col-xl-12 mb-1 mon" style="text-align:center; ">DECOMPTE DE PRIME</div>
                                  <div class="row">
                                      <div class="col-xl-4 monstyle">RO</div>
                                      <div class="col-xl-8">
                                          <div class="row">
                                              <div class="col-xl-6">TAUX</div>
                                              <div class="col-xl-6">MONTANT</div>
                                              <div class="col-xl-6">{{maprime.Taux}} %</div>
                                              <div class="col-xl-6">{{ (maprime.Taux * maprime.Montant)/100 }} XAF</div>
                                          </div>
                                      </div>
                                  </div>
                                  <div class="row">
                                      <div class="col-xl-4">R.G</div>
                                      <div class="col-xl-4"></div>
                                      <div class="col-xl-4"></div>
                                      <div class="col-xl-4">Suprimer</div>
                                      <div class="col-xl-4"></div>
                                      <div class="col-xl-4"></div>
                                      <div class="col-xl-4"></div>
                                  </div> 
                                  <div class="row">
                                      <div class="col-xl-8">Prime nette </div>
                                      <div class="col-xl-4">{{ maprime.PrimeNette }}</div>
                                      <div class="col-xl-8">Accessoires</div>
                                      <div class="col-xl-4">{{maprime.Accessoires}}</div>
                                      <div class="col-xl-8">Taxe /Tax</div>
                                      <div class="col-xl-4">{{ maprime.Taxe }}</div>
                                      <div class="col-xl-8">Prime Totale/Total prenium</div>
                                      <div class="col-xl-4">{{ maprime.PrimeTotale }} XAF</div>
                                  </div>                                                              
                                  </td>
                              </tr>
                          </table>
                          <div id="notices">
                              <div>Toutes indemnités pour perte ou avaries seront payés, dans les condiations préveus à l'articles 27 des Conditions Générales entre les mains du porteur de l'original du certificat d'assurance et des pièces justificatives de la réclamation.</div>
                          </div>
                           <div id="notices">
                           <br> <br> <br>  <br> <br> <br>
                           <br> <br> <br>  <br> <br>
                           <br> <br> <br>  <br> <br>
                           
                           <div>Ce certificat a été créée sur la plateforme E-PAFGUOT et est valable sans la signature manuscrite et le sceau.</div>
                          </div>
                          </main>
                          <footer>
                         
                          </footer>
                          </div>
                        </div> <!-- .card-->
                         </section>
                      
                    </div>
                    <div class="col-xl-3">
                      
                        <div class="card">
                          <div class="card-header align-items-center d-flex">
                              <h3 class="card-title mb-0 flex-grow-1">PRIME CONTRAT</h3>
                              <div class="flex-shrink-0">      
                              </div>
                          </div>
                                    <div class="card-body">
                                        <div class="mt-0">                         
                                    <div class="p-2 mt-1"> 
                                    <div class="row">
                                            <p class="recap">N° de police: {{primecontrat.NoPolice}} </p>
                                            <p class="recap">Taux: {{maprime.Taux}}  %</p>
                                            <p class="recap">Accessoires: {{maprime.Accessoires}} FCFA</p>
                                            <p class="recap">prime nette: {{ maprime.PrimeNette }} XAF</p>
                                            <p class="recap">Taxe: {{ maprime.Taxe }} XAF</p>
                                            <p class="recap">Total: {{ maprime.PrimeTotale }} XAF</p>
                                            <button v-if="statut == '1O'"  type="button" class="btn w-100 mb-1 btn-info" @click="generatePDF">TELECHARGER LE CERTFICAT</button> 
                                        <button class="btn btn-success btn-block" @click="generatePDF">TELECHARGER LE CERTIFICAT</button>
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
import jsPDF from "jspdf";
import html2canvas from "html2canvas";
import { onMounted, ref, computed, watch } from 'vue'
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue";
import numberToWords from 'number-to-words';
//import usePrimes from '../../composables/primes';
//import nombreEnLettres from 'nombre-en-lettres';
import 'numeral/locales/fr';
import usePrints from '../../composables/prints';
import html2pdf from 'html2pdf.js';
import QrcodeVue from 'qrcode.vue';
import pdfMake from 'pdfmake';
import numeral from 'numeral';
import pdfFonts from 'pdfmake/build/vfs_fonts';
import htmlToPdfmake from 'html-to-pdfmake';

const size = ref(120);
const elementToConvert = ref(null);

const html2PdfRef = ref(null);
const pdfData = ref(null);
const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
const { errors, maprime, statut, primecontrat, getContrat, getCertificat } = usePrints()
onMounted(() => getCertificat(props.id));

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};

const generatePDF = async () => {
  const element = elementToConvert.value;
  if (!element) {
    throw new Error("L'élément à convertir en PDF n'a pas été trouvé.");
  }

  // Charger l'image du logo
  const logoImg = new Image();
  logoImg.src = '../assets/images/EuvSkGgly4Q37kkShV5N.png';

  // Attendre que l'image soit chargée avant de continuer
  await new Promise((resolve) => {
    logoImg.onload = resolve;
  });

  const canvas = await html2canvas(element, { scrollY: -window.scrollY });
  const imgData = canvas.toDataURL("image/png");
  const base64Image = imgData.replace(/^data:image\/(png|jpg);base64,/, "");

  const pdf = new jsPDF("p", "mm", "a4");

  // Ajouter le logo en haut de la page
  pdf.addImage(logoImg, "PNG", 10, 10, 30, 30);

  const imgProps = pdf.getImageProperties(base64Image);
  const pdfWidth = pdf.internal.pageSize.getWidth();
  const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

  // Ajouter le contenu du HTML converti en image
  pdf.addImage(base64Image, "PNG", 0, 50, pdfWidth, pdfHeight);

  pdf.save("certificat_assurance.pdf");
};

function enLettres(montant) {
  let reste = Math.trunc(montant);
  let mots = [];

  if (reste === 0) {
    return 'zéro';
  }

  if (reste < 0) {
    mots.push('moins');
    reste = Math.abs(reste);
  }

  if (Math.floor(reste / 1000000000) > 0) {
    mots.push(enLettres(Math.floor(reste / 1000000000)) + ' milliard');
    reste %= 1000000000;
  }

  if (Math.floor(reste / 1000000) > 0) {
    mots.push(enLettres(Math.floor(reste / 1000000)) + ' million');
    reste %= 1000000;
  }

  if (Math.floor(reste / 1000) > 0) {
    mots.push(enLettres(Math.floor(reste / 1000)) + ' mille');
    reste %= 1000;
  }

  if (reste > 0) {
    if (mots.length > 0) {
      mots.push('et');
    }

    let units = ['','un','deux','trois','quatre','cinq','six','sept','huit','neuf','dix','onze','douze','treize','quatorze','quinze','seize','dix-sept','dix-huit','dix-neuf'];
    let dizaines = ['','dix','vingt','trente','quarante','cinquante','soixante','soixante-dix','quatre-vingt','quatre-vingt-dix'];
    
    if (reste < 20) {
      mots.push(units[reste]);
    } else if (reste < 100) {
      mots.push(dizaines[Math.floor(reste / 10)]);
      if (reste % 10 > 0) {
        mots.push(units[reste % 10]);
      }
    } else {
      mots.push(units[Math.floor(reste / 100)] + ' cents');
      if (reste % 100 > 0) {
        mots.push(enLettres(reste % 100));
      }
    }
  }

  return mots.join(' ');
}



// const unites = ['', 'un', 'deux', 'trois', 'quatre', 'cinq', 'six', 'sept', 'huit', 'neuf'];
// const dizaines = ['', '', 'vingt', 'trente', 'quarante', 'cinquante', 'soixante', 'soixante', 'quatre-vingt', 'quatre-vingt'];
// const nombresSpeciaux = ['', 'dix', 'onze', 'douze', 'treize', 'quatorze', 'quinze', 'seize'];


// function enLettres(nombre) {
//   const million = Math.floor(nombre / 1000000);
//   const mille = Math.floor((nombre % 1000000) / 1000);
//   const reste = Math.floor(nombre) % 1000;

//   let resultat = [];
//   if (million > 0) {
//     resultat.push(enLettres(million) + ' million');
//   }

//   if (mille > 0) {
//     resultat.push(enLettres(mille) + ' mille');
//   }

//   if (reste > 0) {
//     if (reste < 10) {
//       resultat.push(unites[reste]);
//     } else if (reste < 20) {
//       resultat.push(nombresSpeciaux[reste - 10]);
//     } else if (reste < 100) {
//       resultat.push(dizaines[Math.floor(reste / 10)]);
//       if (reste % 10 > 0) {
//         resultat.push(unites[reste % 10]);
//       }
//     } else {
//       resultat.push(unites[Math.floor(reste / 100)] + ' cent');
//       if (reste % 100 > 0) {
//         resultat.push(enLettres(reste % 100));
//       }
//     }
//   }

//   // Add a space between each word in the array
//   resultat = resultat.map(word => word.trim()).join(' ');

//   return resultat;
// }

</script>

@media print {
<style scoped>

.container {
  display: flex;
  justify-content: center;
  align-items: center;
}

.logo {
  flex: 1;
}

.title {
  flex: 1;
  text-align: center;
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

#header {
  padding: 10px 0;
  margin-bottom: 30px;
}

#logo {
  text-align: center;
  margin-bottom: 10px;
}

#logo img {
  text-align: right;
}

qrcode {
  text-align: right;
}

h2 {
  border-top: 1px solid  #5D6975;
  border-bottom: 1px solid  #5D6975;
  color: #5D6975;
  font-size: 2.4em;
  line-height: 1.4em;
  font-weight: normal;
  text-align: center;
  margin: 0 0 20px 0;
  background: url(dimension.png);
}

h4 {
  border-top: 1px solid  #5D6975;
  border-bottom: 1px solid  #5D6975;
  color: #5D6975;
  font-size: 2.4em;
  line-height: 1.4em;
  font-weight: normal;
  text-align: center;
  margin: 0 0 20px 0;
  background: url(dimension.png);
}

#project {
  float: left;
}

#project span {
  color: #5D6975;
  text-align: right;
  width: 52px;
  margin-right: 10px;
  display: inline-block;
  font-size: 0.8em;
}

#company {
  float: right;
  text-align: right;
}

#project div,
#company div {
  white-space: nowrap;        
}

table {
  width: 100%;
  border: #000000;
  border-style: solid;
  border-collapse: collapse;
  border-spacing: 0;
  margin-bottom: 10px;
}


table th,
table td {
  text-align: center;
  border: #000000;
  
}

table th {
  padding: 2px 3px;
  color: #5D6975;
  border-bottom: 1px solid #C1CED9;
  white-space: nowrap;        
  font-weight: normal;
}

table .service,
table .desc {
  text-align: left;
}

table td {
  padding: 5px;
  text-align: right;
}

table td.service,
table td.desc {
  vertical-align: top;
}

table td.unit,
table td.qty,
table td.total {
  font-size: 1.2em;
}

table td.grand {
  border-top: 1px solid #5D6975;
}
monstyle{
     border-style:dotted;
}
#notices .notice {
  color: #5D6975;
  font-size: 1.2em;
  margin: 3px;
  margin-top:40px;
  height: 450px;
}

footer {
  color: #5D6975;
  width: 100%;
  height: 10px;
  position: absolute;
  bottom: 0;
  border-top: 1px solid #C1CED9;
  padding: 8px 0;
  text-align: center;
}
</style>
}