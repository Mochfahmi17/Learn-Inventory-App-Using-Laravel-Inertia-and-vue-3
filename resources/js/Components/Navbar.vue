<script setup>
import { Link, usePage } from "@inertiajs/vue3";
import { onBeforeUnmount, onMounted, ref } from "vue";
import LogoutButton from "./auth/LogoutButton.vue";
import { ChevronDown, ChevronUp, UserRound } from "lucide-vue-next";

const page = usePage();
const showDropdown = ref(false);
const open = ref(false);

function isActive(href) {
    const urlActive = page.url.startsWith(href);
    return urlActive;
}

function handleClickOutside(event) {
    const dropdown = document.querySelector("#dropdown-wrapper");
    if (dropdown && !dropdown.contains(event.target)) {
        showDropdown.value = false;
    }
}

onMounted(() => {
    document.addEventListener("click", handleClickOutside);
});

onBeforeUnmount(() => {
    document.removeEventListener("click", handleClickOutside);
});
</script>

<template>
    <div class="fixed inset-x-0 top-0 w-full bg-white py-4 shadow-sm">
        <div class="container mx-auto px-[3%]">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-6">
                    <h2 class="text-2xl font-bold">Welcome back!</h2>
                    <nav class="hidden items-center gap-4 md:flex">
                        <Link
                            :href="route('dashboard.index')"
                            :class="
                                isActive('/dashboard')
                                    ? 'font-semibold text-blue-600'
                                    : 'text-gray-600 hover:text-blue-600'
                            "
                            >Dashboard</Link
                        >
                        <Link
                            :href="route('items.index')"
                            :class="
                                isActive('/items')
                                    ? 'font-semibold text-blue-600'
                                    : 'text-gray-600 hover:text-blue-600'
                            "
                            >Items</Link
                        >
                    </nav>
                </div>
                <div class="flex items-center gap-3">
                    <div
                        id="dropdown-wrapper"
                        class="relative flex items-center"
                    >
                        <span class="mr-1 hidden text-sm md:inline">{{
                            page.props.auth.user.name
                        }}</span>
                        <div
                            @click="showDropdown = !showDropdown"
                            class="flex cursor-pointer items-center gap-1"
                        >
                            <div
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-50 shadow-sm md:h-10 md:w-10"
                            >
                                <UserRound :size="24" />
                            </div>
                            <ChevronDown v-if="!showDropdown" :size="16" />
                            <ChevronUp v-else :size="16" />
                        </div>

                        <!-- Dropdown -->
                        <div
                            v-if="showDropdown"
                            class="absolute top-full right-0 mt-1 w-32 rounded-sm bg-white text-gray-600 shadow-sm"
                        >
                            <Link
                                href="/profile"
                                class="block px-2 py-1.5 hover:bg-slate-50"
                                >Profile</Link
                            >
                            <LogoutButton />
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="open = !open"
                        class="md:hidden"
                    >
                        <i v-if="!open" class="fa-solid fa-bars"></i>
                        <i v-else class="fa-solid fa-xmark text-red-500"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile -->
            <nav v-if="open" class="mt-6 flex flex-col gap-2">
                <Link
                    :href="route('dashboard.index')"
                    @click="open = false"
                    :class="
                        isActive('/dashboard')
                            ? 'font-semibold text-blue-600'
                            : 'text-gray-600 hover:text-blue-600'
                    "
                    >Dashboard</Link
                >
                <Link
                    :href="route('items.index')"
                    @click="open = false"
                    :class="
                        isActive('/items')
                            ? 'font-semibold text-blue-600'
                            : 'text-gray-600 hover:text-blue-600'
                    "
                    >Items</Link
                >
            </nav>
        </div>
    </div>
</template>
