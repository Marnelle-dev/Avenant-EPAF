import { defineStore } from 'pinia'
import server from '../axios'
export const authStore = defineStore({
     id: 'Auth',
    state: ()=> ({
        role: null,
       
    }),

    getters:{
      getRole: (state) => state.role,
      
    },

    actions:{
        async setRole(){
            const data = await server.get('/api/get-roles')
            this.role = data.data;
   
        },
        removeUser: function(){
            this.role = 0
            localStorage.removeItem('user')
        },
        
    }

});
export default authStore
