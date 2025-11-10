<script setup>
import { Toaster } from "vue-sonner";
import Navbar from "../Components/Navbar.vue";
import "vue-sonner/style.css";
</script>

<template>
    <Toaster />
    <Navbar />
    <main class="min-h-screen bg-slate-50"><slot /></main>
</template>
