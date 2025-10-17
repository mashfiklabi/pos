<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    sales: Array,
});
</script>

<template>
    <Head title="Sales Report" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sales Report</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Sales Report</h2>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Invoice No</th>
                                    <th class="py-2 px-4 border-b">Customer</th>
                                    <th class="py-2 px-4 border-b">Employee</th>
                                    <th class="py-2 px-4 border-b">Sale Date</th>
                                    <th class="py-2 px-4 border-b">Grand Total</th>
                                    <th class="py-2 px-4 border-b">Payment Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="sale in sales" :key="sale.id">
                                    <td class="py-2 px-4 border-b">{{ sale.invoice_no }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.customer.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.employee.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.sale_date }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.grand_total }}</td>
                                    <td class="py-2 px-4 border-b">{{ sale.payment_status }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>