<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
});

const submit = () => {
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <Head title="Register" />

    <div
        class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 flex items-center justify-center px-6"
    >
        <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-slate-800">
                    📈 Stock Dashboard
                </h1>

                <p class="text-gray-500 mt-3">
                    Create your investment account.
                </p>
            </div>

            <form @submit.prevent="submit">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2"> Name </label>

                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Your name"
                        required
                        autofocus
                    />

                    <p
                        v-if="form.errors.name"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.name }}
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">
                        Email
                    </label>

                    <input
                        v-model="form.email"
                        type="email"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Your email"
                        required
                    />

                    <p
                        v-if="form.errors.email"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.email }}
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">
                        Password
                    </label>

                    <input
                        v-model="form.password"
                        type="password"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Password"
                        required
                    />

                    <p
                        v-if="form.errors.password"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.password }}
                    </p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">
                        Confirm Password
                    </label>

                    <input
                        v-model="form.password_confirmation"
                        type="password"
                        class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Confirm password"
                        required
                    />

                    <p
                        v-if="form.errors.password_confirmation"
                        class="text-red-500 text-sm mt-2"
                    >
                        {{ form.errors.password_confirmation }}
                    </p>
                </div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="w-full bg-blue-600 hover:bg-blue-700 transition text-white py-3 rounded-lg font-semibold disabled:opacity-50"
                >
                    Create Account
                </button>
            </form>

            <div class="text-center mt-6">
                <span class="text-gray-500"> Already have an account? </span>

                <Link
                    :href="route('login')"
                    class="text-blue-600 font-semibold hover:underline ml-1"
                >
                    Login
                </Link>
            </div>
        </div>
    </div>
</template>
