import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useAuthentificate() {
    const certificat = ref([])
    const searchQuery = ref('');
    const qrcode = ref('');
    const router = useRouter()
    const primecontrat = ref([])
    const montantenlettre = ref([])
    const qrcodeValue = ref('');
    const signataire = ref('');
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    async function searchCertificat() {
    try {
      let response = await axios.get('/api/authcertificat', {
        params: {
          search: searchQuery.value || 0,
        },
      });
       const { message, certificat: certData } = response.data;
      certificat.value = certData;

      const lienAuthentification = `${'https://epaf.guot.cg'}/auth-certificat/${data.certificat.id}`;
        const messageAuthentification = "Cliquez sur le lien pour authentifier le certificat";
        const numeropolice = "Le Numéro de police est:";
        if(certificat.value){
        signataire.value = `${data.certificat.NomPartenaire} ${data.certificat.AdressePartenaire} ${data.certificat.Telephone} ${data.certificat.Email} Signé par: ${data.primecontrat.name}`;
         }
        if (certificat.value && lienAuthentification) {
            qrcodeValue.value = `${numeropolice} ${certificat.value.NoPolice} ${messageAuthentification} ${lienAuthentification}`;
            }
         if (message === 'Certificat trouvé') {
            errors.value = []; // Initialiser errors comme un tableau vide
            } else if (message === 'Certificat non trouvé') {
            errors.value.push('Aucun certificat trouvé'); // Ajouter le message d'erreur au tableau errors
            }
      //certificat.value = response.data.certificat;
    } catch (error) {
      errors.value = error.message;
    }
  }


  const getCertificat = async (id) => {
        let { data } = await axios.get('/api/verifcertificat/' +id)
        primecontrat.value = data.primecontrat;
        montantenlettre.value = data.montantenlettre;


        const lienAuthentification = `${'https://epaf.guot.cg'}/cert/${data.primecontrat.id}/auth`;
        const messageAuthentification = "Cliquez sur le lien pour authentifier le certificat";
        const numeropolice = "Le Numéro de police est:";
       
        if(primecontrat.value){
        signataire.value = `${data.primecontrat.NomPartenaire} ${data.primecontrat.AdressePartenaire} ${data.primecontrat.Telephone} ${data.primecontrat.Email} Signé par: ${data.primecontrat.name}`;
        }
         
        if (primecontrat.value && lienAuthentification) {
            qrcodeValue.value = `${numeropolice} ${primecontrat.value.NoPolice} ${messageAuthentification} ${lienAuthentification}`;
            //qrcodeValue.value = `${numeropolice} ${primecontrat.value.NoPolice} <a href="${lienAuthentification}" target="_blank">${messageAuthentification}</a>`;
        }
  
        const response = await fetch(data.primecontrat.LogoPath);
       // const response = await server.get(data.primecontrat.LogoPath);
        const blob = await response.blob();
        const imageFile = new File([blob], 'image.png', { type: blob.type });
        imageUrl.value = URL.createObjectURL(imageFile);
    }

    return {
        errors,
        signataire,
        certificat,
        qrcodeValue,
        primecontrat,
        searchQuery, 
        getCertificat,
        montantenlettre,
        searchCertificat,   
    }
}