<template>
<body data-bs-spy="scroll" data-bs-target="#navbar-example">
    <div class="layout-wrapper landing">
    <NavbarVue/>

    <section class="section pb-0 hero-section" id="hero">
        <div class="bg-overlay bg-overlay-pattern"></div>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-sm-10">
                    <div class="text-center mt-lg-2 pt-1">
                        <h3 class="display-8 fw-semibold mb-3 lh-base">Authentification du certificat</h3>
                    </div>
                    <div class="mt-0 mt-sm-1 pt-sm-1">
                        <div class="card mt-2">
                        <div class="card-body p-4">
                          <div v-if="errors.length > 0">
                            <div class="text-red rounded font-bold">
                                <p class="text-sm">
                                {{ errors }}
                                </p>
                            </div>
                            </div>
                        <div>
                          <div class="row">
                            <div class="col-lg-12 col-sm-10 mb-3">
                            <label for="nom" class="form-label">Vérifiez l'authenticité de votre certificat: <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" v-model="searchQuery" @input="handleInput" placeholder="Police d'assurance ou numéro du certificat ici..." />
                            </div>
                        <div v-if="certificat && Object.keys(certificat).length > 0">
                         <div class="table-responsive table-card pt-3">
                          <table class="full-width-table demo" border=1 cellspacing=0 cellpadding=0
                          style='border-collapse:collapse;border: none; ' table-centered >
                          <tr style="margin-bottom: 0.1rem">
                         <td valign="top" style="width:50%; border: solid 1.0pt; border-right: solid windowtext 1.0pt; text-align: left;">
                            <div style="display: flex; align-items: center;">
                             <img v-bind:src="certificat.LogoPath" :width="150" alt="LOGO ASSUREUR" id="logo-img">
                              <!-- <img v-bind:src="imageUrl" @load="onImageLoad" :height="90" alt="LOGO ASSUREUR" id="logo-img"> -->
                              <p style="margin-left: 10px; weight margin-right: 0; font-size:12px; font-weight: bold;">
                                <!-- {{certificat.NomPartenaire }} -->
                                <br> 
                              </p>
                               
                            </div>
                            <p style="left: 0; text-align: left; margin-bottom: 0.1rem">
                            Adresse: {{ certificat.AdressePartenaire }},
                            Tél: {{ certificat.Telephone }},
                            Email: {{ certificat.Email }}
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
                          style='font-size:18.0pt; margin-bottom: 0.1rem'>CERTIFICAT D’ASSURANCES FACULTES <span
                          style='text-transform:uppercase'>à</span> L’IMPORTATION</span></b></p>
                                                  
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt; border-top:none;
                          border-bottom:solid;  border-right:solid 1.0pt;border-right:solid windowtext 1.0pt;;
                          padding:0cm 1pt 0cm 1pt; size:16px;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b>N°: {{certificat.NumeroCert}}</b></p>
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
                          pour son compte que pour le compte de qui il appartiendra : {{certificat.NomAssure}}</span></b></p>

                          </td>
                          <td width=247 colspan=2 valign=top style='width:185.1pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Application à la police
                          n°: {{certificat.NoPolice}}</span></b></p>
                         
                          </td>
                          <td width=141 colspan=2 valign=top style='width:105.5pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 1pt 0cm 1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Date:  Date: {{ formatDate(certificat.updated_at) }}</span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=331 rowspan=2 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 1pt 0cm -1pt; height:1pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span 
                          style='font-size:8.0pt;font-family:"Arial",sans-serif'>Marchandises (nature et nombre de colis): Designation: {{ certificat.Designation }}, nature: {{ certificat.Nature }}, Conditionnement: {{ certificat.Conditionnement }} 
                            {{ certificat.Designation }}     </span></b></p>
                                                   
                          </td>
                          <td width=142 valign=top style='width:106.3pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:1cm;  text-align:left; margin-bottom: 0.1rem'><b>Poids: {{certificat.poids}} kg</b></p>
                        
                          </td>
                          <td width=246 colspan=3 valign=top style='width:184.3pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.0pt'>
                          <p style='margin-left:0cm;   text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>N°: {{ certificat.NumeroBL }} </span></b></p>
                          </td>
                          </tr>
                          <tr>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt;height:1.5pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Marques: {{certificat.Marque}}</span></b></p>
                        
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span lang=EN-US
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Navire et/ou autre moyen
                          de transport: Nom: {{certificat.NomNavire}} Type: {{certificat.TypeNavire}}</span></b></p>
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Voyage : (lieu de
                          transit ou transbordement éventuel):  {{certificat.LieuSejour}} durée du séjour {{certificat.DureeSejour}};  {{certificat.Pays}} / {{certificat.LieuChargement}} => Républiaue du Congo / {{certificat.LieuDechargement}}</span></b></p>
                       
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;padding:0cm 5.4pt 0cm 5.4pt'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>En cas d’avaries à
                          destination pour les constatations s’adresser à: {{certificat.NomPartenaire }}</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Pour le paiement des dommages
                          susceptibles d’être mis à la charge des assureurs, addresser le dossier
                          complet à : {{certificat.NomPartenaire }}</span></b></p>
                         
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
                          border-top:none;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>Valeur d’assurance (en
                          chiffres): {{certificat.ValeurAssurance}} XAF</span></b></p>
                         
                         
                          </td>
                          <td width=387 colspan=4 valign=top style='width:290.6pt;border-top:none;
                          border-left:none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:left; margin-bottom: 0.1rem'><b><span
                          style='font-size:8.0pt;font-family:"Arial",sans-serif;'>(En lettres /letters): {{ certificat.ValeurAssurance ? enLettres(certificat.ValeurAssurance).toUpperCase() : '' }}</span></b></p>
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
                          voyage: {{formatDate(certificat.DateDebut)}} </span></b></p>
                          
                          </td>
                          </tr>
                          <tr>
                          <td width=331 valign=top style='width:248.1pt;border-top:none;border-left:
                          solid windowtext 1.0pt;border-bottom:none;border-right:solid windowtext 1.0pt;'>
                          <p style='margin-left:0cm;  text-align:center; margin-bottom: 0.1rem'><b><span
                          style='font-size:12.0pt;font-family:"Arial",sans-serif; paddind-top:10px;' >RESUME DES PRINCIPALES
                          CONDITIONS D’ASSURANCE</span></b></p>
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
                          <td width=331 rowspan=7 valign=top style='width:248.1pt;border:solid windowtext 1.0pt;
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
                          padding:0cm 5.4pt 0cm 5.4pt'>{{certificat.Taux}} %
                        
                          </td>
                          <td width=116 valign=top style='width:87.15pt;border-top:none;border-left:
                          none;border-bottom:solid windowtext 1.0pt;border-right:solid windowtext 1.0pt;
                          padding:0cm 5.4pt 0cm 5.4pt'>
                          {{certificat.ValeurAssurance}} XAF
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
                          10.0pt'>{{certificat.PrimeNette}} XAF</span></p>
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
                          10.0pt'>{{certificat.Accessoires }} XAF</span></p>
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
                          10.0pt'>{{certificat.taxe }} XAF</span></p>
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
                          10.0pt'> {{certificat.PrimeTotale}} XAF</span></p>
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

                            <center>
                                <div class="col-xl-10">
                                <p style='margin-top:0cm;margin-right:-42.45pt;margin-bottom:
                                0cm;margin-left:-42.55pt;margin-bottom:.0001pt'><b><span lang=EN-US
                                style='font-size:8.0pt;font-family:"Arial",sans-serif'>Toute indemnité pour
                                perte ou avaries sera payée, dans les conditions générales prévues et remises   entre les mains du porteur de l’original du certificate d’assurance
                                et des pieces justificatives de la réclamation.</span></b></p>

                                <p style='margin-top:0cm;margin-right:-42.45pt;margin-bottom:
                                0cm;margin-left:-42.55pt;margin-bottom:.0001pt'><i><span lang=EN-US
                                style='font-size:7.0pt;font-family:"Arial",sans-serif'>All indemnities for loss
                                or damage will be paid, in accordance with the terms and conditions of Article
                                27 of Marine Cargo Insurance Policy to the holder of the original insurance
                                certificate and of the substantiating documents.</span></i></p>
                            </div>
                            </center>

                                    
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
    </section>
   
    </div>
