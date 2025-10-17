<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    employee: Object,
});

const form = useForm({
    name: props.employee.name,
    email: props.employee.email,
    phone: props.employee.phone,
    address: props.employee.address,
    designation: props.employee.designation,
    salary: props.employee.salary,
    join_date: props.employee.join_date,
});

const submit = () => {
    form.patch(route('employees.update', props.employee.id));
};
</script>

<template>
    <Head title="Edit Employee" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Employee</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h2 class="text-2xl font-bold mb-6">Edit Employee</h2>
                        <form @submit.prevent="submit">
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                                <input type="text" v-model="form.name" id="name" class="mt-1 block w-full" required>
                            </div>
                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" v-model="form.email" id="email" class="mt-1 block w-full" required>
                            </div>
                            <div class="mb-4">
                                <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" v-model="form.phone" id="phone" class="mt-1 block w-full" required>
                            </div>
                            <div class="mb-4">
                                <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
                                <textarea v-model="form.address" id="address" rows="3" class="mt-1 block w-full"></textarea>
                            </div>
                            <div class="mb-4">
                                <label for="designation" class="block text-sm font-medium text-gray-700">Designation</label>
                                <input type="text" v-model="form.designation" id="designation" class="mt-1 block w-full" required>
                            </div>
                            <div class="mb-4">
                                <label for="salary" class="block text-sm font-medium text-gray-700">Salary</label>
                                <input type="number" v-model="form.salary" id="salary" class="mt-1 block w-full" required>
                            </div>
                            <div class="mb-4">
                                <label for="join_date" class="block text-sm font-medium text-gray-700">Join Date</label>
                                <input type="date" v-model="form.join_date" id="join_date" class="mt-1 block w-full" required>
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