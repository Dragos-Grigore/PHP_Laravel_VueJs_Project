<script setup>
import Sidebar from "@/Components/Sidebar.vue";
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();
</script>

<template>
    <div class="flex min-h-screen bg-slate-100">
        <Sidebar />

        <main class="flex-1">
            <header
                class="bg-white shadow px-8 py-4 flex justify-between items-center"
            >
                <h1 class="text-2xl font-bold text-slate-800">
                    Stock Dashboard
                </h1>

                <div class="flex items-center gap-4">
                    <span class="font-medium text-slate-700">
                        {{ page.props.auth.user.name }}
                    </span>

                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
                    >
                        Logout
                    </Link>
                </div>
            </header>

            <section class="p-8">
                <slot />
            </section>
        </main>
    </div>
</template>
