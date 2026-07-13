<script setup>
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";

const props = defineProps({
    watchlist: Object,
});

function removeItem(id) {
    router.delete(`/watchlist/${id}`);
}
</script>

<template>
    <Head title="Watchlist" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-6">My Watchlist</h1>

        <div
            v-if="!watchlist || watchlist.items.length === 0"
            class="bg-white rounded-xl shadow p-6"
        >
            Your watchlist is empty.
        </div>

        <div
            v-else
            v-for="item in watchlist.items"
            :key="item.id"
            class="bg-white rounded-xl shadow p-6 mb-4 flex justify-between items-center"
        >
            <div>
                <h2 class="text-xl font-bold">
                    {{ item.symbol }}
                </h2>

                <p class="text-gray-600">
                    {{ item.company_name }}
                </p>
            </div>

            <button
                @click="removeItem(item.id)"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg"
            >
                Remove
            </button>
        </div>
    </AppLayout>
</template>
