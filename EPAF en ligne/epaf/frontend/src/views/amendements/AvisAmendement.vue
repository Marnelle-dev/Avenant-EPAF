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
                             <img v-bind:src="amendementData.LogoPath" :width="150" alt="LOGO ASSUREUR" id="logo-img">
                              <p style="margin-left: 10px; weight margin-right: 0; font-size:12px; font-weight: bold;">
                                <br> 
                              </p>
                               
                            </div>
                            <p style="left: 0; text-align: left; margin-bottom: 0.1rem">
                            Adresse: {{ amendementData.AdressePartenaire }},
                            Tél: {{ amendementData.Telephone }},
                            Email: {{ amendementData.Email }}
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
                          style='font-size:18.0pt; margin-bottom: 0.1rem'>{{ titreAvis }}</span></b></p>
                                                  
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt; border-top:none;
                          border-bottom:solid;  border-right:solid 1.0pt;border-right:solid windowtext 1.0pt;;
                          padding:0cm 1pt 0cm 1pt; size:16px;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b>N&ordm;: {{numeroAmende}}</b></p>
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
                          pour son compte que pour le compte de qui il appartiendra : {{amendementData.NomAssure}}</span></b></p>

                          </td>
                          <td width=247 colspan=2 valign=top style='width:185.1pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Application à la police
                          n°: {{amendementData.NoPolice}}</span></b></p>
                         
                          </td>
                          <td width=141 colspan=2 valign=top style='width:105.5pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1pt 0cm 1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date:  Date: {{ formatDate(amendementData.updated_at) }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=2 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm -1pt; height:1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span 
x                             style='font-size:8.0pt;font-family:"Arial",sans-serif'>Marchandises (nature et nombre de colis): Designation: {{ amendementData.Designation }}, nature: {{ amendementData.Nature }}, Conditionnement: {{ amendementData.Conditionnement }} 
                            {{ amendementData.Designation }}     </span></b></p>
                                                   
                          </td>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:1cm;  text-align:left; margin-bottom: 0.1rem'><b>Poids: {{amendementData.poids}} kg</b></p>
                        
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.0pt'>
                          <p style='margin-left:0cm;   text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>N&ordm;: {{ amendementData.NumeroBL }} </span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.5pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Marques: {{amendementData.Marque}}</span></b></p>
                        
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Navire et/ou autre moyen
                          de transport: Nom: {{amendementData.NomNavire}} Type: {{amendementData.TypeNavire}}</span></b></p>
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Voyage : (lieu de
                          transit ou transbordement éventuel):  {{amendementData.LieuSejour}} durée du séjour {{amendementData.DureeSejour}};  {{amendementData.Pays}} / {{amendementData.LieuChargement}} => Républiaue du Congo / {{amendementData.LieuDechargement}}</span></b></p>
                       
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>En cas d'avaries à
                          destination pour les constatations s'adresser à: {{amendementData.NomPartenaire }}</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Pour le paiement des dommages
                          susceptibles d'être mis à la charge des assureurs, addresser le dossier
                          complet à : {{amendementData.NomPartenaire }}</span></b></p>
                         
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Valeur d'assurance (en
                          chiffres): {{amendementData.ValeurAssurance}} XAF</span></b></p>
                         
                         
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
                          voyage: {{formatDate(amendementData.DateDebut)}} </span></b></p>
                          
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border-top:none;border-left:
                          solid windowtext 1.0pt;border-bottom:none;border-right:solid windowtext 1.0pt;'>
                           
                          <p style='margin-left:0cm;  text-align:center; margin-bottom: 0.1rem'><b><span
                          style='font-size:12.0pt;font-family:"Arial",sans-serif; paddind-top:10px;' >RESUME DES PRINCIPALES
                          CONDITIONS D'ASSURANCE </span></b>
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
                          padding:0cm 5.4pt 0cm 5.4pt'>{{ amendementData.Taux || '-' }}
                        
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          {{amendementData.ValeurAssurance}} XAF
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
                          10.0pt'>{{amendementData.PrimeNette}} XAF</span></p>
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
                          10.0pt'>{{amendementData.Accessoires }} XAF</span></p>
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
                          10.0pt'>{{ amendementData.Taxe }} XAF</span></p>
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
                          10.0pt'> {{amendementData.PrimeTotale}} XAF</span></p>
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
                              Toute indemnité pour perte ou avaries sera payée, dans les conditions générales prévues et remises   entre les mains du porteur de l'original du certificate d'assurance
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
                              <h3 class="card-title mb-0 flex-grow-1">AMENDEMENT</h3>
                              <div class="flex-shrink-0">      
                              </div>
                          </div>
                            <div class="card-body">
                                <div class="mt-0">                         
                            <div class="p-2 mt-1"> 
                            <div class="row">
                              <p class="recap">N&ordm; Amendement: {{amendementData.NoAmendement}} </p>
                              <p class="recap">N&ordm; Amend&eacute;: {{numeroAmende}} </p>
                              <p class="recap">Police: {{amendementData.NoPolice}} </p>
                              <p class="recap">Taux: {{ amendementData.Taux || '-' }}</p>
                              <p class="recap">Accessoires: {{amendementData.Accessoires}} FCFA</p>
                              <p class="recap">prime nette: {{ amendementData.PrimeNette }} XAF</p>
                              <p class="recap">Taxe: {{ amendementData.Taxe }} XAF</p>
                              <p class="recap">Total: {{ amendementData.PrimeTotale }} XAF</p>
                              <button class="btn btn-success btn-block" @click="generatePDF">TELECHARGER L'AVIS D'AMENDEMENT</button>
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
import Topbar from "../../components/layouts/Topbar.vue";
import Sidebar from "../../components/layouts/Sidebar.vue";
import Footer from "../../components/layouts/Footer.vue";
import numberToWords from 'number-to-words';
import 'numeral/locales/fr';
import { UserStore } from '../../store/UserStore';
import QrcodeVue from 'qrcode.vue';
import numeral from 'numeral';
import { useRoute } from 'vue-router';
import useAmendements from '../../composables/amendements';

