<script setup>
import { Head } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
</script>

<template>
    <Head title="Admin Dashboard" />

    <AppLayout>
        <h1 class="text-3xl font-bold mb-6">👑 Admin Dashboard</h1>

        <div class="bg-white rounded-xl shadow p-6">
            <p>Welcome Administrator!</p>
        </div>
    </AppLayout>
</template>
