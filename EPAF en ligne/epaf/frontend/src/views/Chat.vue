<template>
  <div>
    <ul>
      <li v-for="message in messages" :key="message.id">
        {{ message.text }}
      </li>
    </ul>
    <input v-model="newMessage" type="text" placeholder="Type your message...">
    <button @click="sendMessage">Send</button>
  </div>
</template>

<script>
import { useChatStore } from '../stores/chat';

export default {
  setup() {
    const chatStore = useChatStore();

    const sendMessage = async () => {
      await chatStore.sendMessage(chatStore.newMessage);
    };

    return {
      messages: chatStore.messages,
      newMessage: chatStore.newMessage,
      sendMessage,
    };
  },
};
</script>
