import { defineStore } from 'pinia'
import server from '../axios'

export const UserStore = defineStore({
    id: 'UserAuth',
    state: ()=> ({
        token: localStorage.getItem('token') || 0,
        user: null,
        role: null,
    }),

    getters:{
       // getToken: function(){
       //     return this.token
      //  }

      getToken: state => state.token,
      getUser: (state) => state.user,
      getRole: (state) => state.role,
     // getUser: state => state.user
    },

    actions:{
        setToken: function(token){
            this.token = token
            localStorage.setItem('token', token)
        },

        async setUser(){
            const data = await  server.get('/api/user');
            this.user = data.data; 
        },

        async setRole(){
            const data = await server.get('/api/get-roles')
            this.role = data.data.role;  
        },

        removeToken: function(){
            this.token = 0
            localStorage.removeItem('token')
        },

        removeUser: function(){
            this.user = 0
            localStorage.removeItem('user')
        }
    }

});
export default UserStore
