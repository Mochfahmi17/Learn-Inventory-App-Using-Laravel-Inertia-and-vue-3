<script setup>
import { useForm } from "@inertiajs/vue3";
import { ref } from "vue";
import ModalConfirmation from "../ModalConfirmation.vue";

const showModal = ref(false);

const form = useForm();

function handleLogout() {
    form.post(route("logout"), {
        onSuccess: () => {
            showModal.value = false;
        },
    });
}

function handleCancel() {
    showModal.value = false;
}
</script>

<template>
    <div>
        <button
            type="button"
            @click="showModal = true"
            class="block w-full cursor-pointer px-2 py-1.5 text-left hover:bg-slate-50"
        >
            Logout
        </button>

        <!-- Modal -->
        <ModalConfirmation
            :show="showModal"
            title="Logout"
            message="Are you sure want to logout?"
            @confirm="handleLogout"
            @cancel="handleCancel"
        />
    </div>
</template>
