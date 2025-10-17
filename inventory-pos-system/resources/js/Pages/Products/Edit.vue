<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    product: Object,
    categories: Array,
    suppliers: Array,
});

const form = useForm({
    name: props.product.name,
    sku: props.product.sku,
    category_id: props.product.category_id,
    supplier_id: props.product.supplier_id,
    purchase_price: props.product.purchase_price,
    selling_price: props.product.selling_price,
    quantity: props.product.quantity,
    unit: props.product.unit,
    reorder_level: props.product.reorder_level,
});

const submit = () => {
    form.patch(route('products.update', props.product.id));
};
</script>

<template>
    <Head title="Edit Product" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Product</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Edit Product</h2>
                        <form @submit.prevent="submit">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                    <input type="text" v-model="form.name" id="name" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="sku" class="block text-sm font-medium text-gray-700">SKU</label>
                                    <input type="text" v-model="form.sku" id="sku" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                                    <select v-model="form.category_id" id="category_id" class="mt-1 block w-full" required>
                                        <option value="" disabled>Select a category</option>
                                        <option v-for="category in categories" :key="category.id" :value="category.id">{{ category.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="supplier_id" class="block text-sm font-medium text-gray-700">Supplier</label>
                                    <select v-model="form.supplier_id" id="supplier_id" class="mt-1 block w-full" required>
                                        <option value="" disabled>Select a supplier</option>
                                        <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">{{ supplier.name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="purchase_price" class="block text-sm font-medium text-gray-700">Purchase Price</label>
                                    <input type="number" v-model="form.purchase_price" id="purchase_price" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="selling_price" class="block text-sm font-medium text-gray-700">Selling Price</label>
                                    <input type="number" v-model="form.selling_price" id="selling_price" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity</label>
                                    <input type="number" v-model="form.quantity" id="quantity" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="unit" class="block text-sm font-medium text-gray-700">Unit</label>
                                    <input type="text" v-model="form.unit" id="unit" class="mt-1 block w-full" required>
                                </div>
                                <div>
                                    <label for="reorder_level" class="block text-sm font-medium text-gray-700">Reorder Level</label>
                                    <input type="number" v-model="form.reorder_level" id="reorder_level" class="mt-1 block w-full" required>
                                </div>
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