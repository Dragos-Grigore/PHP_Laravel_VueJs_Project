<script setup>
import { Head, router, usePage } from "@inertiajs/vue3";
import AppLayout from "@/Layouts/AppLayout.vue";
import { ref, watch } from "vue";

const page = usePage();

const props = defineProps({
    users: Object,
    filters: Object,
});

const search = ref(props.filters.search ?? "");

watch(search, (value) => {
    router.get(
        "/admin/users",
        {
            search: value,
        },
        {
            preserveState: true,
            replace: true,
        },
    );
});

function deleteUser(user) {
    if (!confirm(`Delete ${user.name}?`)) {
        return;
    }

    router.delete(`/admin/users/${user.id}`);
}
</script>

<template>
    <Head title="Users Management" />

    <AppLayout>
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-4xl font-bold">👥 Users Management</h1>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <input
                v-model="search"
                placeholder="🔍 Search users..."
                class="w-full border rounded-lg p-3 mb-6"
            />

            <table class="w-full">
                <thead class="border-b bg-slate-50">
                    <tr class="text-left">
                        <th class="py-3 px-2">Name</th>
                        <th class="px-2">Email</th>
                        <th class="px-2">Role</th>
                        <th class="px-2">Created</th>
                        <th class="px-2 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="user in users.data"
                        :key="user.id"
                        class="border-b hover:bg-slate-50"
                    >
                        <td class="py-4 px-2 font-semibold">
                            {{ user.name }}
                        </td>

                        <td class="px-2">
                            {{ user.email }}
                        </td>

                        <td class="px-2">
                            <span
                                v-if="user.role === 'admin'"
                                class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm"
                            >
                                👑 Admin
                            </span>

                            <span
                                v-else
                                class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm"
                            >
                                👤 Client
                            </span>
                        </td>

                        <td class="px-2">
                            {{ user.created_at }}
                        </td>

                        <td class="px-2 text-center">
                            <button
                                v-if="user.id !== page.props.auth.user.id"
                                @click="deleteUser(user)"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition"
                            >
                                🗑 Delete
                            </button>

                            <span v-else class="text-gray-400 italic">
                                Current User
                            </span>
                        </td>
                    </tr>

                    <tr v-if="users.data.length === 0">
                        <td colspan="5" class="text-center py-8 text-gray-500">
                            No users found.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </AppLayout>
</template>
