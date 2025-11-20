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
                          <table class="full-width-table demo" border=1 cellspacing=0 cellpadding=0
                          style='border-collapse:collapse;border: none; ' table-centered >
                          <tr>
                         <td valign="top" style="width: 48.1pt; border: solid 1.0pt; border-right: solid windowtext 1.0pt; text-align: left;">
                            <div style="display: flex; align-items: center;">
                              <img v-bind:src="imageUrl" @load="onImageLoad" :width="100" alt="LOGO ASSUREUR" id="logo-img">
                              <p style="margin-left: 10px; weight margin-right: 0; font-size:12px; font-weight: bold;">{{primecontrat.NomPartenaire }}<br>  Adresse: {{primecontrat.AdressePartenaire }}, 
                                Tél: {{ primecontrat.Telephone }},  Email: {{ primecontrat.Email}}
                              </p>
                            </div>
                          </td>
                          <td  colspan=4 style='width:29.6pt;border:solid 1.0pt;border-right:solid windowtext 1.0pt; text-align:right'>
                          <p style='margin-left:0cm'><qrcode-vue :value="primecontrat.NoPolice" :size="size" level="H" /></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=473 colspan=2 rowspan=2 valign=top style='width:354.4pt;border:
                          solid windowtext 1.0pt;border-top:none;padding:-10cm 1pt 0cm 1pt;'>
                          <p style='margin-right:0cm; text-align:left;'><b><span lang=EN-US
                          style='font-size:18.0pt'>CERTIFICAT D’ASSURANCES FACULTES <span
                          style='text-transform:uppercase'>à</span> L’IMPORTATION</span></b></p>
                                                  
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt; border-top:none;
                          border-bottom:solid;  border-right:solid 1.0pt;border-right:solid windowtext 1.0pt;;
                          padding:0cm 1pt 0cm 1pt; size:16px;'>
                          <p style='margin-left:0cm;  text-align:left;'><b>N°: {{primecontrat.NumeroCert}}</b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Sauf indication
                          contraire, le present certificat est établi en un seul exemplaire ORIGINAL.</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm 1pt;xt-align:left;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:10.0pt;font-family:"Arial",sans-serif'>Assuré agissant tant
                          pour son compte que pour le compte de qui il appartiendra : {{primecontrat.NomAssure}}</span></b></p>

                          </td>
                          <td width=247 colspan=2 valign=top style='width:185.1pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Application à la police
                          n°: {{primecontrat.NoPolice}}</span></b></p>
                         
                          </td>
                          <td width=141 colspan=2 valign=top style='width:105.5pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1pt 0cm 1pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date:  Date: {{ formatDate(primecontrat.updated_at) }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=2 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm -1pt; height:1pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span 
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Marchandises (nature et nombre de colis): Designation: {{ primecontrat.Designation }}, nature: {{ primecontrat.Nature }}, Conditionnement: {{ primecontrat.Conditionnement }} 
                            {{ primecontrat.Designation }}     </span></b></p>
                                                   
                          </td>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:1cm;  text-align:left;'><b>Poids: {{primecontrat.poids}} kg</b></p>
                        
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.0pt'>
                          <p style='margin-left:0cm;   text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>N°: {{ primecontrat.NumeroBL }} </span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.5pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Marques: {{primecontrat.Marque}}</span></b></p>
                        
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Navire et/ou autre moyen
                          de transport: Nom: {{primecontrat.NomNavire}} Type: {{primecontrat.TypeNavire}}</span></b></p>
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Voyage : (lieu de
                          transit ou transbordement éventuel):  {{primecontrat.LieuSejour}} durée du séjour {{primecontrat.DureeSejour}};  {{primecontrat.Pays}} / {{primecontrat.LieuChargement}} => Républiaue du Congo / {{primecontrat.LieuDechargement}}</span></b></p>
                       
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>En cas d’avaries à
                          destination pour les constatations s’adresser à: {{primecontrat.NomPartenaire }}</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Pour le paiement des dommages
                          susceptibles d’être mis à la charge des assureurs, addresser le dossier
                          complet à : {{primecontrat.NomPartenaire }}</span></b></p>
                         
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Valeur d’assurance (en
                          chiffres): {{primecontrat.ValeurAssurance}} XAF</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>(En lettres /letters): {{ primecontrat.ValeurAssurance ? enLettres(primecontrat.ValeurAssurance).toUpperCase() : '' }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Conditions générales</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left;'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date de début du
                          voyage: {{formatDate(primecontrat.DateDebut)}} </span></b></p>
                          
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border-top:none;border-left:
                          solid windowtext 1.0pt;border-bottom:none;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:center;'><b><span
                          style='font-size:12.0pt;font-family:"Arial",sans-serif; paddind-top:10px;' >RESUME DES PRINCIPALES
                          CONDITIONS D’ASSURANCE</span></b></p>
                              </td>
                          <td width=387 colspan=4 style='width:290.6pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p align=center style='margin-left:0cm;text-align:center'><b><span
                           style='font-size:8.0pt;font-family:"Arial",sans-serif'>DECOMPTE DE
                          PRIME</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=7 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                        
                          </td>
                          <td width=142 rowspan=2 valign=bottom style='width:106.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>R.O / O.R.</span></b></p>
                          </td>
                          <td width=130 colspan=2 style='width:97.15pt;border:solid windowtext 1.0pt;
                          border-left:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle align=center style='margin-left:0cm;text-align:center'><b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>TAUX </span></b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>/ RATE</span></p>
                          </td>
                          <td width=116 style='width:87.15pt;border:solid windowtext 1.0pt;border-left:
                          none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle align=center style='margin-left:0cm;text-align:center'><b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>MONTANT </span></b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>/ AMOUNT</span></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=130 colspan=2 valign=top style='width:97.15pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                        
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                         
                          </td>
                          </tr>
                          <tr>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>R.G /W.R.</span></b></p>
                          </td>
                          <td width=130 colspan=2 valign=top style='width:97.15pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>{{primecontrat.Taux}} %
                        
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          {{primecontrat.ValeurAssurance}} XAF
                          </td>
                          </tr>
                          <tr>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Surprime</span></b></p>
                          </td>
                          <td width=130 colspan=2 valign=top style='width:97.15pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                        
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=271 colspan=3 style='width:203.45pt;border:none;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Prime nette</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> / Net prenium</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.PrimeNette}} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=271 colspan=3 style='width:203.45pt;border:none;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Accesssoires</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> /
                          Accessories</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.Accessoires }} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=271 colspan=3 style='width:203.45pt;border:none;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Taxe </span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'>/ Tax</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.taxe }} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p style='margin-left:0cm; text-align:left;'><b><span lang=EN-US
                          style='font-size:7.0pt;font-family:"Arial",sans-serif'>Référence DAI</span></b></p>
                          </td>
                          <td width=271 colspan=3 style='width:203.45pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1.4pt 0cm 1.4pt;height:1.2pt'>
                          <p style='margin-left:0cm'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Prime Totale</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> / Total
                          Prenium</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm'><span lang=EN-US style='font-size:
                          10.0pt'> {{primecontrat.PrimeTotale}} XAF</span></p>
                          </td>
                          </tr>
                          <tr height=0>
                          <td width=331 style='border:none'></td>
                          <td width=142 style='border:none'></td>
                          <td width=105 style='border:none'></td>
                          <td width=24 style='border:none'></td>
                          <td width=116 style='border:none'></td>
                          </tr>
                          </table>

                            <div class="col-xl-10">
                                <p class=MsoTitle style='margin-top:0cm;margin-right:-42.45pt;margin-bottom:
                                0cm;margin-left:-42.55pt;margin-bottom:.0001pt'><b><span lang=EN-US
                                style='font-size:8.0pt;font-family:"Arial",sans-serif'>Toutes indemnités pour
                                perte ou avaries seront payees, dans les conditions prévues à l’article 27 des
                                Conditions Générales entre les mains du porteur de l’original du certificate d’assurance
                                et des pieces justificatives de la reclamation.</span></b></p>

                                <p class=MsoTitle style='margin-top:0cm;margin-right:-42.45pt;margin-bottom:
                                0cm;margin-left:-42.55pt;margin-bottom:.0001pt'><i><span lang=EN-US
                                style='font-size:7.0pt;font-family:"Arial",sans-serif'>All indemnities for loss
                                or damage will be paid, in accordance with the terms and conditions of Article
                                27 of Marine Cargo Insurance Policy to the holder of the original insurance
                                certificate and of the substantiating documents.</span></i></p>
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
                              <h3 class="card-title mb-0 flex-grow-1">PRIME CONTRAT</h3>
                              <div class="flex-shrink-0">      
                              </div>
                          </div>
                                    <div class="card-body">
                                        <div class="mt-0">                         
                                    <div class="p-2 mt-1"> 
                                    <div class="row">
                                            <p class="recap">N° de police: {{primecontrat.NoPolice}} </p>
                                            <p class="recap">Taux: {{primecontrat.Taux}}  %</p>
                                            <p class="recap">Accessoires: {{primecontrat.Accessoires}} FCFA</p>
                                            <p class="recap">prime nette: {{ primecontrat.PrimeNette }} XAF</p>
                                            <p class="recap">Taxe: {{ primecontrat.taxe }} XAF</p>
                                            <p class="recap">Total: {{ primecontrat.PrimeTotale }} XAF</p>
                                            <button v-if="statut == '1O'"  type="button" class="btn w-100 mb-1 btn-info" @click="generatePDF">TELECHARGER LE CERTFICAT</button> 
                                            <button  v-if="role === 'super-admin'" class="btn btn-success btn-block" @click="generatePDF">TELECHARGER LE CERTIFICAT</button>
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
import html2pdf from 'html2pdf.js';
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
import { UserStore } from '../../store/UserStore';
import QrcodeVue from 'qrcode.vue';
import pdfMake from 'pdfmake';
import numeral from 'numeral';
import pdfFonts from 'pdfmake/build/vfs_fonts';
import htmlToPdfmake from 'html-to-pdfmake';
const store = UserStore();
const role = computed(() => store.getRole)
const size = ref(100);
const elementToConvert = ref(null);

