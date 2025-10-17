<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    returns: Array,
});
</script>

<template>
    <Head title="Returns Report" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Returns Report</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Returns Report</h2>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Sale Invoice</th>
                                    <th class="py-2 px-4 border-b">Customer</th>
                                    <th class="py-2 px-4 border-b">Return Date</th>
                                    <th class="py-2 px-4 border-b">Total Refund</th>
                                    <th class="py-2 px-4 border-b">Status</th>
                                    <th class="py-2 px-4 border-b">Processed By</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in returns" :key="item.id">
                                    <td class="py-2 px-4 border-b">{{ item.sale.invoice_no }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.customer.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.return_date }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.total_refund }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.status }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.employee.name }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>