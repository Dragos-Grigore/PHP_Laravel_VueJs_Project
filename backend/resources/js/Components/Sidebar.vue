<script setup>
import { Link } from "@inertiajs/vue3";
</script>

<template>
    <aside class="w-64 min-h-screen bg-slate-900 text-white shadow-lg">
        <div class="p-6 border-b border-slate-700">
            <h1 class="text-2xl font-bold">📈 Stock Dashboard</h1>
        </div>

        <nav class="mt-6 space-y-1">
            <Link
                href="/dashboard"
                :class="[
                    'block px-6 py-3 transition rounded-r-xl',
                    route().current('dashboard')
                        ? 'bg-blue-600 font-semibold'
                        : 'hover:bg-slate-800',
                ]"
            >
                📊 Dashboard
            </Link>

            <Link
                href="/stocks"
                :class="[
                    'block px-6 py-3 transition rounded-r-xl',
                    route().current('stocks.*')
                        ? 'bg-blue-600 font-semibold'
                        : 'hover:bg-slate-800',
                ]"
            >
                📈 Stocks
            </Link>

            <Link
                href="/portfolio"
                :class="[
                    'block px-6 py-3 transition rounded-r-xl',
                    route().current('portfolio.*')
                        ? 'bg-blue-600 font-semibold'
                        : 'hover:bg-slate-800',
                ]"
            >
                💼 Portfolio
            </Link>

            <Link
                href="/watchlist"
                :class="[
                    'block px-6 py-3 transition rounded-r-xl',
                    route().current('watchlist.*')
                        ? 'bg-blue-600 font-semibold'
                        : 'hover:bg-slate-800',
                ]"
            >
                ⭐ Watchlist
            </Link>

            <Link
                v-if="$page.props.auth.user.is_admin"
                href="/admin"
                :class="[
                    'block px-6 py-3 transition rounded-r-xl',
                    route().current('admin.*')
                        ? 'bg-blue-600 font-semibold'
                        : 'hover:bg-slate-800',
                ]"
            >
                👑 Admin
            </Link>
        </nav>
    </aside>
</template>
