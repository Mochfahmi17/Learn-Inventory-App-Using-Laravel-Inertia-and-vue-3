<script setup>
import { Head } from "@inertiajs/vue3";
import AddItemForm from "../../Components/item/AddItemForm.vue";
</script>

<template>
    <Head title="Add Item" />
    <section class="pt-24 pb-8">
        <div class="container mx-auto px-[3%] md:px-[5%]">
            <h1 class="mb-6 text-2xl font-semibold">Add Item</h1>

            <div
                class="border border-gray-200 bg-white p-6 shadow-sm sm:rounded-lg"
            >
                <!-- Add Form -->
                <AddItemForm />
            </div>
        </div>
    </section>
</template>
