<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    income: Number,
    expense: Number,
});
</script>

<template>
    <Head title="Income vs. Expense Report" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Income vs. Expense Report</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Income vs. Expense Report</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                                <p class="font-bold">Total Income</p>
                                <p class="text-2xl">{{ income }}</p>
                            </div>
                            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                                <p class="font-bold">Total Expense</p>
                                <p class="text-2xl">{{ expense }}</p>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="text-lg font-medium">Profit:</h3>
                            <p class="text-3xl font-semibold" :class="{ 'text-green-500': (income - expense) >= 0, 'text-red-500': (income - expense) < 0 }">{{ income - expense }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>