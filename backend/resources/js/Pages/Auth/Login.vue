<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";

defineProps({
    canResetPassword: Boolean,
    status: String,
});

const form = useForm({
    email: "",
    password: "",
    remember: false,
});

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};
</script>

<template>
    <Head title="Login" />

    <div
        class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 flex items-center justify-center px-6"
    >
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-slate-800">
                    📈 Stock Dashboard
                </h1>

                <p class="text-gray-500 mt-3">
                    Sign in to manage your investments.
                </p>
            </div>

            <div
                v-if="status"
                class="mb-4 bg-green-100 text-green-700 p-3 rounded-lg"
            >
                {{ status }}
            </div>

            <form @submit.prevent="submit">
                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Email
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Enter your email"
                        required
                        autofocus
                    />

                    <p
                        v-if="form.errors.email"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium mb-2">
                        Password
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Enter your password"
                        required
                    />

                    <p
                        v-if="form.errors.password"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" v-model="form.remember" />

                        <span class="text-sm"> Remember me </span>
                    </label>

                    <Link
                        v-if="canResetPassword"
                        :href="route('password.request')"
                        class="text-blue-600 hover:underline text-sm"
                    >
                        Forgot password?
                    </Link>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-blue-600 hover:bg-blue-700 transition text-white py-3 rounded-lg font-semibold disabled:opacity-50"
                >
                    Login
                </button>
            </form>

            <div class="text-center mt-6">
                <span class="text-gray-500"> Don't have an account? </span>

                <Link
                    :href="route('register')"
                    class="text-blue-600 font-semibold hover:underline ml-1"
                >
                    Register
                </Link>
            </div>
        </div>
    </div>
</template>
