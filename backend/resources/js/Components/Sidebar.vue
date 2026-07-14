<script setup>
import { Link, usePage } from "@inertiajs/vue3";

const page = usePage();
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

            <!-- ADMIN SECTION -->
            <template v-if="page.props.auth.user.role === 'admin'">
                <div
                    class="px-6 pt-6 pb-2 text-xs uppercase tracking-widest text-slate-400"
                >
                    Administration
                </div>

                <Link
                    href="/admin/dashboard"
                    :class="[
                        'block px-6 py-3 transition rounded-r-xl',
                        route().current('admin.dashboard')
                            ? 'bg-purple-600 font-semibold'
                            : 'hover:bg-slate-800',
                    ]"
                >
                    👑 Admin Dashboard
                </Link>

                <Link
                    href="/admin/users"
                    :class="[
                        'block px-6 py-3 transition rounded-r-xl',
                        route().current('admin.users.*')
                            ? 'bg-purple-600 font-semibold'
                            : 'hover:bg-slate-800',
                    ]"
                >
                    👥 Users
                </Link>
            </template>
        </nav>
    </aside>
</template>
