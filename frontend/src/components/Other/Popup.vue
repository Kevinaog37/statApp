<script setup>
onMounted(() => {
    modalInstance = new Modal(popupModal.value);
});

// Para exponer funciones al padre
defineExpose({ show, hide });

import { ref, computed, onMounted} from "vue";
import { Modal } from "bootstrap";

const props = {
  title: { type: String, default: "Aviso" },
  message: { type: String, default: "Mensaje genérico." },
  color: { type: String, default: "primary" }, // success, danger, warning...
  okText: { type: String, default: "Aceptar" },
  cancelText: { type: String, default: "" }
};

const emit = defineEmits(["ok", "cancel"]);;

const popupModal = ref(null);
let modalInstance = null;

const colorClass = computed(() => `border-${props.color}`);

function show() {
  modalInstance.show();
}
function hide() {
  modalInstance.hide();
}
function ok() {
  emit("ok");
  hide();
}
function cancel() {
  emit("cancel");
  hide();
}


</script>

<template>
    <div class="modal fade" tabindex="-1" ref="popupModal">
        <div class="modal-dialog">
            <div class="modal-content" :class="colorClass">
                <div class="modal-header">
                    <h5 class="modal-title">{{ title }}</h5>
                    <button type="button" class="btn-close" @click="hide"></button>
                </div>
                <div class="modal-body">
                    <p>{{ message }}</p>
                </div>
                <div class="modal-footer">
                    <button v-if="cancelText" type="button" class="btn btn-secondary" @click="cancel">
                        {{ cancelText }}
                    </button>
                    <button v-if="okText" type="button" class="btn btn-primary" @click="ok">
                        {{ okText }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
