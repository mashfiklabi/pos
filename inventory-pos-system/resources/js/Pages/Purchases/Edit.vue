<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    purchase: Object,
    suppliers: Array,
    products: Array,
});

const form = useForm({
    supplier_id: props.purchase.supplier_id,
    purchase_date: props.purchase.purchase_date,
    payment_status: props.purchase.payment_status,
    items: props.purchase.purchase_items,
});

const totalAmount = computed(() => {
    return form.items.reduce((total, item) => total + item.subtotal, 0);
});

const addItem = () => {
    form.items.push({
        product_id: '',
        quantity: 1,
        unit_price: 0,
        subtotal: 0,
    });
};

const removeItem = (index) => {
    form.items.splice(index, 1);
};

const updateSubtotal = (item) => {
    const product = props.products.find(p => p.id === item.product_id);
    if (product) {
        item.unit_price = product.purchase_price;
        item.subtotal = item.quantity * item.unit_price;
    }
};

const submit = () => {
    form.total_amount = totalAmount.value;
    form.patch(route('purchases.update', props.purchase.id));
};
</script>

<template>
    <Head title="Edit Purchase" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Purchase</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Edit Purchase</h2>
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="supplier_id" class="block text-sm font-medium text-gray-700">Supplier</label>
                                    <select v-model="form.supplier_id" id="supplier_id" class="mt-1 block w-full" required>
                                        <option value="" disabled>Select a supplier</option>
                                        <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="purchase_date" class="block text-sm font-medium text-gray-700">Purchase Date</label>
                                    <input type="date" v-model="form.purchase_date" id="purchase_date" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="payment_status" class="block text-sm font-medium text-gray-700">Payment Status</label>
                                    <select v-model="form.payment_status" id="payment_status" class="mt-1 block w-full" required>
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-6">
                                <h3 class="text-lg font-medium text-gray-900">Purchase Items</h3>
                                <table class="min-w-full bg-white mt-4">
                                    <thead>
                                        <tr>
                                            <th class="py-2 px-4 border-b">Product</th>
                                            <th class="py-2 px-4 border-b">Quantity</th>
                                            <th class="py-2 px-4 border-b">Unit Price</th>
                                            <th class="py-2 px-4 border-b">Subtotal</th>
                                            <th class="py-2 px-4 border-b"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in form.items" :key="index">
                                            <td class="py-2 px-4 border-b">
                                                <select v-model="item.product_id" class="mt-1 block w-full" @change="updateSubtotal(item)" required>
                                                    <option value="" disabled>Select a product</option>
                                                    <option v-for="product in products" :key="product.id" :value="product.id">{{ product.name }}</option>
                                                </select>
                                            </td>
                                            <td class="py-2 px-4 border-b">
                                                <input type="number" v-model="item.quantity" class="mt-1 block w-full" @input="updateSubtotal(item)" required>
                                            </td>
                                            <td class="py-2 px-4 border-b">{{ item.unit_price }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.subtotal }}</td>
                                            <td class="py-2 px-4 border-b">
                                                <button type="button" @click="removeItem(index)" class="text-red-500 hover:underline">Remove</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <button type="button" @click="addItem" class="mt-4 px-4 py-2 bg-blue-500 text-white rounded-md">Add Item</button>
                            </div>

                            <div class="mt-6 text-right">
                                <h3 class="text-lg font-medium text-gray-900">Total Amount: {{ totalAmount }}</h3>
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md" :disabled="form.processing">
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>