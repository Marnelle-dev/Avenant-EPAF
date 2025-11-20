import { ref } from 'vue'
import server from '../axios'

    const partenaires = ref([])
const loading = ref(false)
const error = ref(null)

export function usePartenaires() {
    const getPartenaires = async () => {
        loading.value = true
        error.value = null
        
        try {
            console.log(' Chargement des partenaires...')
            
            // Essayer d'abord le nouvel endpoint simple pour amendements
            try {
                const response = await server.get('/api/partenaires-amendements')
                console.log(' Réponse API partenaires-amendements:', response.data)

                if (response.data && response.data.success && response.data.data) {
                    partenaires.value = response.data.data
                    console.log(' Partenaires chargés via endpoint amendements:', partenaires.value.length)
                    return
                } else {
                    console.log(' Structure de réponse inattendue:', response.data)
                }
            } catch (err) {
                console.log(' Endpoint amendements échoué, tentative avec endpoint principal...')
            }

            // Fallback sur l'endpoint principal
            try {
                const response = await server.get('/api/partenaires')
                console.log(' Réponse API partenaires:', response.data)
                
                if (response.data && response.data.data) {
                    partenaires.value = response.data.data
                    console.log(' Partenaires chargés via endpoint principal:', partenaires.value.length)
                    return
                } else {
                    console.log(' Structure de réponse inattendue:', response.data)
                }
            } catch (err) {
                console.log(' Endpoint principal échoué, tentative avec endpoint de test...')
            }
            
            // Fallback sur l'endpoint de test
            try {
                const testResponse = await server.get('/api/test/partenaires')
                console.log('Réponse API test partenaires:', testResponse.data)
                
                if (testResponse.data && testResponse.data.success && testResponse.data.partenaires) {
                    // Convertir le format de test vers le format attendu
                    partenaires.value = testResponse.data.partenaires.map(p => ({
                        id: p.id,
                        NomPartenaire: p.nomPartenaire,
                        CodePartenaire: p.codePartenaire,
                        statut_id: p.statut_id
                    }))
                    console.log(' Partenaires chargés via endpoint de test:', partenaires.value.length)
                } else {
                    console.log(' Structure de réponse de test inattendue:', testResponse.data)
                    partenaires.value = []
                }
            } catch (testErr) {
                console.error(' Endpoint de test également échoué:', testErr)
                partenaires.value = []
            }
            
        } catch (err) {
            console.error(' Erreur lors du chargement des partenaires:', err)
            error.value = err.response?.data?.message || 'Erreur lors du chargement des partenaires'
            partenaires.value = []
        } finally {
            loading.value = false
        }
    }

    return {
        partenaires,
        loading,
        error,
        getPartenaires
    }
}

// Export par défaut pour compatibilité avec l'ancien code
export default usePartenaires