const html2PdfRef = ref(null);
const pdfData = ref(null);
const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
const { errors, maprime, statut,  primecontrat, getContrat, getCertificat } = usePrints()
onMounted(() =>getCertificat(props.id));

const imageUrl = "../assets/images/EuvSkGgly4Q37kkShV5N.png"; // Remplacez par l'URL de votre image
let isImageLoaded = true;

const generatePDF = () => {
  if (!isImageLoaded) {
    return;
  }
  const element = document.getElementById('elementToConvert');
 
html2pdf().from(element).set({
  margin: [5, 5, 5, 5],
}).outputPdf("blob").then(function(pdf) {
  saveAs(pdf, "Certificat.pdf");
});
};

/* const onImageLoad = () => {
  isImageLoaded = true;
 
}; */
 

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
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


</script>

@media print {
<style scoped>

.watermark {
  background-image: url('../assets/images/EuvSkGgly4Q37kkShV5N.png');
  background-repeat: repeat;
  opacity: 0.9; /* Ajustez l'opacité selon vos besoins */
}

.demo1{
  background: linear-gradient(45deg, #000 1%, #fff 1%, #fff 49%, #000 49%, #000 51%, #fff 51%, #fff 99%, #000 99%);
  background-size: 6px 6px;
  background-position: 50px 50px;
}

.demo {
  background-color: rgba(255, 255, 255, 0.9); /* Adjust the last value (0.5) to set the desired opacity */
  background-image: linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%), linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%);
  background-size: 10px 10px;
  background-position: 0 0, 5px 5px;
}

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
  padding: 1px 0;
  margin-bottom: 3px;
}

#logo {
  text-align: center;
  margin-bottom: 1px;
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
  font-size: 0.4em;
  line-height: 0.4em;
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
  margin: 0 0 2px 0;
  background: url(dimension.png);
}

#project {
  float: left;
}

#project span {
  color: #5D6975;
  text-align: right;
  width: 2px;
  margin-right: 1px;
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
  margin-bottom: 1px;
}


table th,
table td {
  text-align: center;
  border: #000000;
  
}

table th {
  padding: 1px 1px;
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
  padding: 1px;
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