</body> 
</template>
<script setup>
import axios from 'axios';
import { useToast } from "vue-toastification";
import { onMounted, reactive, ref, watch } from 'vue';
import NavbarVue from './layouts/front/Navbar.vue';
import useAuthentificate from '../composables/authcertificates';
import FrontFooterVue from './layouts/front/FrontFooter.vue';
import QrcodeVue from 'qrcode.vue';
let debounceTimer = null;
const size = ref(100);
 
const { errors, searchQuery, certificat, searchCertificat } = useAuthentificate()

const handleInput = () => {
  clearTimeout(debounceTimer);
  
  debounceTimer = setTimeout(() => {
    const searchValue = searchQuery.value;
    
    if (searchValue) {
      searchCertificat();
    } else {
      certificat.value = []; // Effacer les données du certificat lorsque la recherche est vide
    }
  }, 500); // Délai de 500 millisecondes (ajustez selon vos besoins)
};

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
<style scoped>


.full-width-table.demo td {
  margin-bottom: 0.1rem; /* Suppression de la marge inférieure des cellules */
}

.demo {
  background-color: rgba(255, 255, 255, 0.9); /* Adjust the last value (0.5) to set the desired opacity */
  background-image: linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%), linear-gradient(45deg, #ccc 25%, transparent 25%, transparent 75%, #ccc 75%);
  background-size: 5px 5px;
  background-position: 0 0, 5px 5px;
  width: 100%;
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