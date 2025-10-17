<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    sale: Object,
});

const printInvoice = () => {
    window.print();
};
</script>

<template>
    <Head title="Sale Details" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sale Details</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900" id="invoice">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h1 class="text-2xl font-bold">Invoice #{{ sale.invoice_no }}</h1>
                                <p>Date: {{ sale.sale_date }}</p>
                            </div>
                            <div class="text-right">
                                <h2 class="text-xl font-bold">Company Name</h2>
                                <p>Company Address</p>
                                <p>Company Phone</p>
                            </div>
                        </div>
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold">Bill To:</h3>
                            <p>{{ sale.customer.name }}</p>
                            <p>{{ sale.customer.address }}</p>
                            <p>{{ sale.customer.phone }}</p>
                            <p>{{ sale.customer.email }}</p>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Product</th>
                                    <th class="py-2 px-4 border-b">Quantity</th>
                                    <th class="py-2 px-4 border-b">Unit Price</th>
                                    <th class="py-2 px-4 border-b">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in sale.sale_items" :key="item.id">
                                    <td class="py-2 px-4 border-b">{{ item.product.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.quantity }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.unit_price }}</td>
                                    <td class="py-2 px-4 border-b">{{ item.subtotal }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="mt-6 text-right">
                            <div class="flex justify-end">
                                <div class="w-1/2">
                                    <div class="flex justify-between">
                                        <span class="font-semibold">Subtotal:</span>
                                        <span>{{ sale.total_amount }}</span>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <span class="font-semibold">Discount:</span>
                                        <span>{{ sale.discount }}</span>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <span class="font-semibold">Tax ({{ sale.tax }}%):</span>
                                        <span>{{ (sale.total_amount * sale.tax / 100).toFixed(2) }}</span>
                                    </div>
                                    <div class="flex justify-between mt-4 font-bold text-xl">
                                        <span>Grand Total:</span>
                                        <span>{{ sale.grand_total }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-6 bg-gray-50 border-t text-right">
                        <button @click="printInvoice" class="px-4 py-2 bg-blue-500 text-white rounded-md">Print Invoice</button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<style>
@media print {
    body * {
        visibility: hidden;
    }
    #invoice, #invoice * {
        visibility: visible;
    }
    #invoice {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .no-print {
        display: none;
    }
}
</style>