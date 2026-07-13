<script setup>
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    quote: Object,
    profile: Object,
    isInWatchlist: Boolean,
    watchlistItemId: Number,
});

function addToWatchlist() {
    router.post("/watchlist", {
        symbol: props.profile.ticker,
        company_name: props.profile.name,
    });
}

function removeFromWatchlist() {
    router.delete(`/watchlist/${props.watchlistItemId}`);
}
</script>

<template>
    <Head :title="profile.name || 'Stock'" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-6">
            {{ profile.name }}
        </h1>

        <div class="grid grid-cols-2 gap-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-2xl font-bold">
                    {{ profile.name }}
                </h2>

                <p class="text-gray-500 mt-2">
                    {{ profile.ticker }}
                </p>

                <p class="mt-6 text-4xl font-bold">${{ quote.c }}</p>

                <p
                    class="mt-2"
                    :class="quote.d >= 0 ? 'text-green-600' : 'text-red-600'"
                >
                    {{ quote.d }}
                    ({{ quote.dp }}%)
                </p>

                <button
                    v-if="!isInWatchlist"
                    @click="addToWatchlist"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
                >
                    ⭐ Add to Watchlist
                </button>

                <button
                    v-else
                    @click="removeFromWatchlist"
                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg"
                >
                    🗑 Remove from Watchlist
                </button>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p>
                    <strong>Exchange:</strong>
                    {{ profile.exchange }}
                </p>

                <p class="mt-3">
                    <strong>Country:</strong>
                    {{ profile.country }}
                </p>

                <p class="mt-3">
                    <strong>IPO:</strong>
                    {{ profile.ipo }}
                </p>

                <a
                    :href="profile.weburl"
                    target="_blank"
                    class="text-blue-600 mt-4 inline-block"
                >
                    Company Website
                </a>
            </div>
        </div>
    </AppLayout>
</template>
