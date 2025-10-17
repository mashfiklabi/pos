<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    sales: Array,
});
</script>

<template>
    <Head title="Sales" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between mb-6">
                            <h2 class="text-2xl font-bold">Sales List</h2>
                            <Link :href="route('sales.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md">
                                Add Sale
                            </Link>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Invoice No</th>
                                    <th class="py-2 px-4 border-b">Customer</th>
                                    <th class="py-2 px-4 border-b">Sale Date</th>
                                    <th class="py-2 px-4 border-b">Grand Total</th>
                                    <th class="py-2 px-4 border-b">Payment Status</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="sale in sales" :key="sale.id">
                                    <td class="py-2 px-4 border-b">{{ sale.invoice_no }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.customer.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.sale_date }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.grand_total }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.payment_status }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <Link :href="route('sales.show', sale.id)" class="text-blue-500 hover:underline">View</Link>
                                        <Link :href="route('sales.edit', sale.id)" class="text-blue-500 hover:underline ml-4">Edit</Link>
                                        <Link :href="route('sales.destroy', sale.id)" method="delete" as="button" class="text-red-500 hover:underline ml-4">Delete</Link>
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