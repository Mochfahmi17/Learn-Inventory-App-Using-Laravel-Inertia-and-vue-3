<script setup>
import { Head } from "@inertiajs/vue3";
import EditItemForm from "../../Components/item/EditItemForm.vue";

const props = defineProps({ item: Object });
</script>

<template>
    <Head title="Edit Item" />
    <section class="pt-24 pb-8">
        <div class="container mx-auto px-[3%] md:px-[5%]">
            <h1 class="mb-6 text-2xl font-semibold">Edit Item</h1>

            <div
                class="border border-gray-200 bg-white p-6 shadow-sm sm:rounded-lg"
            >
                <EditItemForm :item="props.item" />
            </div>
        </div>
    </section>
</template>
