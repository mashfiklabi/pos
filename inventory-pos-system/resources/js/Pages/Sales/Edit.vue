<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    sale: Object,
    customers: Array,
    products: Array,
});

const form = useForm({
    customer_id: props.sale.customer_id,
    sale_date: props.sale.sale_date.slice(0, 10),
    payment_method: props.sale.payment_method,
    payment_status: props.sale.payment_status,
    items: props.sale.sale_items,
    discount: props.sale.discount,
    tax: props.sale.tax,
});

const cart = ref(props.sale.sale_items.map(item => ({
    ...item,
    name: item.product.name,
})));

const subtotal = computed(() => {
    return cart.value.reduce((total, item) => total + item.subtotal, 0);
});

const grandTotal = computed(() => {
    return subtotal.value - form.discount + (subtotal.value * form.tax / 100);
});

const addToCart = (product) => {
    const existingItem = cart.value.find(item => item.product_id === product.id);
    if (existingItem) {
        existingItem.quantity++;
        existingItem.subtotal = existingItem.quantity * existingItem.unit_price;
    } else {
        cart.value.push({
            product_id: product.id,
            name: product.name,
            quantity: 1,
            unit_price: product.selling_price,
            subtotal: product.selling_price,
        });
    }
};

const removeFromCart = (index) => {
    cart.value.splice(index, 1);
};

const submit = () => {
    form.items = cart.value;
    form.total_amount = subtotal.value;
    form.grand_total = grandTotal.value;
    form.patch(route('sales.update', props.sale.id));
};
</script>

<template>
    <Head title="Edit Sale" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Sale</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h2 class="text-2xl font-bold mb-6">Products</h2>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                <div v-for="product in products" :key="product.id" @click="addToCart(product)" class="cursor-pointer border rounded-lg p-4 text-center hover:bg-gray-100">
                                    <h3 class="font-semibold">{{ product.name }}</h3>
                                    <p>{{ product.selling_price }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h2 class="text-2xl font-bold mb-6">Cart</h2>
                            <form @submit.prevent="submit">
                                <div class="mb-4">
                                    <label for="customer_id" class="block text-sm font-medium text-gray-700">Customer</label>
                                    <select v-model="form.customer_id" id="customer_id" class="mt-1 block w-full" required>
                                        <option value="" disabled>Select a customer</option>
                                        <option v-for="customer in customers" :key="customer.id" :value="customer.id">{{ customer.name }}</option>
                                    </select>
                                </div>
                                <table class="min-w-full bg-white mt-4">
                                    <thead>
                                        <tr>
                                            <th class="py-2 px-4 border-b">Product</th>
                                            <th class="py-2 px-4 border-b">Qty</th>
                                            <th class="py-2 px-4 border-b">Price</th>
                                            <th class="py-2 px-4 border-b">Subtotal</th>
                                            <th class="py-2 px-4 border-b"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in cart" :key="index">
                                            <td class="py-2 px-4 border-b">{{ item.name }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.quantity }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.unit_price }}</td>
                                            <td class="py-2 px-4 border-b">{{ item.subtotal }}</td>
                                            <td class="py-2 px-4 border-b">
                                                <button type="button" @click="removeFromCart(index)" class="text-red-500 hover:underline">Remove</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="mt-6">
                                    <div class="flex justify-between">
                                        <span class="font-semibold">Subtotal:</span>
                                        <span>{{ subtotal }}</span>
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <label for="discount" class="font-semibold">Discount:</label>
                                        <input type="number" v-model="form.discount" id="discount" class="w-24 text-right">
                                    </div>
                                    <div class="flex justify-between mt-2">
                                        <label for="tax" class="font-semibold">Tax (%):</label>
                                        <input type="number" v-model="form.tax" id="tax" class="w-24 text-right">
                                    </div>
                                    <div class="flex justify-between mt-4 font-bold text-xl">
                                        <span>Grand Total:</span>
                                        <span>{{ grandTotal }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-end mt-4">
                                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md" :disabled="form.processing || cart.length === 0">
                                        Update Sale
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>