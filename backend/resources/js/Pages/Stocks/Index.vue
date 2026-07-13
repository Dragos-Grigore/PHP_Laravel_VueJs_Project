<script setup>
import { Head, Link } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { ref } from "vue";
import axios from "axios";

const query = ref("");
const results = ref([]);

async function searchStocks() {
    if (query.value.length < 2) {
        results.value = [];
        return;
    }

    try {
        const response = await axios.get("/stocks/search", {
            params: {
                q: query.value,
            },
        });

        results.value = response.data.result;
    } catch (error) {
        console.error(error);
    }
}
</script>

<template>
    <Head title="Stocks" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-6">Stocks</h1>

        <input
            v-model="query"
            @input="searchStocks"
            type="text"
            placeholder="Search stock..."
            class="w-full border rounded-lg p-3 mb-6"
        />

        <a
            v-for="stock in results"
            :key="stock.symbol"
            :href="`/stocks/${stock.symbol}`"
            class="block bg-white rounded-lg shadow p-4 mb-4 hover:bg-slate-50 transition"
        >
            <h2 class="text-lg font-bold">
                {{ stock.symbol }}
            </h2>

            <p class="text-gray-600">
                {{ stock.description }}
            </p>
        </a>
    </AppLayout>
</template>
