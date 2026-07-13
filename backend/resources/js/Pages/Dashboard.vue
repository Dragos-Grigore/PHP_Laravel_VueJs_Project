<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <div class="grid grid-cols-3 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-gray-500 text-sm">Portfolio Value</h2>

                <p class="text-3xl font-bold mt-2">$0.00</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-gray-500 text-sm">Watchlist</h2>

                <p class="text-3xl font-bold mt-2">0 Stocks</p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-gray-500 text-sm">Daily Profit</h2>

                <p class="text-3xl font-bold mt-2 text-green-600">+0.00%</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h2 class="text-xl font-semibold mb-4">Market Overview</h2>

            <p class="text-gray-500">
                Charts and market data will appear here.
            </p>
        </div>
    </AppLayout>
</template>
