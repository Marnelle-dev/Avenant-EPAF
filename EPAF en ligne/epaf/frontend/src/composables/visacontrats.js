import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useVisas() {
    const contratId = ref('');
    const statutId = ref('');
    const NoPolice = ref('');
    const comm = ref('');
    const password = ref('');
    const mystatus = ref([]);
    const voyage = ref([]);
    const router = useRouter();
    const errors = ref('');
    const toast = useToast();
    const loading = ref(true);
    const isLoading = ref(false);
    
    const Soumettre = () => {
    const data = {
      contratId: contratId.value._value,
      statutId: statutId.value._value,
    };

    server.post('/api/validations', data)
      .then(response => {
        console.log(response.data);
      })
      .catch(error => {
        console.error(error);
      });
      toast.success("Contrat mis à jour avec succès!");
      router.push({ name: 'Contrat' })
      location.reload();
  };

  const Onapprouve = async () => {
    if (password.value.length === 0) {
    toast.error("Veuillez confirmer votre mot de passe");
    return;
    }

    isLoading.value = true;

     const data = { 
      statutId: statutId.value._value,
      contratId: contratId.value._value,
      mystatus: mystatus.value._value,
      password: password.value,
      comm: comm.value
    };

    try {
    await server.post('/api/validations', data);
      toast.success("Contrat signé et envoyé avec succès!");
      router.push({ name: 'Contrat' })
      location.reload();
     } catch (error) {
      console.error(error);
      if (error.response && error.response.status === 401) {
      toast.error("Mot de passe incorrect");
    }else{
      toast.error("Une erreur est survenue lors de l'envoi de la requête");
    }
    }finally{
    isLoading.value = false;
  };
  }

   const Valider = () => {
    const data = {
      contratId: contratId.value._value,
      statutId: statutId.value._value,
      NoPolice: NoPolice.value._value,
    };

    server.post('/api/validations', data)
      .then(response => {
        console.log(response.data);
      })
      .catch(error => {
        console.error(error);
      });
      toast.success("Contrat mis à jour avec succès!");
      router.push({ name: 'Contrat' })
      location.reload();
  };

    return {
        contratId,
        statutId,
        NoPolice,
        errors,
        password,
        mystatus,
        comm,
        Onapprouve,
        toast,
        loading,
        Soumettre,
        isLoading
    }
}
