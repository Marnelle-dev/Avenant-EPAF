import { ref } from 'vue'
import server from '../axios'
import { useToast } from "vue-toastification";
import { useRouter } from 'vue-router';

export default function useAmendements() {
    const totalRecords = ref('');
    const searchQuery = ref('');
    const amendements = ref([])
    const amendement = ref([])
    const form = ref([])
    const currentPage = ref(1);
    const totalPages = ref(0);
    const router = useRouter()
    const errors = ref('')
    const toast = useToast()
    const loading = ref(true)
    const isSubmitting = ref(false);
    
    // Protection contre les appels multiples
    let isFetching = false;
    let lastRequestTime = 0;
    const REQUEST_THROTTLE = 250; // 250 ms entre les requêtes
    let pendingRequestId = 0;

    const getAmendements = async (page = 1) => {
        try {
            // Protection contre les appels multiples
            if (isFetching) {
                return;
            }

            const now = Date.now();
            if (now - lastRequestTime < REQUEST_THROTTLE) {
                return;
            }
            isFetching = true;
            lastRequestTime = now;
            loading.value = true;
            const requestId = ++pendingRequestId;
            
            // Mettre à jour la page courante
            currentPage.value = page;
            
            let response = await server.get('/api/amendements', {
                params: {
                    search: searchQuery.value || '',
                    page: page
                }
            })
            
            if (requestId !== pendingRequestId) {
                return;
            }

            // Gérer la structure de réponse de l'API
            if (response.data.success && response.data.data) {
                amendements.value = response.data.data;
                totalPages.value = response.data.last_page || 1;
                currentPage.value = response.data.current_page || page;
            } else if (Array.isArray(response.data)) {
                amendements.value = response.data;
                totalPages.value = 1;
                currentPage.value = 1;
            } else {
                amendements.value = [];
                totalPages.value = 1;
                currentPage.value = 1;
            }
            
            loading.value = false;
        } catch (error) {
            console.error('Erreur amendements:', error.message);
            amendements.value = [];
            totalPages.value = 1;
            currentPage.value = 1;
            loading.value = false;
            toast.error('Erreur lors de la récupération des amendements');
        } finally {
            isFetching = false;
        }
    }

    const getAmendement = async (id) => {
        try {
            loading.value = true;
            let { data } = await server.get('/api/amendements/' + id)
            amendement.value = data.data || data;
            loading.value = false;
        } catch (error) {
            console.error('Erreur lors de la récupération de l\'amendement:', error);
            loading.value = false;
            toast.error('Erreur lors de la récupération de l\'amendement');
        }
    };

    const fetchContratsDisponibles = async (term = '') => {
        try {
            const response = await server.get('/api/amendements/contrats/disponibles', {
                params: {
                    search: term || '',
                    limit: 25,
                },
            });

            if (response.data?.success) {
                return response.data.contrats || [];
            }

            return [];
        } catch (error) {
            console.error('Erreur lors du chargement des contrats disponibles:', error);
            return [];
        }
    };

    // Nouvelle fonction pour rechercher un contrat par numéro de police
    const rechercherContrat = async (noPolice) => {
        try {
            const response = await server.get(`/api/amendements/rechercher-contrat/${noPolice}`);
            if (response.data.success && response.data.contrat) {
                return response.data.contrat; // L'API retourne 'contrat', pas 'data'
            } else {
                return null;
            }
        } catch (error) {
            return null;
        }
    };

    const storeAmendement = async (data) => {
        errors.value = '';
        isSubmitting.value = true;
        
        try {
            const response = await server.post('/api/amendements', data);
            toast.success('Amendement ajouté avec succès !');
            await router.push({ name: 'Amendement' });
        } catch (e) {
            console.error(' Erreur lors de la création:', e);
            if (e.response?.status === 422) {
                errors.value = e.response.data.errors;
            } else {
                console.error(' Erreur serveur:', e.response?.data);
                toast.error('Erreur lors de la création de l\'amendement');
            }
        } finally {
            isSubmitting.value = false;
        }
    };

    const updateAmendement = async (id, data) => {
        errors.value = '';
        try {
            await server.put('/api/amendements/' + id, data);
            toast.success('Amendement mis à jour avec succès !');
            await router.push({ name: 'Amendement' });
        } catch (e) {
            if (e.response?.status === 422) {
                errors.value = e.response.data.errors;
            } else {
                toast.error('Erreur lors de la mise à jour');
            }
            throw e; // Propager l'erreur pour la gestion dans le composant
        }
    };

    const destroyAmendement = async (id) => {
        try {
            await server.delete('/api/amendements/' + id);
            toast.success('Amendement supprimé avec succès !');
            await getAmendements();
        } catch (e) {
            toast.error('Erreur lors de la suppression');
        }
    };

    // ✅ MISE À JOUR : Utilise POST au lieu de PATCH
    const validerAmendement = async (id) => {
        try {
            console.log('🚀 Tentative de validation avec POST:', id);
            await server.post('/api/amendements/' + id + '/valider');
            toast.success('Amendement validé avec succès !');
            await getAmendements();
        } catch (e) {
            console.error('❌ Erreur validation:', e);
            toast.error('Erreur lors de la validation');
        }
    };

    const rejeterAmendement = async (id, raison) => {
        try {
            await server.post('/api/amendements/' + id + '/rejeter', { raison });
            toast.success('Amendement rejeté avec succès !');
            await getAmendements();
        } catch (e) {
            toast.error('Erreur lors du rejet');
        }
    };

    const soumettreAmendement = async (id) => {
        try {
            await server.post('/api/amendements/' + id + '/soumettre');
            toast.success('Amendement soumis avec succès !');
            await getAmendements();
        } catch (e) {
            toast.error('Erreur lors de la soumission');
            throw e; // Propager l'erreur pour la gestion dans le composant
        }
    };

    const goToPage = (page) => {
        // Vérifier que la page est valide et différente de la page courante
        if (page >= 1 && page <= totalPages.value && page !== currentPage.value) {
            getAmendements(page);
        }
    };

    return {
        amendements,
        amendement,
        errors,
        form,
        toast,
        loading,
        currentPage,
        totalPages,
        goToPage,
        searchQuery,
        totalRecords,
        getAmendements,
        getAmendement,
        fetchContratsDisponibles,
        rechercherContrat,
        isSubmitting,
        storeAmendement,
        updateAmendement,
        destroyAmendement,
        validerAmendement,
        rejeterAmendement,
        soumettreAmendement
    }
} 