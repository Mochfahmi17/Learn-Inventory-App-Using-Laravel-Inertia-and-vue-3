<script setup>
import { Link } from "@inertiajs/vue3";
import { Package, SquarePen, Warehouse } from "lucide-vue-next";

const props = defineProps({ items: Array });
</script>

<template>
    <div class="overflow-x-auto shadow-sm sm:rounded-lg">
        <table
            class="w-full border border-gray-200 text-sm text-gray-500 rtl:text-right dark:text-gray-400"
        >
            <thead
                class="bg-gray-50 text-xs text-gray-700 uppercase dark:bg-gray-700 dark:text-gray-400"
            >
                <tr>
                    <th scope="col" class="px-6 py-3 text-left">#</th>
                    <th scope="col" class="px-6 py-3 text-left">Name</th>
                    <th scope="col" class="px-6 py-3 text-left">Stock</th>
                    <th scope="col" class="px-6 py-3 text-left">Unit</th>
                    <th scope="col" class="px-6 py-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody
                v-if="props.items.length > 0"
                class="divide-y divide-gray-200 bg-white text-left"
            >
                <tr
                    v-for="(item, i) in props.items"
                    :key="item.id"
                    class="even:bg-gray-50 hover:bg-gray-50"
                >
                    <th
                        scope="row"
                        class="px-6 py-4 font-medium text-gray-900 dark:text-white"
                    >
                        {{ i + 1 }}
                    </th>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ item.name }}
                    </td>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ item.stock }}
                    </td>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ item.unit ?? "-" }}
                    </td>
                    <td
                        class="flex items-center gap-1 px-6 py-4 text-left text-nowrap"
                    >
                        <Link
                            :href="route('items.edit', item.id)"
                            class="transition-color flex h-8 w-8 items-center justify-center rounded-sm bg-blue-400 text-white duration-300 hover:bg-blue-500"
                            title="Edit"
                            ><SquarePen :size="16" class="inline"
                        /></Link>
                        |
                        <Link
                            :href="route('items.editStock', item.id)"
                            class="transition-color flex h-8 w-8 items-center justify-center rounded-sm bg-yellow-400 text-white duration-300 hover:bg-yellow-500"
                            title="Edit Stock"
                            ><Package :size="16" class="inline"
                        /></Link>
                        |
                        <Link
                            :href="route('items.viewStockCard', item.id)"
                            class="transition-color flex h-8 w-8 items-center justify-center rounded-sm bg-green-400 text-white duration-300 hover:bg-green-500"
                            title="Stock Card"
                            ><Warehouse :size="16" class="inline"
                        /></Link>
                    </td>
                </tr>
            </tbody>
            <tbody v-else class="divide-y divide-gray-200 bg-white text-left">
                <tr class="hover:bg-gray-50">
                    <td colspan="4" class="px-6 py-4 text-center text-nowrap">
                        No data found!
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
