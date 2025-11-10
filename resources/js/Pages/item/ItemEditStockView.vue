<script setup>
import { Head } from "@inertiajs/vue3";
import EditStockForm from "../../Components/item/EditStockForm.vue";

const props = defineProps({
    item: Object,
});
</script>

<template>
    <Head title="Edit Stock" />
    <section class="pt-24 pb-8">
        <div class="container mx-auto px-[3%] md:px-[5%]">
            <h1 class="relative mb-6 text-2xl font-semibold">
                Edit Stock Change Item : {{ props.item.name }}
                <span class="absolute top-0 ml-1 text-base text-gray-600"
                    >({{ props.item.stock
                    }}{{
                        props.item.unit ? ` ${props.item.unit}` : null
                    }})</span
                >
            </h1>

            <div
                class="border border-gray-200 bg-white p-6 shadow-sm sm:rounded-lg"
            >
                <EditStockForm :item="props.item" />
            </div>
        </div>
    </section>
</template>
