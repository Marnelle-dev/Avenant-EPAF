<template>
  <div>
    <div ref="myModal" class="modal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header p-3 bg-success">
            <h5 class="modal-title">Enquête de Satisfaction des Usagers et partenaires</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p style="font-size:18px; ">Chers partenaires et usagers, nous vous invitons à participer à notre enquête de satisfaction. Pour accéder au questionnaire, veuillez cliquer sur le lien dessous</p>
          </div>
          <div class="modal-footer">
            <a href="https://forms.gle/tbwMJY6kU1mP6LUB6" target="_blank" class="btn btn-danger w-100">Cliquez ici pour commencer</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import Modal from 'bootstrap/js/dist/modal';

const myModal = ref(null);

onMounted(() => {
  const modalInstance = new Modal(myModal.value);
  modalInstance.show();
});
</script>