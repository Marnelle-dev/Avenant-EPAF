// useAccountStatus.js
import { ref, computed } from 'vue';

export default function useAccountStatus() {
  const status = ref(1); // Valeur initiale du statut (Actif: 1, Suspendu: 2)

  const toggleAccountStatus = async (assureId) => {
    try {
      const response = await server.put(`/api/assureStatus/${assureId}`, {
        statusId: status.value,
      });
      status.value = response.data.statusId; // Mise à jour de l'ID du statut dans le frontend
    } catch (error) {
      console.error(error);
    }
  };

  const statusLabel = computed(() => {
    return status.value === 1 ? 'Actif' : 'Suspendu';
  });

  const actionLabel = computed(() => {
    return status.value === 2 ? 'Suspendre le compte' : 'Activer le compte';
  });

  return {
    status,
    toggleAccountStatus,
    statusLabel,
    actionLabel,
  };
}
