<script setup>
import { Head, Link } from "@inertiajs/vue3";
import ItemTable from "../../Components/item/ItemTable.vue";

const props = defineProps({ items: Array });
</script>

<template>
    <Head title="Items" />
    <section class="pt-24 pb-8">
        <div class="container mx-auto px-[3%] md:px-[5%]">
            <div class="mb-6 flex items-center justify-between">
                <h1 class="text-2xl font-semibold">Items List</h1>
                <Link
                    :href="route('items.add')"
                    as="button"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-slate-800 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                >
                    Add Item
                </Link>
            </div>

            <!-- Item Table -->
            <ItemTable :items="props.items" />
        </div>
    </section>
</template>
