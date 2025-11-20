import { ref } from 'vue'
import server from '../axios'
import axios from "axios";
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useModules() {
    const messages = ref([])
    const message = ref([])
    const messageactif = ref([])    
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)

    const getMessages = async () => {
        let response = await server.get('/api/messages')
        messages.value = response.data.data;
       loading.value =false;
    }

    const getMessageactif = async () => {
        try {
            const response = await server.get('/api/messagesinfo')
            messageactif.value = response.data?.data ?? []
        } catch (error) {
            if (error.response?.status === 404) {
                messageactif.value = []
            } else {
                console.error('Erreur lors du chargement du message actif:', error)
            }
        } finally {
            loading.value = false;
        }
    }


    const storeMessage = async (data) => {
        errors.value = ''
        try {
            await server.post('/api/messages', data)
            toast.success("Message ajouté avec succès!");
            await router.push({name: 'Message'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    const updateMessage = async (id) => {
        errors.value = ''
        try {
            await axios.put('/api/messages/' + id, message.value)
            toast.success("message mis à jour avec succès!");
            await router.push({name: 'Message'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }

    const destroyMessage = async (id) => {
        await axios.delete('/api/messages/' + id)
        toast.success("Message supprimé avec succès!");
    }

    return {
        messages,
        message,
        errors,
        toast,
        loading,
        messageactif,
        getMessages,
       // getMessage,
        storeMessage,
        updateMessage,
        destroyMessage,
        getMessageactif,
    }
}
