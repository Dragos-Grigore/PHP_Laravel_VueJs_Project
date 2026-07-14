<script setup>
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { ref } from "vue";
import { useToast } from "vue-toastification";

const props = defineProps({
    quote: Object,
    profile: Object,
    isInWatchlist: Boolean,
    watchlistItemId: Number,
});

const quantity = ref(1);

const buyPrice = ref(props.quote.c);
const toast = useToast();

function addToWatchlist() {
    router.post(
        "/watchlist",
        {
            symbol: props.profile.ticker,
            company_name: props.profile.name,
        },
        {
            onSuccess: () => {
                toast.success("⭐ Stock added to your watchlist");
            },

            onError: (errors) => {
                Object.values(errors).forEach((error) => {
                    toast.error(error);
                });
            },
        },
    );
}

function removeFromWatchlist() {
    router.delete(`/watchlist/${props.watchlistItemId}`, {
        onSuccess: () => {
            toast.success("🗑 Stock removed from your watchlist");
        },

        onError: () => {
            toast.error("Unable to remove stock.");
        },
    });
}
function addToPortfolio() {
    if (quantity.value < 1) {
        toast.error("Quantity must be at least 1.");
        return;
    }

    if (buyPrice.value <= 0) {
        toast.error("Buy price must be greater than 0.");
        return;
    }

    router.post(
        "/portfolio",
        {
            symbol: props.profile.ticker,
            company_name: props.profile.name,
            quantity: quantity.value,
            buy_price: buyPrice.value,
        },
        {
            onSuccess: () => {
                toast.success("💼 Position added to portfolio");
            },

            onError: (errors) => {
                Object.values(errors).forEach((error) => {
                    toast.error(error);
                });
            },
        },
    );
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
            <div class="mt-8 border-t pt-6">
                <h3 class="text-xl font-semibold mb-4">Add to Portfolio</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block mb-1"> Quantity </label>

                        <input
                            v-model="quantity"
                            type="number"
                            min="1"
                            class="w-full border rounded-lg p-2"
                        />
                    </div>

                    <div>
                        <label class="block mb-1"> Purchase Price </label>

                        <input
                            v-model="buyPrice"
                            type="number"
                            step="0.01"
                            class="w-full border rounded-lg p-2"
                        />
                    </div>

                    <button
                        @click="addToPortfolio"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg"
                    >
                        💼 Add to Portfolio
                    </button>
                </div>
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
