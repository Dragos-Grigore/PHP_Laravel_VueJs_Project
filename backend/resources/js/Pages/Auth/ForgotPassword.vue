<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: "",
});

const submit = () => {
    form.post(route("password.email"));
};
</script>

<template>
    <Head title="Forgot Password" />

    <GuestLayout>
        <div
            class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 p-6"
        >
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <h1 class="text-5xl mb-3">🔑</h1>

                    <h2 class="text-3xl font-bold text-white">
                        Forgot Password?
                    </h2>

                    <p class="text-slate-300 mt-2">
                        Enter your email address and we'll send you a link to
                        reset your password.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-2xl p-8">
                    <div
                        v-if="status"
                        class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 px-4 py-3 text-sm"
                    >
                        {{ status }}
                    </div>

                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel
                                for="email"
                                value="Email Address"
                                class="font-semibold"
                            />

                            <TextInput
                                id="email"
                                type="email"
                                class="mt-2 block w-full rounded-xl border-gray-300"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                            />

                            <InputError
                                class="mt-2"
                                :message="form.errors.email"
                            />
                        </div>

                        <PrimaryButton
                            class="w-full justify-center bg-blue-600 hover:bg-blue-700 rounded-xl py-3 text-base"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            📧 Send Reset Link
                        </PrimaryButton>
                    </form>

                    <div class="mt-6 text-center">
                        <Link
                            :href="route('login')"
                            class="text-blue-600 hover:underline font-medium"
                        >
                            ← Back to Login
                        </Link>
                    </div>
                </div>

                <p class="text-center text-slate-400 mt-6 text-sm">
                    Stock Dashboard © {{ new Date().getFullYear() }}
                </p>
            </div>
        </div>
    </GuestLayout>
</template>
