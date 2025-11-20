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
                      <section>
                        <div class="card">   
                        <div class="card-header align-items-center d-flex"> 
                        </div>
                        <div class="card-body" ref="elementToConvert" id="elementToConvert">
                        <center>
                         <div class="table-responsive table-card pt-3">
                          <table class="full-width-table watermark demo" border=1 cellspacing=0 cellpadding=0
                          style='border-collapse:collapse;border: none; ' table-centered >
                          <tr style="margin-bottom: 0.1rem">
                         <td valign="top" style="width:50%; border: solid 1.0pt; border-right: solid windowtext 1.0pt; text-align: left;">
                            <div style="display: flex; align-items: center;">
                             <img v-bind:src="primecontrat.LogoPath" :width="150" alt="LOGO ASSUREUR" id="logo-img">
                              <!-- <img v-bind:src="imageUrl" @load="onImageLoad" :height="90" alt="LOGO ASSUREUR" id="logo-img"> -->
                              <p style="margin-left: 10px; weight margin-right: 0; font-size:12px; font-weight: bold;">
                                <!-- {{primecontrat.NomPartenaire }} -->
                                <br> 
                              </p>
                               
                            </div>
                            <p style="left: 0; text-align: left; margin-bottom: 0.1rem">
                            Adresse: {{ primecontrat.AdressePartenaire }},
                            Tél: {{ primecontrat.Telephone }},
                            Email: {{ primecontrat.Email }}
                          </p>
                          </td>
                          <td  colspan=4 style='style="width:50%; border:solid 1.0pt;border-right:solid windowtext 1.0pt; text-align:right'>
                          <p style='margin-left:0cm; margin-bottom: 0.1rem'><qrcode-vue :value="qrcodeValue" :size="size" level="H" /></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=473 colspan=2 rowspan=2 valign=top style='width:354.4pt;border:
                          solid windowtext 1.0pt;border-top:none;padding:-10cm 1pt 0cm 1pt;'>
                          <p style='margin-right:0cm; text-align:left;'><b><span lang=EN-US
                          style='font-size:18.0pt; margin-bottom: 0.1rem'>CERTIFICAT D’ASSURANCE FACULTES <span
                          style='text-transform:uppercase'>à</span> L’IMPORTATION</span></b></p>
                                                  
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt; border-top:none;
                          border-bottom:solid;  border-right:solid 1.0pt;border-right:solid windowtext 1.0pt;;
                          padding:0cm 1pt 0cm 1pt; size:16px;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b>N°: {{primecontrat.NumeroCert}}</b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Sauf indication
                          contraire, le present certificat est établi en un seul exemplaire ORIGINAL.</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm 1pt;xt-align:left;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:10.0pt;font-family:"Arial",sans-serif'>Assuré agissant tant
                          pour son compte que pour le compte de qui il appartiendra : {{primecontrat.NomAssure}}</span></b></p>

                          </td>
                          <td width=247 colspan=2 valign=top style='width:185.1pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Application à la police
                          n°: {{primecontrat.NoPolice}}</span></b></p>
                         
                          </td>
                          <td width=141 colspan=2 valign=top style='width:105.5pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1pt 0cm 1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date:  Date: {{ formatDate(primecontrat.updated_at) }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=2 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm -1pt; height:1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span 
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Marchandises (nature et nombre de colis): Designation: {{ primecontrat.Designation }}, nature: {{ primecontrat.Nature }}, Conditionnement: {{ primecontrat.Conditionnement }} 
                            {{ primecontrat.Designation }}     </span></b></p>
                                                   
                          </td>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:1cm;  text-align:left; margin-bottom: 0.1rem'><b>Poids: {{primecontrat.poids}} kg</b></p>
                        
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.0pt'>
                          <p style='margin-left:0cm;   text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>N°: {{ primecontrat.NumeroBL }} </span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.5pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Marques: {{primecontrat.Marque}}</span></b></p>
                        
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Navire et/ou autre moyen
                          de transport: Nom: {{primecontrat.NomNavire}} Type: {{primecontrat.TypeNavire}}</span></b></p>
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Voyage : (lieu de
                          transit ou transbordement éventuel):  {{primecontrat.LieuSejour}} durée du séjour {{primecontrat.DureeSejour}};  {{primecontrat.Pays}} / {{primecontrat.LieuChargement}} => Républiaue du Congo / {{primecontrat.LieuDechargement}}</span></b></p>
                       
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>En cas d’avaries à
                          destination pour les constatations s’adresser à: {{primecontrat.NomPartenaire }}</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Pour le paiement des dommages
                          susceptibles d’être mis à la charge des assureurs, addresser le dossier
                          complet à : {{primecontrat.NomPartenaire }}</span></b></p>
                         
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Valeur d’assurance (en
                          chiffres): {{primecontrat.ValeurAssurance}} XAF</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>(En lettres /letters): {{ montantenlettre }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Conditions générales</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date de début du
                          voyage: {{formatDate(primecontrat.DateDebut)}} </span></b></p>
                          
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border-top:none;border-left:
                          solid windowtext 1.0pt;border-bottom:none;border-right:solid windowtext 1.0pt;'>
                           
                          <p style='margin-left:0cm;  text-align:center; margin-bottom: 0.1rem'><b><span
                          style='font-size:12.0pt;font-family:"Arial",sans-serif; paddind-top:10px;' >RESUME DES PRINCIPALES
                          CONDITIONS D’ASSURANCE </span></b>
                         </p>

                        <!-- <qrcode-vue :value="qrcodeValue" :size="size" level="H" />                        -->
                
                          </td>
                          <td width=387 colspan=4 style='width:290.6pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p align=center style='margin-left:0cm;text-align:center; margin-bottom: 0.1rem'><b><span
                           style='font-size:8.0pt;font-family:"Arial",sans-serif'>DECOMPTE DE
                          PRIME</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=7 valign=top style='width:248.1pt; text-align:center; border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <qrcode-vue :value="signataire" :size="size" level="H" />
                          </td>
                          <td width=142 rowspan=2 valign=bottom style='width:106.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>R.O / O.R.</span></b></p>
                          </td>
                          <td width=130 colspan=2 style='width:97.15pt;border:solid windowtext 1.0pt;
                          border-left:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle align=center style='margin-left:0cm;text-align:center; margin-bottom: 0.1rem'><b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>TAUX </span></b><span
                          lang=EN-US style='font-size:7.0pt;font-family:"Arial",sans-serif'>/ RATE</span></p>
                          </td>
                          <td width=116 style='width:87.15pt;border:solid windowtext 1.0pt;border-left:
                          none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p class=MsoTitle align=center style='margin-left:0cm;text-align:center; margin-bottom: 0.1rem'><b><span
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
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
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
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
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
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Prime nette</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> / Net prenium</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.PrimeNette}} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=271 colspan=3 style='width:203.45pt;border:none;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Accesssoires</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> /
                          Accessories</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.Accessoires }} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=271 colspan=3 style='width:203.45pt;border:none;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Taxe </span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'>/ Tax</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p class=MsoTitle style='margin-left:0cm; margin-bottom: 0.1rem'><span lang=EN-US style='font-size:
                          10.0pt'>{{primecontrat.taxe }} XAF</span></p>
                          </td>
                          </tr>
                          <tr style='height:14.2pt'>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p style='margin-left:0cm; text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:7.0pt;font-family:"Arial",sans-serif'>Référence DAI</span></b></p>
                          </td>
                          <td width=271 colspan=3 style='width:203.45pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1.4pt 0cm 1.4pt;height:1.2pt'>
                          <p style='margin-left:0cm; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Prime Totale</span></b><span
                          lang=EN-US style='font-size:8.0pt;font-family:"Arial",sans-serif'> / Total
                          Prenium</span></p>
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:14.2pt'>
                          <p style='margin-left:0cm; margin-bottom: 0.1rem'><span style='font-size:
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

                            <p style="width: 95%; text-align:left; font-size:8.0pt;font-family:Arial,sans-serif">
                              Toute indemnité pour perte ou avaries sera payée, dans les conditions générales prévues et remises   entre les mains du porteur de l’original du certificate d’assurance
                                et des pieces justificatives de la réclamation.                               
                            </p>              
                         </div>  
                         <div style="margin-top: 16rem;  bottom: 0; width: 95%; text-align: center;">
                            <p style="text-decoration: overline;">
                              L'authenticité de ce certificat d'assurance est garantie par la plateforme électronique E-PAFGUOT.
                            </p>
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
                              <button  v-if="role === 'super-admin' || role === 'superviseur' || role === 'UtilisateurAssu'" class="btn btn-success btn-block" @click="generatePDF">TELECHARGER LE CERTIFICAT</button>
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
let isImageLoaded = true;
const html2PdfRef = ref(null);
const pdfData = ref(null);
const props = defineProps({
    id: {
        required: true,
        type: String
    }
})
const { errors, montantenlettre, imageUrl,  qrcodeValue, signataire,  primecontrat,  getCertificat } = usePrints()
onMounted(() =>getCertificat(props.id));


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

 const onImageLoad = () => {
  isImageLoaded = true;
 
}; 
 

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
};


</script>

@media print {
<style scoped>
.watermark {
  background-image: url('../../assets/images/E-pafguot-17-07-2023.png');
  background-repeat: repeat;
  opacity: 0.9; /* Ajustez l'opacité selon vos besoins */
  z-index: 1;
}

.full-width-table.demo td {
  margin-bottom: 0.1rem; /* Suppression de la marge inférieure des cellules */
}

.demo1{
  background: linear-gradient(45deg, #000 1%, #fff 1%, #fff 49%, #000 49%, #000 51%, #fff 51%, #fff 99%, #000 99%);
  background-size: 6px 6px;
  background-position: 50px 50px;
}

.demo {
  background-color: rgba(255, 255, 255, 0.9); /* Adjust the last value (0.5) to set the desired opacity */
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

</style>
