<script setup>
import { defineProps } from 'vue';

const props = defineProps({
    text: 'String'
})  

</script>
<template>
    <div class="alert-card">
        <h4>{{ text }} </h4>
    </div>
</template>

<style scoped>
.alert-card {
    width: 25%;
    height: fit-content;
    background-color: white;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border-radius: 1.25rem;
    box-shadow: 0px 0px 25px 6px #00000026;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 1.25rem;
}
</style>