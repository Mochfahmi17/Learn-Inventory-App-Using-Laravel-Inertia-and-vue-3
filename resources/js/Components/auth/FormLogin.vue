<script setup>
import { useForm } from "@inertiajs/vue3";

const form = useForm({
    email: "",
    password: "",
});
</script>

<template>
    <div>
        <form
            @submit.prevent="form.post(route('login.post'))"
            class="space-y-6"
        >
            <div class="space-y-6">
                <div class="grid gap-1">
                    <label for="email" class="w-fit text-sm font-semibold"
                        >Email</label
                    >
                    <input
                        type="email"
                        id="email"
                        placeholder="johndoe@example.com"
                        v-model="form.email"
                        :disabled="form.processing"
                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    />
                    <div v-if="form.errors.email" class="text-sm text-red-500">
                        {{ form.errors.email }}
                    </div>
                </div>
                <div class="grid gap-1">
                    <label for="password" class="w-fit text-sm font-semibold"
                        >Password</label
                    >
                    <input
                        type="password"
                        id="password"
                        placeholder="Password"
                        v-model="form.password"
                        :disabled="form.processing"
                        class="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus-visible:ring-2 focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                    />
                    <div
                        v-if="form.errors.password"
                        class="text-sm text-red-500"
                    >
                        {{ form.errors.password }}
                    </div>
                </div>
            </div>
            <button
                type="submit"
                :disabled="form.processing"
                class="inline-flex h-11 w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-slate-800 focus-visible:ring-2 focus-visible:ring-slate-400 focus-visible:ring-offset-2 focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50"
            >
                {{ form.processing ? "Logging..." : "Login" }}
            </button>
        </form>
    </div>
</template>
