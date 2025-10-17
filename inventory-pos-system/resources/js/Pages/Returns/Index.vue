<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    returns: Array,
});
</script>

<template>
    <Head title="Returns" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Returns</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between mb-6">
                            <h2 class="text-2xl font-bold">Return List</h2>
                            <Link :href="route('returns.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md">
                                Add Return
                            </Link>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Sale Invoice</th>
                                    <th class="py-2 px-4 border-b">Customer</th>
                                    <th class="py-2 px-4 border-b">Return Date</th>
                                    <th class="py-2 px-4 border-b">Total Refund</th>
                                    <th class="py-2 px-4 border-b">Status</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in returns" :key="item.id">
                                    <td class="py-2 px-4 border-b">{{ item.sale.invoice_no }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.customer.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.return_date }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.total_refund }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.status }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <Link :href="route('returns.show', item.id)" class="text-blue-500 hover:underline">View</Link>
                                        <Link v-if="item.status === 'pending'" :href="route('returns.edit', item.id)" class="text-blue-500 hover:underline ml-4">Edit</Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>