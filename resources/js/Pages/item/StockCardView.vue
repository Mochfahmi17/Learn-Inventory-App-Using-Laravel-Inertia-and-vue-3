<script setup>
import { Head } from "@inertiajs/vue3";
import StockCardTable from "../../Components/item/StockCardTable.vue";

const props = defineProps({
    item: Object,
});
</script>

<template>
    <Head title="Stock Card" />
    <section class="pt-24 pb-8">
        <div class="container mx-auto px-[3%] md:px-[5%]">
            <h1 class="relative mb-6 text-2xl font-semibold">
                Stock Card Item: {{ props.item.name }}
                <span class="absolute top-0 ml-1 text-base text-gray-600"
                    >({{ props.item.stock
                    }}{{
                        props.item.unit ? ` ${props.item.unit}` : null
                    }})</span
                >
            </h1>

            <!-- Item Table -->
            <StockCardTable :item="props.item" />
        </div>
    </section>
</template>
