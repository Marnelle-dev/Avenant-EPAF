import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function usePrints() {
    const certificat = ref([])
    const primecontrat = ref([])
    const montantenlettre = ref([])
    const qrcode = ref('');
    const qrcodeValue = ref('');
    const signataire = ref('');
    const router = useRouter()

    const toast = useToast()
    const imageUrl = ref('');
    const isImageLoaded = ref(false);
    const loading = ref(true)

    const getCertificat = async (id) => {
        let { data } = await server.get('/api/certificat/' +id)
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
        imageUrl,
        isImageLoaded,
        certificat, 
        signataire, 
        qrcodeValue,
        primecontrat,
        getCertificat,
        montantenlettre
    }
}
