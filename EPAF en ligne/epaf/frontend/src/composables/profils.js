import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useProfils() {
    const user = ref([])
    const profil = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    /* const getUsers = async () => {
        let response = await server.get('/api/users')
        users.value = response.data.users;
        roles.value = response.data.roles;
        loading.value =false;
    } */

    const getUser = async () => {
        try {
            const response = await server.get(`/api/moi`);
            user.value = response.data.data
            loading.value =false;
        } catch (error) {
            console.error(error);
        }
    };

    async function updateUser(formData) {
        try {
            const response = await server.post('/api/moi', formData);
            toast.success("Photo ajoutée avec succès!");
            await router.push({ name: 'Profil' })
            console.log(response.data);
        } catch (error) {
            console.error(error);
        }
    };


  const changePassword = async (data) => {
    if (data.newPassword.length < 8) {
    toast.error("Le nouveau mot de passe doit comporter au moins 8 caractères.");
    return;
    }

    if (data.newPassword !== data.confirmPassword) {
    toast.error("Les champs du nouveau mot de passe et de confirmation ne correspondent pas.");
    return;
  }
    errors.value = '';
  try {
    const response = await server.put('/api/changePassword', data);
    toast.success("Mot de passe changé avec succès.");
    getUser();
    this.form.currentPassword = '';
    this.form.newPassword = '';
    this.form.confirmPassword = '';
   return; // Sortir de la fonction après le message de succès
  } catch (error) {
    if (error.response && error.response.status === 400) {
      toast.error("Mot de passe actuel incorrect.");
    } 
    console.error(error);
  }
};

    return {
        user,
        errors,
        toast,  
        profil,
        loading,     
        getUser,
        updateUser,
        changePassword
    }
}
