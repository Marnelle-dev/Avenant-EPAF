<template>
  <div v-if="isVisible" class="confirm-dialog-overlay" @click="handleOverlayClick">
    <div class="confirm-dialog" :class="type" @click.stop>
      <!-- Icône du type de confirmation -->
      <div class="confirm-icon">
        <i :class="iconClass"></i>
      </div>
      
      <!-- Titre -->
      <h4 class="confirm-title">{{ title }}</h4>
      
      <!-- Message -->
      <p class="confirm-message">{{ message }}</p>
      
      <!-- Boutons d'action -->
      <div class="confirm-actions">
        <button 
          @click="handleCancel" 
          class="btn btn-secondary confirm-btn cancel-btn"
          :disabled="loading"
        >
          <i class="ri-close-line me-1"></i>
          {{ cancelText }}
        </button>
        
        <button 
          @click="handleConfirm" 
          class="btn confirm-btn confirm-btn-primary"
          :class="confirmBtnClass"
          :disabled="loading"
        >
          <span v-if="loading" class="spinner-border spinner-border-sm me-1"></span>
          <i v-else :class="confirmIconClass"></i>
          {{ loading ? loadingText : confirmText }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

// Props
const props = defineProps({
  isVisible: {
    type: Boolean,
    default: false
  },
  type: {
    type: String,
    default: 'info', // info, warning, danger, success
    validator: (value) => ['info', 'warning', 'danger', 'success'].includes(value)
  },
  title: {
    type: String,
    default: 'Confirmation'
  },
  message: {
    type: String,
    required: true
  },
  confirmText: {
    type: String,
    default: 'Confirmer'
  },
  cancelText: {
    type: String,
    default: 'Annuler'
  },
  loadingText: {
    type: String,
    default: 'Traitement...'
  },
  loading: {
    type: Boolean,
    default: false
  },
  showCancel: {
    type: Boolean,
    default: true
  }
})

// Emits
const emit = defineEmits(['confirm', 'cancel', 'close'])

// Computed properties pour le style
const iconClass = computed(() => {
  const iconMap = {
    info: 'ri-information-line',
    warning: 'ri-alert-line',
    danger: 'ri-error-warning-line',
    success: 'ri-check-line'
  }
  return iconMap[props.type] || iconMap.info
})

const confirmIconClass = computed(() => {
  const iconMap = {
    info: 'ri-check-line',
    warning: 'ri-check-line',
    danger: 'ri-check-line',
    success: 'ri-check-line'
  }
  return iconMap[props.type] || iconMap.info
})

const confirmBtnClass = computed(() => {
  const classMap = {
    info: 'btn-info',
    warning: 'btn-warning',
    danger: 'btn-danger',
    success: 'btn-success'
  }
  return classMap[props.type] || classMap.info
})

// Handlers
const handleConfirm = () => {
  emit('confirm')
}

const handleCancel = () => {
  emit('cancel')
  emit('close')
}

const handleOverlayClick = () => {
  if (!props.loading) {
    emit('close')
  }
}
</script>

<style scoped>
.confirm-dialog-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  animation: fadeIn 0.2s ease-out;
}

.confirm-dialog {
  background: white;
  border-radius: 12px;
  padding: 2rem;
  max-width: 450px;
  width: 90%;
  text-align: center;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideIn 0.3s ease-out;
}

.confirm-icon {
  margin-bottom: 1.5rem;
}

.confirm-icon i {
  font-size: 3rem;
  padding: 1rem;
  border-radius: 50%;
}

/* Styles selon le type */
.confirm-dialog.info .confirm-icon i {
  color: #0c5460;
  background-color: rgba(23, 162, 184, 0.18);
}

.confirm-dialog.warning .confirm-icon i {
  color: #856404;
  background-color: rgba(255, 193, 7, 0.18);
}

.confirm-dialog.danger .confirm-icon i {
  color: #721c24;
  background-color: rgba(220, 53, 69, 0.18);
}

.confirm-dialog.success .confirm-icon i {
  color: #155724;
  background-color: rgba(40, 167, 69, 0.18);
}

.confirm-title {
  margin-bottom: 1rem;
  color: #2c3e50;
  font-weight: 600;
  font-size: 1.25rem;
}

.confirm-message {
  margin-bottom: 2rem;
  color: #6c757d;
  line-height: 1.6;
  font-size: 1rem;
}

.confirm-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
  flex-wrap: wrap;
}

.confirm-btn {
  min-width: 120px;
  padding: 0.75rem 1.5rem;
  border-radius: 8px;
  font-weight: 500;
  transition: all 0.2s ease;
  border: none;
}

.confirm-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.confirm-btn:active {
  transform: translateY(0);
}

.cancel-btn {
  background-color: #6c757d;
  color: white;
}

.cancel-btn:hover {
  background-color: #5a6268;
}

.confirm-btn-primary {
  color: white;
}

/* Responsive */
@media (max-width: 576px) {
  .confirm-dialog {
    margin: 1rem;
    padding: 1.5rem;
  }
  
  .confirm-actions {
    flex-direction: column;
  }
  
  .confirm-btn {
    width: 100%;
  }
}

/* Animations */
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Focus styles pour l'accessibilité */
.confirm-btn:focus {
  outline: 2px solid #007bff;
  outline-offset: 2px;
}
</style>
