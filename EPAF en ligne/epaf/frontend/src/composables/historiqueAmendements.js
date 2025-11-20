import { ref } from 'vue'
import server from '../axios'

export default function useHistoriqueAmendements() {
    const historique = ref([])
    const loading = ref(false)
    const error = ref(null)

    /**
     * Obtenir l'historique complet d'un amendement
     */
    const getHistoriqueAmendement = async (noAmendement) => {
        loading.value = true
        error.value = null
        
        try {
            const response = await server.get(`/historique-amendements/amendement/${noAmendement}`)
            
            if (response.data.success) {
                historique.value = response.data.data
                return response.data.data
            } else {
                throw new Error(response.data.message || 'Erreur lors de la récupération de l\'historique')
            }
        } catch (err) {
            error.value = err.message || 'Erreur lors de la récupération de l\'historique'
            console.error('Erreur getHistoriqueAmendement:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    /**
     * Obtenir l'historique d'une police
     */
    const getHistoriquePolice = async (noPolice) => {
        loading.value = true
        error.value = null
        
        try {
            const response = await server.get(`/historique-amendements/police/${noPolice}`)
            
            if (response.data.success) {
                historique.value = response.data.data
                return response.data.data
            } else {
                throw new Error(response.data.message || 'Erreur lors de la récupération de l\'historique')
            }
        } catch (err) {
            error.value = err.message || 'Erreur lors de la récupération de l\'historique'
            console.error('Erreur getHistoriquePolice:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    /**
     * Obtenir le résumé des modifications d'un amendement
     */
    const getResumeModifications = async (noAmendement) => {
        loading.value = true
        error.value = null
        
        try {
            const response = await server.get(`/historique-amendements/resume/${noAmendement}`)
            
            if (response.data.success) {
                return response.data.data
            } else {
                throw new Error(response.data.message || 'Erreur lors de la récupération du résumé')
            }
        } catch (err) {
            error.value = err.message || 'Erreur lors de la récupération du résumé'
            console.error('Erreur getResumeModifications:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    /**
     * Obtenir l'historique par type de modification
     */
    const getHistoriqueParType = async (type, amendement = null) => {
        loading.value = true
        error.value = null
        
        try {
            const params = { type }
            if (amendement) {
                params.amendement = amendement
            }
            
            const response = await server.get('/historique-amendements/par-type', { params })
            
            if (response.data.success) {
                return response.data.data
            } else {
                throw new Error(response.data.message || 'Erreur lors de la récupération de l\'historique')
            }
        } catch (err) {
            error.value = err.message || 'Erreur lors de la récupération de l\'historique'
            console.error('Erreur getHistoriqueParType:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    /**
     * Obtenir l'historique par champ modifié
     */
    const getHistoriqueParChamp = async (champ, amendement = null) => {
        loading.value = true
        error.value = null
        
        try {
            const params = { champ }
            if (amendement) {
                params.amendement = amendement
            }
            
            const response = await server.get('/historique-amendements/par-champ', { params })
            
            if (response.data.success) {
                return response.data.data
            } else {
                throw new Error(response.data.message || 'Erreur lors de la récupération de l\'historique')
            }
        } catch (err) {
            error.value = err.message || 'Erreur lors de la récupération de l\'historique'
            console.error('Erreur getHistoriqueParChamp:', err)
            throw err
        } finally {
            loading.value = false
        }
    }

    /**
     * Formater une entrée d'historique pour l'affichage
     */
    const formaterEntreeHistorique = (entree) => {
        const types = {
            'creation': 'Création',
            'modification': 'Modification',
            'soumission': 'Soumission',
            'validation': 'Validation',
            'rejet': 'Rejet'
        }

        const champs = {
            'Designation': 'Désignation',
            'Nature': 'Nature',
            'Specifictes': 'Spécificités',
            'Conditionnement': 'Conditionnement',
            'DescriptionConditionnement': 'Description du conditionnement',
            'ValeurDevise': 'Valeur',
            'Unite': 'Unité',
            'poids': 'Poids',
            'Marque': 'Marque',
            'NumeroBL': 'Numéro BL',
            'garantie_id': 'Garantie',
            'DateDebut': 'Date début',
            'DateFin': 'Date fin',
            'statut': 'Statut'
        }

        return {
            ...entree,
            typeFormate: types[entree.type_modification] || entree.type_modification,
            champFormate: champs[entree.champ_modifie] || entree.champ_modifie,
            dateFormatee: new Date(entree.created_at).toLocaleString('fr-FR'),
            utilisateur: entree.user?.name || 'Utilisateur inconnu'
        }
    }

    /**
     * Grouper l'historique par amendement
     */
    const grouperParAmendement = (historique) => {
        const groupes = {}
        
        historique.forEach(entree => {
            if (!groupes[entree.NoAmendement]) {
                groupes[entree.NoAmendement] = []
            }
            groupes[entree.NoAmendement].push(entree)
        })
        
        return groupes
    }

    /**
     * Grouper l'historique par champ
     */
    const grouperParChamp = (historique) => {
        const groupes = {}
        
        historique.forEach(entree => {
            if (!groupes[entree.champ_modifie]) {
                groupes[entree.champ_modifie] = []
            }
            groupes[entree.champ_modifie].push(entree)
        })
        
        return groupes
    }

    /**
     * Filtrer l'historique par période
     */
    const filtrerParPeriode = (historique, dateDebut, dateFin) => {
        return historique.filter(entree => {
            const dateEntree = new Date(entree.created_at)
            return dateEntree >= dateDebut && dateEntree <= dateFin
        })
    }

    return {
        // État
        historique,
        loading,
        error,
        
        // Méthodes
        getHistoriqueAmendement,
        getHistoriquePolice,
        getResumeModifications,
        getHistoriqueParType,
        getHistoriqueParChamp,
        
        // Utilitaires
        formaterEntreeHistorique,
        grouperParAmendement,
        grouperParChamp,
        filtrerParPeriode
    }
}
