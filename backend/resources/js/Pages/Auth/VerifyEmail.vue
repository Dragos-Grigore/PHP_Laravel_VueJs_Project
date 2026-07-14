<script setup>
import { computed } from "vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route("verification.send"));
};

const verificationLinkSent = computed(
    () => props.status === "verification-link-sent",
);
</script>

<template>
    <Head title="Verify Email" />

    <GuestLayout>
        <div
            class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 p-6"
        >
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <div class="text-6xl mb-4">📧</div>

                    <h1 class="text-3xl font-bold text-white">
                        Verify Your Email
                    </h1>

                    <p class="text-slate-300 mt-3">
                        Before accessing your dashboard, please verify your
                        email address by clicking the link we sent you.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow-2xl p-8">
                    <div
                        v-if="verificationLinkSent"
                        class="mb-6 rounded-xl bg-green-100 border border-green-300 text-green-700 px-4 py-3 text-sm"
                    >
                        ✅ A new verification email has been sent successfully.
                    </div>

                    <div
                        class="mb-6 rounded-xl bg-slate-100 border border-slate-200 p-4 text-gray-700 text-sm leading-6"
                    >
                        If you haven't received the email, click the button
                        below and we'll send you another verification link.
                    </div>

                    <form @submit.prevent="submit" class="space-y-5">
                        <PrimaryButton
                            class="w-full justify-center bg-blue-600 hover:bg-blue-700 rounded-xl py-3 text-base"
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            📨 Resend Verification Email
                        </PrimaryButton>
                    </form>

                    <div class="mt-6 text-center">
                        <Link
                            :href="route('logout')"
                            method="post"
                            as="button"
                            class="text-red-600 hover:text-red-700 font-medium"
                        >
                            Log Out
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