const store = UserStore();
const route = useRoute();
const role = computed(() => store.getRole)
const size = ref(100);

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
        maximumFractionDigits: 0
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

const elementToConvert = ref(null);
let isImageLoaded = true;
const html2PdfRef = ref(null);
const pdfData = ref(null);

const { amendement, getAmendement } = useAmendements();

const props = defineProps({
    id: {
        required: false,
        type: String
    }
});

onMounted(() => {
    const amendementId = props.id || route.params.id;
    if (amendementId) {
        getAmendement(amendementId);
    }
});

// Computed properties pour les données de l'amendement
const amendementData = computed(() => {
    if (!amendement.value) return {};

    const primeSource = amendement.value.prime_amendement
        || amendement.value.contrat?.primeContrats?.[0]
        || null;

    return {
        NoAmendement: amendement.value.NoAmendement,
        NoPolice: amendement.value.NoPolice,
        NomAssure: amendement.value.NomAssure || amendement.value.contrat?.assure?.Nom,
        NIU: amendement.value.NIU,
        Designation: amendement.value.Designation,
        Nature: amendement.value.Nature,
        Conditionnement: amendement.value.Conditionnement,
        DescriptionConditionnement: amendement.value.DescriptionConditionnement,
        Marque: amendement.value.Marque,
        poids: amendement.value.poids,
        ValeurAssurance: amendement.value.ValeurDevise,
        ValeurDevise: amendement.value.ValeurDevise,
        Unite: amendement.value.Unite,
        NumeroBL: amendement.value.NumeroBL || amendement.value.contrat?.marchandises?.[0]?.NumeroBL,
        NomNavire: amendement.value.NomNavire || amendement.value.contrat?.voyages?.[0]?.NomNavire,
        TypeNavire: amendement.value.TypeNavire || amendement.value.contrat?.voyages?.[0]?.TypeNavire,
        LieuSejour: amendement.value.LieuSejour || amendement.value.contrat?.voyages?.[0]?.LieuSejour,
        DureeSejour: amendement.value.DureeSejour || amendement.value.contrat?.voyages?.[0]?.DureeSejour,
        Pays: amendement.value.Paysdepart || amendement.value.contrat?.voyages?.[0]?.Paysdepart,
        LieuChargement: amendement.value.LieuChargement || amendement.value.contrat?.voyages?.[0]?.LieuChargement,
        LieuDechargement: amendement.value.LieuDechargement || amendement.value.contrat?.voyages?.[0]?.LieuDechargement,
        NomPartenaire: amendement.value.partenaire?.NomPartenaire,
        LogoPath: amendement.value.partenaire?.LogoPath,
        AdressePartenaire: amendement.value.partenaire?.AdressePartenaire,
        Telephone: amendement.value.partenaire?.Telephone,
        Email: amendement.value.partenaire?.Email,
        DateDebut: amendement.value.DateDebut,
        DateFin: amendement.value.DateFin,
        Taux: formatPercent(primeSource?.Taux),
        PrimeNette: formatCurrency(primeSource?.PrimeNette),
        Accessoires: formatCurrency(primeSource?.Accessoires),
        Taxe: formatCurrency(primeSource?.Taxe),
        PrimeTotale: formatCurrency(primeSource?.PrimeTotale),
        MontantPrime: formatCurrency(primeSource?.Montant ?? amendement.value.ValeurDevise),
        updated_at: amendement.value.updated_at,
        created_at: amendement.value.created_at,
    };
});

