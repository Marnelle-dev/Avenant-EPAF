import { defineStore } from 'pinia';

export const useChatStore = defineStore('chat', {
  state: () => ({
    messages: [],
    newMessage: '',
  }),
  actions: {
    async sendMessage(message) {
      try {
        // Envoyer le message à votre API Laravel
        await axios.post('/api/messages', { text: message });

        // Réinitialiser la zone de saisie du message
        this.newMessage = '';
      } catch (error) {
        console.error(error);
      }
    },
    async getMessages() {
      try {
        // Récupérer les messages depuis votre API Laravel
        const response = await axios.get('/api/messages');

        // Mettre à jour les messages dans le store
        this.messages = response.data;
      } catch (error) {
        console.error(error);
      }
    },
  },
});
