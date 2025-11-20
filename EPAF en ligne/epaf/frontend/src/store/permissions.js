import { defineStore } from 'pinia'

export const usePermissionsStore = defineStore({
  id: 'permissions',
  state: () => ({
    userPermissions: []
  }),
  actions: {
    async fetchUserPermissions() {
      const response = await fetch('/api/user/permissions')
      const permissions = await response.json()
      this.userPermissions = permissions
    }
  }
})


/* 
<template>
  <div>
    <ul>
      <li v-permission="[ 'menu1', 'menu2' ]">Menu 1</li>
      <li v-permission="[ 'menu2', 'menu3' ]">Menu 2</li>
      <li v-permission="[ 'menu3', 'menu4' ]">Menu 3</li>
    </ul>
  </div>
</template>

<script setup>
import { permission } from './directive.js'
import { usePermissionsStore } from './store.js'

const store = usePermissionsStore()

</script>

<script>
import { onMounted } from 'vue'

export default {
  name: 'MenuComponent',
  directives: {
    permission,
  },
  setup() {
    onMounted(() => {
      store.fetchUserPermissions()
    })

    return {
      userPermissions: store.userPermissions
    }
  }
}
</script>
Dans cet exemple, nous avons importé le store usePermissionsStore de notre fichier store.js et l'avons initialisé à l'aide de l'API useStore. Nous avons également appelé l'action fetchUserPermissions lorsque le composant est monté à l'aide de l'API onMounted.

Nous pouvons ensuite accéder aux autorisations de l'utilisateur à partir du store en utilisant la variable userPermissions retournée dans la fonction setup. Nous pouvons utiliser la directive v-permission pour masquer les menus qui ne sont pas accessibles à l'utilisateur en passant les autorisations requises comme argument à la directive, comme expliqué précédemment.





 */