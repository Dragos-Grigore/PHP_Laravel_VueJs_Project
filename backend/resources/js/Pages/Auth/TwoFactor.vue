<script setup>
import GuestLayout from "@/Layouts/GuestLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import TextInput from "@/Components/TextInput.vue";
import InputLabel from "@/Components/InputLabel.vue";
import InputError from "@/Components/InputError.vue";
import { Head, useForm } from "@inertiajs/vue3";

const form = useForm({
    code: "",
});

const submit = () => {
    form.post(route("2fa.verify"));
};
</script>

<template>
    <Head title="Two Factor Authentication" />

    <GuestLayout>
        <div
            class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 p-6"
        >
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <div class="text-6xl mb-4">📧</div>

                    <h1 class="text-3xl font-bold text-white">
                        Two Factor Authentication
                    </h1>

                    <p class="text-slate-300 mt-3">
                        Enter the 6-digit verification code sent to your email.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-2xl p-8">
                    <form @submit.prevent="submit">
                        <div>
                            <InputLabel for="code" value="Verification Code" />

                            <TextInput
                                id="code"
                                v-model="form.code"
                                class="mt-2 block w-full text-center text-2xl tracking-[8px]"
                                maxlength="6"
                                required
                                autofocus
                            />

                            <InputError
                                class="mt-2"
                                :message="form.errors.code"
                            />
                        </div>

                        <PrimaryButton
                            class="w-full mt-6 justify-center bg-blue-600 hover:bg-blue-700 rounded-xl py-3"
                            :disabled="form.processing"
                        >
                            Verify
                        </PrimaryButton>
                    </form>
                </div>
            </div>
        </div>
    </GuestLayout>
</template>
