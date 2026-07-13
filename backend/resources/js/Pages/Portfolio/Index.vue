<script setup>
import { Head, router } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { ref } from "vue";

const props = defineProps({
    portfolio: Object,
});

const editing = ref(null);

const editQuantity = ref(1);
const editPrice = ref(0);

function startEdit(item) {
    editing.value = item.id;
    editQuantity.value = item.quantity;
    editPrice.value = item.buy_price;
}

function saveEdit(item) {
    router.patch(`/portfolio/${item.id}`, {
        quantity: editQuantity.value,
        buy_price: editPrice.value,
    });

    editing.value = null;
}

function removePosition(id) {
    if (confirm("Delete this position?")) {
        router.delete(`/portfolio/${id}`);
    }
}
</script>

<template>
    <Head title="Portfolio" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-6">My Portfolio</h1>

        <div
            v-if="!portfolio || portfolio.items.length === 0"
            class="bg-white rounded-xl shadow p-6"
        >
            Your portfolio is empty.
        </div>

        <div
            v-else
            v-for="item in portfolio.items"
            :key="item.id"
            class="bg-white rounded-xl shadow p-6 mb-4"
        >
            <h2 class="text-xl font-bold">
                {{ item.symbol }}
            </h2>

            <p>{{ item.company_name }}</p>

            <template v-if="editing !== item.id">
                <p class="mt-2">
                    Quantity:
                    <strong>{{ item.quantity }}</strong>
                </p>

                <p>
                    Buy Price:
                    <strong>${{ item.buy_price }}</strong>
                </p>

                <p>
                    Current Price:
                    <strong>${{ item.current_price.toFixed(2) }}</strong>
                </p>

                <p>
                    Current Value:
                    <strong>${{ item.current_value.toFixed(2) }}</strong>
                </p>

                <p
                    :class="
                        item.profit >= 0 ? 'text-green-600' : 'text-red-600'
                    "
                >
                    Profit: ${{ item.profit.toFixed(2) }}
                </p>

                <div class="flex gap-3 mt-5">
                    <button
                        @click="startEdit(item)"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded"
                    >
                        ✏ Edit
                    </button>

                    <button
                        @click="removePosition(item.id)"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded"
                    >
                        🗑 Remove
                    </button>
                </div>
            </template>

            <template v-else>
                <div class="space-y-3 mt-4">
                    <input
                        v-model="editQuantity"
                        type="number"
                        min="1"
                        class="border rounded p-2 w-full"
                    />

                    <input
                        v-model="editPrice"
                        type="number"
                        step="0.01"
                        class="border rounded p-2 w-full"
                    />

                    <div class="flex gap-3">
                        <button
                            @click="saveEdit(item)"
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded"
                        >
                            Save
                        </button>

                        <button
                            @click="editing = null"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded"
                        >
                            Cancel
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </AppLayout>
</template>
