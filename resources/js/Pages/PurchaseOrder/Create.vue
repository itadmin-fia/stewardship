<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';


defineProps({
    departments: Array,
    priorities: Array,
    statuses: Array,
    details: Array
});

const form = useForm({
    department_id: '',
    description: '',
    date: new Date(),
    supplier: ''
});

const breadcrumbs = [
    {
        label: 'Purchase Order',
        href: route('purchase_order.index')
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form.post(route('purchase_order.store'), {
        onSuccess: () => {
            status.value = `Purchase Order ${form.description} for ${form.department.name} successfully created`
            form.reset()
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
</script>

<template>

    <Head title="Purchase Order - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Purchase Order</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">


                        <form @submit.prevent="submit" class="grid gap-4">

                            <div>
                                <InputLabel for="description" value="Project Description" />

                                <TextInput id="description" name="description" type="text" class="mt-1 block w-full"
                                    v-model="form.description" required autofocus />

                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <InputLabel for="department_id" value="Department" />
                                    <select
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        name="department_id" id="department_id" v-model.number="form.department_id">
                                        <option value="">- Select -</option>
                                        <option :value="department.id" v-for="department in departments">{{
                                            department.name }}
                                        </option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.department_id" />
                                </div>
                                <div class="flex-1">
                                    <InputLabel for="date" value="Date" />
                                    <input type="date"
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        :value="date" @input="$emit('update:date', ($event.target).value)" />
                                    <InputError class="mt-2" :message="form.errors.date" />
                                </div>
                                <div class="flex-1">
                                    <InputLabel for="supplier" value="Supplier" />

                                    <TextInput id="supplier" name="supplier" type="text" class="mt-1 block w-full"
                                        v-model="form.supplier" required autofocus />

                                    <InputError class="mt-2" :message="form.errors.supplier" />
                                </div>
                            </div>

                            <Table  :loading="loading" :columns="8" :items_length="details.data.length">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="" width="w-16">Qty</TH>
                                        <TH heading="" width="w-16">Item Description</TH>
                                        <TH heading="" width="w-16">Amount</TH>
                                        <TH heading="" width="w-16">Date Required</TH>
                                        <TH heading="" width="w-16">Priority</TH>
                                        <TH heading="" width="w-16">Account</TH>
                                        <TH heading="" width="w-16">Order Status</TH>
                                        <TH heading="" width="w-16"></TH>
                                    </tr>
                                    <tr class="bg-gray-200">                               
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                        <td class="px-2 py-1"></td>
                                    </tr>
                                </template>

                                <tr class="border-b border-gray-200" v-for="order_detail in details.data" :key="order_detail.id">
                                    <td class="p-2 text-left">{{ order_detail.qty }}</td>
                                    <td class="p-2 text-left">{{ order_detail.item_description }}</td>                              
                                    <td class="p-2 text-left">{{ order_detail.amount }}</td>
                                    <td class="p-2 text-left">{{ order_detail.date_required }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">                                            
                                            <DeleteButton :heading="`Delete ${order_detail.description}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" />    
                                        </span>
                                    </td>
                                </tr>
                            </Table>

                            <FormFooter :cancel_href="route('purchase_order.index')" :processing="form.processing"
                                primary_label="Create" :errors="form.errors" :status="status" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
