<script setup>
import { Toaster } from "vue-sonner";
import "vue-sonner/style.css";
</script>

<template>
    <Toaster />
    <main class="bg-slate-50">
        <slot />
    </main>
</template>
