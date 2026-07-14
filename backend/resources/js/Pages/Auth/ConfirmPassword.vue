<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import InputError from "@/Components/InputError.vue";
import InputLabel from "@/Components/InputLabel.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import { Head, useForm } from "@inertiajs/vue3";

const form = useForm({
    password: "",
});

const submit = () => {
    form.post(route("password.confirm"), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <Head title="Confirm Password" />

    <GuestLayout>
        <div
            class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 p-6"
        >
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <h1 class="text-5xl mb-3">🔒</h1>

                    <h2 class="text-3xl font-bold text-white">
                        Confirm Password
                    </h2>

                    <p class="text-slate-300 mt-2">
                        This is a secure area. Please confirm your password to
                        continue.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-2xl p-8">
                    <form @submit.prevent="submit" class="space-y-6">
                        <div>
                            <InputLabel
                                for="password"
                                value="Password"
                                class="font-semibold"
                            />

                            <TextInput
                                id="password"
                                type="password"
                                class="mt-2 block w-full rounded-xl border-gray-300"
                                v-model="form.password"
                                required
                                autofocus
                                autocomplete="current-password"
                            />

                            <InputError
                                class="mt-2"
                                :message="form.errors.password"
                            />
                        </div>

                        <PrimaryButton
                            class="w-full justify-center bg-blue-600 hover:bg-blue-700 rounded-xl py-3 text-base"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            🔓 Confirm Password
                        </PrimaryButton>
                    </form>
                </div>

                <p class="text-center text-slate-400 mt-6 text-sm">
                    Stock Dashboard © {{ new Date().getFullYear() }}
                </p>
            </div>
        </div>
    </GuestLayout>
</template>
