import {reactive, ref } from 'vue'
import openapi from '../axios/openapi'
import { useRouter } from 'vue-router';

export default function useForm(){
    const errors = ref('')
   
    const partnerform = reactive({
        NomPartenaire:'',
        Telephone:'',
        Mobile:'',
        Email:'',
        type_partenaire_id:'',
        name:'',
        username:'',
        email:'',
        mobile:'',
        password:'',

    });

    const storePartner = async (data) => {
        errors.value = ''
        try {
            await openapi.post('/api/partner', data)
           // toast.success("Enregistrement ajouté avec succès!");
            await router.push({name: 'Login'})
        } catch (e) {
            if (e.response.status === 422) {
                errors.value = e.response.data.errors
            }
        }
    }
    
    return {
        partnerform,
        storePartner
    }
}