// Générer le numéro amendé (Police_Avenant)
const numeroAmende = computed(() => {
    if (!amendement.value?.NoAmendement) return '';
    const parts = amendement.value.NoAmendement.split('-AM');
    const numeroAvenant = parts[1] || '001';
    return `${amendement.value.NoPolice}_${numeroAvenant}`;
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
        return "AVIS DE PROROGATION FACULTES À L'IMPORTATION";
    } else if (type === 'ANNULATION') {
        return "AVIS D'ANNULATION FACULTES À L'IMPORTATION";
    } else {
        return "AVIS DE MODIFICATION FACULTES À L'IMPORTATION";
    }
});

// QR Code values
const qrcodeValue = computed(() => {
    if (!amendement.value?.NoAmendement) return '';
    return `https://epafguot.cg/verif-amendement/${amendement.value.NoAmendement}`;
});

const signataire = computed(() => {
    if (!amendement.value?.NoAmendement) return '';
    return `${amendement.value.NoAmendement} - Validé par GUOT`;
});

// Montant en lettres
const montantenlettre = computed(() => {
    if (!amendementData.value.ValeurAssurance) return '';
    try {
        const amount = parseInt(amendementData.value.ValeurAssurance);
        return numberToWords.toWords(amount, { lang: 'fr' }).toUpperCase() + ' FRANCS CFA';
    } catch (e) {
        return '';
    }
});

const generatePDF = () => {
  if (!isImageLoaded) {
    return;
  }
  const element = document.getElementById('elementToConvert');
 
html2pdf().from(element).set({
  margin: [5, 5, 5, 5],
  filename: `Avis-Amendement-${amendement.value?.NoAmendement}.pdf`
}).save();
};

const onImageLoad = () => {
  isImageLoaded = true;
 
}; 

const formatDate = (dateString) => {
  if (!dateString) return '';
  const date = new Date(dateString);
  return `${date.getDate()}/${date.getMonth() + 1}/${date.getFullYear()}`;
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

.demo1{
  background: linear-gradient(45deg, #000 1%, #fff 1%, #fff 49%, #000 49%, #000 51%, #fff 51%, #fff 99%, #000 99%);
  background-size: 6px 6px;
  background-position: 50px 50px;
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

.recap {
  font-size: 12px;
  margin-bottom: 8px;
  font-weight: 500;
}

@media print {
  .card-header {
    display: none !important;
  }
}
</style>
