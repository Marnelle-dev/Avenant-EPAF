<template>
 <div class="modal" v-if="visible">
    <div class="modal-content border-0">
        <div class="modal-header bg-success">
            <h5 class="modal-title" id="login_label"> COMMUNIQUE</h5>
            <!-- <button type="button" class="btn-close" aria-label="Close" @click="closeModal"></button> -->
        </div>
        <div class="modal-body">  
            <div>
            Nous avons le plaisir de vous informer que, à compter du 1er novembre 2023, les sociétés d'assurances opérant en République du Congo calculeront la valeur des polices d'assurance facultatés à l'importation en se basant sur les taux uniques suivants :
            	Taux FAP Sauf & AC = 0,20%
            	Taux Tous Risques = 0,35%
            Cette modification est conforme aux taux établis par l'APSACO dans la décision n°014/2023/APSACO/PBE/SGP du 19 juillet 2023, qui se réfère à la publication de l'arrêté 9690/MEF/MTACMM fixant les modalités de souscription et d'obtention électronique de l'assurance facultative à l'importation.
            Pour plus d’information veuillez-vous rapprocher de votre assureur.
            Merci !
            </div>            
        </div>
    </div>

</div>
</template>
<script setup>
import { defineProps, defineEmits } from 'vue';
const props = defineProps({
  visible: Boolean
});

const closeModal = (emit) => {
  emit("close");
};
</script>
