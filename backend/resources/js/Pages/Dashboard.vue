<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import PortfolioPieChart from "@/Components/PortfolioPieChart.vue";

const props = defineProps({
    portfolioValue: Number,
    totalProfit: Number,
    holdings: Number,
    watchlistCount: Number,
    recentPositions: Array,
    news: Array,
    currencies: Object,
    portfolio: Object,
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-8">Dashboard</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Portfolio Value</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{
                        Number(portfolioValue).toLocaleString("en-US", {
                            style: "currency",
                            currency: "USD",
                        })
                    }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Profit</p>

                <h2
                    class="text-3xl font-bold mt-2"
                    :class="
                        totalProfit >= 0 ? 'text-green-600' : 'text-red-600'
                    "
                >
                    {{ totalProfit >= 0 ? "+" : "" }}
                    {{
                        Number(totalProfit).toLocaleString("en-US", {
                            style: "currency",
                            currency: "USD",
                        })
                    }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Holdings</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ holdings }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Watchlist</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ watchlistCount }}
                </h2>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h2 class="text-2xl font-bold mb-6">Recent Positions</h2>

            <div
                v-if="!recentPositions || recentPositions.length === 0"
                class="text-gray-500"
            >
                No positions yet.
            </div>

            <div
                v-else
                v-for="item in recentPositions"
                :key="item.id"
                class="border-b py-4 last:border-0"
            >
                <div class="flex justify-between">
                    <div>
                        <h3 class="font-bold">
                            {{ item.symbol }}
                        </h3>

                        <p class="text-gray-500">
                            {{ item.company_name }}
                        </p>
                    </div>

                    <div class="text-right">
                        <p>
                            Qty:
                            {{ item.quantity }}
                        </p>

                        <p
                            :class="
                                item.profit >= 0
                                    ? 'text-green-600'
                                    : 'text-red-600'
                            "
                        >
                            {{ item.profit >= 0 ? "+" : "" }}
                            {{
                                Number(item.profit).toLocaleString("en-US", {
                                    style: "currency",
                                    currency: "USD",
                                })
                            }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h2 class="text-2xl font-bold mb-6">Portfolio Allocation</h2>

            <PortfolioPieChart
                v-if="portfolio?.items?.length"
                :portfolio="portfolio"
            />

            <p v-else class="text-gray-500">Add positions to see the chart.</p>
        </div>
        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h2 class="text-2xl font-bold mb-6">Financial News</h2>

            <div
                v-for="article in news"
                :key="article.id"
                class="border-b py-4 last:border-0"
            >
                <a
                    :href="article.url"
                    target="_blank"
                    class="font-semibold text-blue-600 hover:underline"
                >
                    {{ article.headline }}
                </a>

                <p class="text-gray-500 mt-2">
                    {{ article.source }}
                </p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow mt-8 p-6">
            <h2 class="text-2xl font-bold mb-6">Exchange Rates</h2>

            <div class="space-y-3">
                <p>
                    USD → RON

                    <strong>
                        {{ Number(currencies.rates.RON).toFixed(2) }}
                    </strong>
                </p>

                <p>
                    USD → EUR

                    <strong>
                        {{ Number(currencies.rates.EUR).toFixed(2) }}
                    </strong>
                </p>
            </div>
        </div>
    </AppLayout>
</template>
