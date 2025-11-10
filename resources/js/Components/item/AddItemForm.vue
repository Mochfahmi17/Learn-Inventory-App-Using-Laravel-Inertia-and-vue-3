<script setup>
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

const page = usePage();

const form = useForm({
    name: "",
    stock: 0,
    unit: "",
});

const submit = () => {
    form.post(route("items.store"), {
        onSuccess: () => {
            if (page.props.flash.success) {
                toast.success(page.props.flash.success);
            }

            form.reset();
        },
        onError: (errors) => {
            console.error(errors);
        },
    });
};
</script>

<template>
    <form @submit.prevent="submit" class="space-y-6">
        <div class="space-y-6">
            <div class="grid gap-2">
                <label
                    for="name"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Item Name:</label
                >
                <input
                    type="text"
                    id="name"
                    v-model="form.name"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                />
                <div v-if="form.errors.name" class="text-sm text-red-500">
                    {{ form.errors.name }}
                </div>
            </div>
            <div class="grid gap-2">
                <label
                    for="stock"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Stock:</label
                >
                <input
                    type="text"
                    id="stock"
                    inputmode="numeric"
                    v-model="form.stock"
                    @input="form.stock = form.stock.replace(/[^0-9.]/g, '')"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                />
                <div v-if="form.errors.stock" class="text-sm text-red-500">
                    {{ form.errors.stock }}
                </div>
            </div>
            <div class="grid gap-2">
                <label
                    for="unit"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Unit:</label
                >
                <input
                    type="text"
                    id="unit"
                    v-model="form.unit"
                    placeholder="Example: kg, gram, box, etc."
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                />
                <div v-if="form.errors.unit" class="text-sm text-red-500">
                    {{ form.errors.unit }}
                </div>
            </div>
        </div>
        <div class="flex items-center justify-end gap-4">
            <Link
                :href="route('items.index')"
                as="button"
                class="inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md border border-gray-200 bg-slate-50 px-4 py-2 text-sm font-medium text-black shadow-sm transition-colors hover:bg-slate-100 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
                >Cancel</Link
            >
            <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-slate-800 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
            >
                {{ form.processing ? "Adding..." : "Add Item" }}
            </button>
        </div>
    </form>
</template>
