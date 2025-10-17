<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    employees: Array,
});
</script>

<template>
    <Head title="Employees" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Employees</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between mb-6">
                            <h2 class="text-2xl font-bold">Employee List</h2>
                            <Link :href="route('employees.create')" class="px-4 py-2 bg-blue-500 text-white rounded-md">
                                Add Employee
                            </Link>
                        </div>
                        <table class="min-w-full bg-white">
                            <thead>
                                <tr>
                                    <th class="py-2 px-4 border-b">Name</th>
                                    <th class="py-2 px-4 border-b">Email</th>
                                    <th class="py-2 px-4 border-b">Phone</th>
                                    <th class="py-2 px-4 border-b">Designation</th>
                                    <th class="py-2 px-4 border-b">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="employee in employees" :key="employee.id">
                                    <td class="py-2 px-4 border-b">{{ employee.name }}</td>
                                    <td class="py-2 px-4 border-b">{{ employee.email }}</td>
                                    <td class="py-2 px-4 border-b">{{ employee.phone }}</td>
                                    <td class="py-2 px-4 border-b">{{ employee.designation }}</td>
                                    <td class="py-2 px-4 border-b">
                                        <Link :href="route('employees.edit', employee.id)" class="text-blue-500 hover:underline">Edit</Link>
                                        <Link :href="route('employees.destroy', employee.id)" method="delete" as="button" class="text-red-500 hover:underline ml-4">Delete</Link>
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