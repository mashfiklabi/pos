<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    products: Array,
});
</script>

<template>
    <Head title="Products" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between mb-6">
                            <h2 class="text-2xl font-bold">Product List</h2>
                            <Link :href="route('products.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md">
                                Add Product
                            </Link>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Name</th>
                                    <th class="py-2 px-4 border-b">SKU</th>
                                    <th class="py-2 px-4 border-b">Category</th>
                                    <th class="py-2 px-4 border-b">Supplier</th>
                                    <th class="py-2 px-4 border-b">Quantity</th>
                                    <th class="py-2 px-4 border-b">Selling Price</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="product in products" :key="product.id">
                                    <td class="py-2 px-4 border-b">{{ product.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ product.sku }}</td>
                                    <td class="py-2 px-4 border-b">{{ product.category.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ product.supplier.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ product.quantity }}</td>
                                    <td class="py-2 px-4 border-b">{{ product.selling_price }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <Link :href="route('products.edit', product.id)" class="text-blue-500 hover:underline">Edit</Link>
                                        <Link :href="route('products.destroy', product.id)" method="delete" as="button" class="text-red-500 hover:underline ml-4">Delete</Link>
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