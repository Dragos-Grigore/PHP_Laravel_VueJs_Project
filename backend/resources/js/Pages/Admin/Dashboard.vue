<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

defineProps({
    users: Number,
    admins: Number,
    clients: Number,
    portfolios: Number,
    watchlists: Number,
    todayUsers: Number,
});
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppLayout>
        <h1 class="text-4xl font-bold mb-8">👑 Admin Dashboard</h1>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Users</p>
                <h2 class="text-4xl font-bold mt-3">
                    {{ users }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Admins</p>
                <h2 class="text-4xl font-bold mt-3 text-red-600">
                    {{ admins }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Clients</p>
                <h2 class="text-4xl font-bold mt-3 text-blue-600">
                    {{ clients }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Portfolios</p>
                <h2 class="text-4xl font-bold mt-3">
                    {{ portfolios }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Watchlists</p>
                <h2 class="text-4xl font-bold mt-3">
                    {{ watchlists }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500">Today's Registrations</p>
                <h2 class="text-4xl font-bold mt-3 text-green-600">
                    {{ todayUsers }}
                </h2>
            </div>
        </div>
    </AppLayout>
</template>
