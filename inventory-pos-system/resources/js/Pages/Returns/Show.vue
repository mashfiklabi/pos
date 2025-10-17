<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    returns: Object,
});
</script>

<template>
    <Head title="Return Details" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Return Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold">Return for Invoice #{{ returns.sale.invoice_no }}</h1>
                                <p>Date: {{ returns.return_date }}</p>
                                <p>Status: <span class="font-semibold" :class="{ 'text-green-500': returns.status === 'approved', 'text-red-500': returns.status === 'rejected', 'text-yellow-500': returns.status === 'pending' }">{{ returns.status }}</span></p>
                            </div>
                            <div class="text-right">
                                <h2 class="text-xl font-bold">Company Name</h2>
                                <p>Company Address</p>
                                <p>Company Phone</p>
                            </div>
                        </div>
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold">Customer Details:</h3>
                            <p>{{ returns.customer.name }}</p>
                            <p>{{ returns.customer.address }}</p>
                            <p>{{ returns.customer.phone }}</p>
                            <p>{{ returns.customer.email }}</p>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Product</th>
                                    <th class="py-2 px-4 border-b">Returned Quantity</th>
                                    <th class="py-2 px-4 border-b">Refund Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in returns.return_items" :key="item.id">
                                    <td class="py-2 px-4 border-b">{{ item.product.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.quantity }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.refund_amount }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mt-6 text-right">
                            <div class="flex justify-end">
                                <div class="w-1/2">
                                    <div class="flex justify-between mt-4 font-bold text-xl">
                                        <span>Total Refund:</span>
                                        <span>{{ returns.total_refund }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="returns.status === 'pending'" class="mt-6 flex justify-end space-x-4">
                            <Link :href="route('returns.update', { return: returns.id, status: 'approved' })" method="patch" as="button" class="px-4 py-2 bg-green-500 text-white rounded-md">Approve</Link>
                            <Link :href="route('returns.update', { return: returns.id, status: 'rejected' })" method="patch" as="button" class="px-4 py-2 bg-red-500 text-white rounded-md">Reject</Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>