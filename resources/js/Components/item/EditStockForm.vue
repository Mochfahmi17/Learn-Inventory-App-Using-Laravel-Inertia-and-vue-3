<script setup>
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { toast } from "vue-sonner";

const page = usePage();
const props = defineProps({ item: Object });

const form = useForm({
    qty: 0,
    note: "",
    description: "",
});

console.log(form);

const submit = (id) => {
    form.patch(route("items.updateStock", id), {
        onSuccess: () => {
            if (page.props.flash.success) {
                toast.success(page.props.flash.success);
            }

            form.reset();
        },
        onError: (errors) => {
            console.log(errors);
        },
        onFinish: () => {
            if (page.props.flash.error) {
                toast.error(page.props.flash.error);
            }
        },
    });
};
</script>

<template>
    <form @submit.prevent="submit(props.item.id)" class="space-y-6">
        <div class="space-y-6">
            <div class="grid gap-2">
                <label
                    for="qty"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Quantity:</label
                >
                <input
                    type="text"
                    id="qty"
                    inputmode="numeric"
                    v-model="form.qty"
                    @input="form.qty = form.qty.replace(/[^0-9.]/g, '')"
                    placeholder="Quantity"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                />
                <div v-if="form.errors.qty" class="text-sm text-red-500">
                    {{ form.errors.qty }}
                </div>
            </div>
            <div class="grid gap-2">
                <label
                    for="note"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Note:</label
                >
                <select
                    id="note"
                    v-model="form.note"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                >
                    <option value="" selected disabled>-- Select --</option>
                    <option value="in">In</option>
                    <option value="out">Out</option>
                </select>
                <div v-if="form.errors.note" class="text-sm text-red-500">
                    {{ form.errors.note }}
                </div>
            </div>
            <div class="grid gap-2">
                <label
                    for="description"
                    class="w-fit text-sm leading-none font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70"
                    >Description:</label
                >
                <textarea
                    id="description"
                    rows="5"
                    v-model="form.description"
                    placeholder="Description"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                ></textarea>
                <div
                    v-if="form.errors.description"
                    class="text-sm text-red-500"
                >
                    {{ form.errors.description }}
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
                {{ form.processing ? "Updating..." : "Update Stock" }}
            </button>
        </div>
    </form>
</template>
