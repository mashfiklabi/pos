<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    purchases: Array,
});
</script>

<template>
    <Head title="Purchases Report" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchases Report</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Purchases Report</h2>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Supplier</th>
                                    <th class="py-2 px-4 border-b">Purchase Date</th>
                                    <th class="py-2 px-4 border-b">Total Amount</th>
                                    <th class="py-2 px-4 border-b">Payment Status</th>
                                    <th class="py-2 px-4 border-b">Created By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="purchase in purchases" :key="purchase.id">
                                    <td class="py-2 px-4 border-b">{{ purchase.supplier.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ purchase.purchase_date }}</td>
                                    <td class="py-2 px-4 border-b">{{ purchase.total_amount }}</td>
                                    <td class="py-2 px-4 border-b">{{ purchase.payment_status }}</td>
                                    <td class="py-2 px-4 border-b">{{ purchase.employee.name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>