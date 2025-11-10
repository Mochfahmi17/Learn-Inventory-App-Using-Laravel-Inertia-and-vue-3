<script setup>
import { Head } from "@inertiajs/vue3";
import FormLogin from "../../Components/auth/FormLogin.vue";
import AuthLayout from "../../Layouts/AuthLayout.vue";

defineOptions({ layout: AuthLayout });
</script>

<template>
    <Head title="Login" />
    <section>
        <div
            class="container mx-auto flex min-h-screen items-center justify-center px-[3%] py-4"
        >
            <!-- Header -->
            <div
                class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-sm"
            >
                <div
                    class="mb-8 flex flex-col items-center justify-center gap-2"
                >
                    <img src="/public/images/Box.png" alt="Box" />
                    <h2 class="text-center text-2xl font-bold">Login</h2>
                    <p class="text-center text-sm text-gray-600">
                        Welcome back! Ready to track, count, and organize? Sign
                        in now to continue managing your company's valuable
                        inventory.
                    </p>
                </div>

                <!-- Form Login -->
                <FormLogin />
            </div>
        </div>
    </section>
</template>
