<script setup>
// import { reactive } from "vue";
// import Inertia from "@inertiajs/inertia";
import { useForm } from "@inertiajs/vue3";

defineProps({
    errors: Object,
});
// const form = reactive({
//     title: null,
//     content: null,
// });
// const submitFunction = () => {
//     Inertia.post("/inertia", form);
// };
const form = useForm({
    title: null,
    content: null,
});
</script>
<template>
    <!-- <form @submit.prevent="submitFunction"> -->
    <form @submit.prevent="form.post('/inertia')">
        <input type="text" name="title" v-model="form.title" /><br />
        <div v-if="errors.title">{{ errors.title }}</div>
        <input type="text" name="content" v-model="form.content" /><br />
        <div v-if="errors.content">{{ errors.content }}</div>
        <button>送信</button>
    </form>
</template>
