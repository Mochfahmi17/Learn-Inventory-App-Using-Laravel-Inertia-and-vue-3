<script setup>
const props = defineProps({
    show: Boolean,
    title: { type: String, default: "Confirmation" },
    message: { type: String, default: "Are you sure to continue this action?" },
});

const emit = defineEmits(["confirm", "cancel"]);
</script>

<template>
    <div
        v-if="show"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-[3%]"
    >
        <div class="w-full max-w-sm rounded-lg bg-white p-6 shadow-sm">
            <div class="mb-8">
                <h2
                    class="mb-1 text-center text-lg font-semibold text-gray-800"
                >
                    {{ props.title }}
                </h2>
                <p class="text-center text-gray-600">
                    {{ props.message }}
                </p>
            </div>

            <div class="flex items-center justify-between gap-2">
                <button
                    type="button"
                    @click="emit('cancel')"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-md border border-gray-200 bg-slate-50 px-4 py-2 text-sm font-medium text-black shadow-sm transition-colors hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    @click="emit('confirm')"
                    class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-md bg-red-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-red-600 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                >
                    Yes, Continue
                </button>
            </div>
        </div>
    </div>
</template>
