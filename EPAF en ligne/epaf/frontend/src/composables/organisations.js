import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';
//import imageConversion from 'image-conversion';
import * as imageConversion from 'image-conversion';

import loadImage from 'blueimp-load-image';

export default function useOrganisations() {
    const organe = ref([])
    const contrat = ref([])
    
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getOrgane = async () => {
        let response = await server.get('/api/organe')
        organe.value = response.data.data;
        loading.value =false;
    }

    const getContrat = async (id) => {
        let {data} = await server.get('/api/contrats/' + id)
            contrat.value = data.data.contrat;
            prime.value = data.data.prime;
            voyage.value = data.voyage;
            loading.value =false;
    }

    const storeContrat = async () => {
      errors.value = '';
      const data = new FormData();
      Object.keys(form).forEach((key) => {
        data.append(key, form[key]);
      });

      try {
        await axios.post('/api/contrats', data, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        });
        toast.success('Contrat ajouté avec succès !');
        await router.push({ name: 'Contrat' });
      } catch (e) {
        if (e.response.status === 422) {
          errors.value = e.response.data.errors;
        }
      }
    };
 
   async function saveData(formData) {
    try {
      const response = await server.post('/api/savelogo', formData);
      toast.success("Logo ajouté avec succès!");
      await router.push({name: 'Organisation'})
      console.log(response.data);
    } catch (error) {
      console.error(error);
    }
  }

    return {
        organe,
        contrat,
        errors,
        toast, 
        loading,
        saveData,
        getContrat,
        storeContrat,
        getOrgane
    }
}
