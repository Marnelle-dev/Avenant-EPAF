import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useUsers() {
    const users = ref([])
    const roles = ref([])
    const user = ref([])
    const profil = ref([])
    const searchQuery = ref([])
    const  totalRecords = ref([])
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)
    const isSubmitting = ref(false);

    const getUsers = async () => {
        try {
            const response = await server.get(`/api/users`);
            users.value = response.data.users.data
            roles.value = response.data.roles
            loading.value =false;
        } catch (error) {
            console.error(error);
        }
        };

    const getUser = async (id) => {
        let response = await server.get('/api/users/' + id)
        user.value = response.data.data;
    }

    const storeUser = async (data) => {
    errors.value = '';
        try {
        isSubmitting.value = true;
        await server.post('/api/users', data);
        
        toast.success("User ajouté avec succès!");
        getUsers();
    } catch (e) {
        if (e.response.status === 422) {
        const errorMessage = e.response.data.message;
        errors.value = errorMessage;
        toast.error(errorMessage);
            }
        } finally {
    isSubmitting.value = false;
  }
}

const saveUser = async () => {
  try {
    const response = await axios.put('/api/users/' + editedUser.id, editedUser);
    if (response.status === 200) {
      // Mise à jour réussie
      toast.success("Utilisateur mis à jour avec succès !");
      await getUsersList(); // Mettre à jour la liste des utilisateurs après la mise à jour
      showModal.value = false; // Fermer le modal d'édition
    } else {
      // Gérer d'autres codes de statut de réponse en cas de besoin
      // ...
    }
  } catch (error) {
    // Gérer les erreurs
    console.error(error);
    if (error.response) {
      // La requête a été effectuée mais le serveur a renvoyé un code d'erreur
      console.error("Erreur de mise à jour de l'utilisateur :", error.response.data);
    } else {
      // Erreur inattendue (problème de connexion, etc.)
      console.error("Erreur inattendue :", error.message);
    }
  }
};

const updateUser = async (editedUser) => {
  try {
    const response = await server.put('/api/users/' + editedUser.id, editedUser);
    if (response.status === 200) {
      // Mise à jour réussie
      toast.success("Utilisateur mis à jour avec succès !");
      await getUsersList(); // Mettre à jour la liste des utilisateurs après la mise à jour
    
    } else {
      // Gérer d'autres codes de statut de réponse en cas de besoin
      // ...
    }
  } catch (error) {
    // Gérer les erreurs
    console.error(error);
    if (error.response) {
      // La requête a été effectuée mais le serveur a renvoyé un code d'erreur
      console.error("Erreur de mise à jour de l'utilisateur :", error.response.data);
    } else if (error.request) {
      // La requête a été effectuée mais aucune réponse n'a été reçue
      console.error("Aucune réponse reçue :", error.request);
    } else {
      // Erreur inattendue (problème de connexion, etc.)
      console.error("Erreur inattendue :", error.message);
    }
  }
};


    const getProfil = async () => {
        try {
            const response = await server.get(`/api/user`);
            profil.value = response.data.data
           
            loading.value =false;
        } catch (error) {
            console.error(error);
        }
        };

    const destroyUser = async (id) => {
        await axios.delete('/api/users/' + id)
        toast.success("User supprimé avec succès!");
    }

    const getUsersList = async () => {
    const response = await server.get('/api/getuserslist', {
          params: {
            search: searchQuery.value || 0
          }
      }) 
    users.value = response.data.data
    totalRecords.value = response.data.data.length; // Mettez à jour le nombre total d'enregistrements
    loading.value = false
    }
 
    async function toggleUser(user) {
    try {
    const previousStatus = user.active;
    // Inversez l'état de l'utilisateur
    user.active = !user.active;

    // Appelez l'API pour mettre à jour l'état de l'utilisateur
    await server.put(`/api/userStatus/${user.id}`, { active: user.active });
      await getUsers();
     const message = `L'utilisateur ${user.name} a été ${previousStatus ? 'désactivé' : 'activé'}.`;
    toast.success(message);
  } catch (error) {
    // Gérez les erreurs de l'API
    console.error(error);
  }
}
    return {
        users,
        user,
        errors,
        toast,
        roles,
        profil,
        loading,
        searchQuery,
        totalRecords,
        toggleUser,
        getUsers,
        getUser,
        storeUser,
        getProfil,
        updateUser,
        destroyUser,
        getUsersList,
        isSubmitting
    }
}
