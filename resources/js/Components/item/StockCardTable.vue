<script setup>
import dayjs from "dayjs";
import localizedFormat from "dayjs/plugin/localizedFormat";

const props = defineProps({
    item: Object,
});

console.log(props.item);

const formatDate = (date) => {
    dayjs.extend(localizedFormat);
    return dayjs(date).format("LLL");
};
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
                    <th scope="col" class="px-6 py-3 text-left">Date</th>
                    <th scope="col" class="px-6 py-3 text-left">Stock</th>
                    <th scope="col" class="px-6 py-3 text-left">Note</th>
                    <th scope="col" class="px-6 py-3 text-left">Description</th>
                </tr>
            </thead>
            <tbody
                v-if="props.item.stock_card.length > 0"
                class="divide-y divide-gray-200 bg-white text-left"
            >
                <tr
                    v-for="(stockCardItem, i) in props.item.stock_card"
                    :key="i"
                    class="even:bg-gray-50 hover:bg-gray-50"
                >
                    <th
                        scope="row"
                        class="px-6 py-4 font-medium text-gray-900 dark:text-white"
                    >
                        {{ ++i }}
                    </th>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ formatDate(new Date(stockCardItem.created_at)) }}
                    </td>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ stockCardItem.qty }}
                    </td>
                    <td class="px-6 py-4 text-left text-nowrap">
                        <span
                            :class="{
                                'bg-green-200 text-green-700':
                                    stockCardItem.note === 'in',
                                'bg-red-200 text-red-700':
                                    stockCardItem.note === 'out',
                            }"
                            class="rounded px-2 py-1"
                            >{{ stockCardItem.note }}</span
                        >
                    </td>
                    <td class="px-6 py-4 text-left text-nowrap">
                        {{ stockCardItem.description }}
                    </td>
                </tr>
            </tbody>
            <tbody v-else class="divide-y divide-gray-200 bg-white text-left">
                <tr class="hover:bg-gray-50">
                    <td colspan="5" class="px-6 py-4 text-center text-nowrap">
                        No data found!
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
