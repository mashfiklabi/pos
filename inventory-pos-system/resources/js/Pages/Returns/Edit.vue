<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    returns: Object,
    sales: Array,
});

const form = useForm({
    sale_id: props.returns.sale_id,
    return_date: props.returns.return_date.slice(0, 10),
    reason: props.returns.reason,
    items: props.returns.return_items.map(item => ({
        sale_item_id: item.sale_item_id,
        product_id: item.product_id,
        name: item.product.name,
        sold_quantity: item.sale_item.quantity,
        return_quantity: item.quantity,
        unit_price: item.sale_item.unit_price,
        refund_amount: item.refund_amount,
    })),
});

const selectedSale = ref(props.returns.sale);

const totalRefund = computed(() => {
    return form.items.reduce((total, item) => total + item.refund_amount, 0);
});

const onSaleSelect = () => {
    selectedSale.value = props.sales.find(s => s.id === form.sale_id);
    form.items = selectedSale.value.sale_items.map(item => ({
        sale_item_id: item.id,
        product_id: item.product_id,
        name: item.product.name,
        sold_quantity: item.quantity,
        return_quantity: 0,
        unit_price: item.unit_price,
        refund_amount: 0,
    }));
};

const updateRefundAmount = (item) => {
    if (item.return_quantity > item.sold_quantity) {
        item.return_quantity = item.sold_quantity;
    }
    item.refund_amount = item.return_quantity * item.unit_price;
};

const submit = () => {
    form.total_refund = totalRefund.value;
    form.items = form.items.filter(item => item.return_quantity > 0);
    form.patch(route('returns.update', props.returns.id));
};
</script>

<template>
    <Head title="Edit Return" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Return</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Edit Return</h2>
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="sale_id" class="block text-sm font-medium text-gray-700">Sale Invoice</label>
                                    <select v-model="form.sale_id" @change="onSaleSelect" id="sale_id" class="mt-1 block w-full" required>
                                        <option value="" disabled>Select an invoice</option>
                                        <option v-for="sale in sales" :key="sale.id" :value="sale.id">{{ sale.invoice_no }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="return_date" class="block text-sm font-medium text-gray-700">Return Date</label>
                                    <input type="date" v-model="form.return_date" id="return_date" class="mt-1 block w-full" required>
                                </div>
                                <div class="col-span-2">
                                    <label for="reason" class="block text-sm font-medium text-gray-700">Reason</label>
                                    <textarea v-model="form.reason" id="reason" rows="3" class="mt-1 block w-full"></textarea>
                                </div>
                            </div>

                            <div v-if="selectedSale" class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900">Return Items</h3>
                                <table class="min-w-full bg-white mt-4">
                                    <thead>
                                        <tr>
                                            <th class="py-2 px-4 border-b">Product</th>
                                            <th class="py-2 px-4 border-b">Sold Quantity</th>
                                            <th class="py-2 px-4 border-b">Return Quantity</th>
                                            <th class="py-2 px-4 border-b">Unit Price</th>
                                            <th class="py-2 px-4 border-b">Refund Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.items" :key="index">
                                            <td class="py-2 px-4 border-b">{{ item.name }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.sold_quantity }}</td>
                                            <td class="py-2 px-4 border-b">
                                                <input type="number" v-model="item.return_quantity" @input="updateRefundAmount(item)" class="mt-1 block w-full" min="0" :max="item.sold_quantity">
                                            </td>
                                            <td class="py-2 px-4 border-b">{{ item.unit_price }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.refund_amount }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-6 text-right">
                                <h3 class="text-lg font-medium text-gray-900">Total Refund: {{ totalRefund }}</h3>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md" :disabled="form.processing || form.items.length === 0">
                                    Update Return Request
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>