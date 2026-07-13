<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <aside class="w-64 min-h-screen bg-slate-900 text-white">
        <div class="p-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold">📈 Stock Dashboard</h1>
        </div>

        <nav class="mt-6">
            <Link
                href="/dashboard"
                class="block px-6 py-3 hover:bg-slate-800 transition"
            >
                Dashboard
            </Link>

            <Link
                href="/stocks"
                class="block px-6 py-3 hover:bg-slate-800 transition"
            >
                Stocks
            </Link>

            <Link
                href="/portfolio"
                class="block px-6 py-3 hover:bg-slate-800 transition"
            >
                Portfolio
            </Link>

            <Link
                href="/watchlist"
                class="block px-6 py-3 hover:bg-slate-800 transition"
            >
                Watchlist
            </Link>
        </nav>
    </aside>
</template>
