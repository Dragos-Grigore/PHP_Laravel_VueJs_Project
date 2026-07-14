<script setup>
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Stock Dashboard" />

    <div
        class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 text-white"
    >
        <header class="max-w-7xl mx-auto flex justify-between items-center p-8">
            <h1 class="text-3xl font-bold">📈 Stock Dashboard</h1>

            <div v-if="canLogin" class="flex gap-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('dashboard')"
                    class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg"
                >
                    Dashboard
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="border border-white px-5 py-2 rounded-lg hover:bg-white hover:text-slate-900 transition"
                    >
                        Login
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="bg-blue-600 hover:bg-blue-700 px-5 py-2 rounded-lg"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </header>

        <main
            class="max-w-7xl mx-auto px-8 py-20 grid md:grid-cols-2 gap-12 items-center"
        >
            <div>
                <h2 class="text-5xl font-bold leading-tight">
                    Manage your investments with confidence.
                </h2>

                <p class="mt-6 text-xl text-slate-300">
                    Track your portfolio, monitor your watchlist, follow live
                    market prices, read financial news and stay informed with
                    real-time exchange rates.
                </p>

                <div class="mt-10 flex gap-4">
                    <Link
                        v-if="!$page.props.auth.user"
                        :href="route('register')"
                        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-semibold"
                    >
                        Get Started
                    </Link>

                    <Link
                        v-else
                        :href="route('dashboard')"
                        class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-xl font-semibold"
                    >
                        Open Dashboard
                    </Link>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <h3 class="text-xl font-bold">📈 Live Stocks</h3>
                    <p class="mt-3 text-slate-300">
                        Search thousands of stocks using Finnhub.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <h3 class="text-xl font-bold">💼 Portfolio</h3>
                    <p class="mt-3 text-slate-300">
                        Track your investments and profit.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <h3 class="text-xl font-bold">⭐ Watchlist</h3>
                    <p class="mt-3 text-slate-300">
                        Save your favorite companies.
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur rounded-xl p-6">
                    <h3 class="text-xl font-bold">📰 News</h3>
                    <p class="mt-3 text-slate-300">
                        Stay updated with financial news.
                    </p>
                </div>
            </div>
        </main>

        <footer class="text-center py-8 text-slate-400">
            Built with Laravel • Vue • Inertia • PostgreSQL • Docker
        </footer>
    </div>
</template>
