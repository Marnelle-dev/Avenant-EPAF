import { ref } from 'vue'
import server from '../axios'

const cachedGaranties = ref(null)
let chargementPromise = null

export default function useGaranties() {
    const garanties = ref([])
    const garantie = ref(null)
    const loading = ref(false)
    const errors = ref('')

    const getGaranties = async () => {
        if (cachedGaranties.value) {
            garanties.value = cachedGaranties.value
            loading.value = false
            return
        }

        if (chargementPromise) {
            loading.value = true
            await chargementPromise
            garanties.value = cachedGaranties.value || []
            loading.value = false
            return
        }

        loading.value = true
        chargementPromise = server.get('/api/garanties')
            .then((response) => {
                cachedGaranties.value = response.data?.data || []
                garanties.value = cachedGaranties.value
            })
            .catch((error) => {
                console.error('Erreur lors du chargement des garanties:', error)
                errors.value = 'Impossible de charger les garanties'
            })
            .finally(() => {
                loading.value = false
                chargementPromise = null
            })

        await chargementPromise
    }

    const getGarantie = async (id) => {
        if (cachedGaranties.value) {
            garantie.value = cachedGaranties.value.find(item => item.id === id) || null
            return garantie.value
        }

        const response = await server.get('/api/garanties/' + id)
        garantie.value = response.data?.data || null
        return garantie.value
    }

    return {
        garanties,
        garantie,
        errors,
        loading,
        getGaranties,
        getGarantie,
    }
}
