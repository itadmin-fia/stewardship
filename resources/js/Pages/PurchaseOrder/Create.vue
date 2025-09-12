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
import { PlusIcon } from '@heroicons/vue/24/outline';
import { usePage } from '@inertiajs/vue3';
import { TrashIcon } from '@heroicons/vue/24/outline';
import { forEach } from 'lodash';


const props = defineProps({
    departments: Array,
    priorities: Array,
    statuses: Array,
    details: Array,
    currentPage: String,
});

const approval = usePage().props.statuses.find(o => o.name === "Awaiting Approval");
const low = usePage().props.priorities.find(o => o.name === "Low");

var form = useForm({
    id: 0,
    department_id: '',
    description: '',
    date: new Date(),
    supplier: '',
    details: []
});

const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage})
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const canEdit = usePage().props.auth.user.admin ? true : usePage().props.auth.user.role?.permissions?.['purchase_order'] >= 2;
const today = new Date();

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

const addDetail = (event) =>
{
    event.preventDefault();
    var cnt = form.details.length+1;
    form.details.push({id: (cnt * -1), qty: 1, item_description: '', amount: 0.00, date_required: today.toISOString().split('T')[0], priority_id: low.id, account: '', status_id: approval.id});
    
}

const removeDetail = (detail_id, event) =>
{
    event.preventDefault();
    form.details = form.details.filter(p => p.id !== detail_id);
    for(let i = 0; i < form.details.length; i++)
    {
        form.details[i].id = (i+1) * -1;
    }
}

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
                            
                            <Table  :loading="loading" :columns="8" :items_length="form.details.length">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="" width="w-4">Qty</TH>
                                        <TH heading="" width="w-16">Item Description</TH>
                                        <TH heading="" width="w-6">Amount</TH>
                                        <TH heading="" width="w-8">Date Required</TH>
                                        <TH heading="" width="w-8">Priority</TH>
                                        <TH heading="" width="w-14">Account</TH>
                                        <TH heading="" width="w-10">Order Status</TH>
                                        <TH heading="" width="w-4" class="text-right">
                                            <button id="btn_add_detail" @click.prevent="addDetail($event)" class="inline-flex items-center px-4 py-2 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canEdit">
                                                <PlusIcon class="h-5 w-5 text-white"/>
                                            </button>
                                        </TH>
                                    </tr>
                                </template>

                                <tr class="border-b border-gray-200" v-for="order_detail in form.details" :key="order_detail.id">
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_qty'" :name="order_detail.id + '_qty'" type="number" step="1" class="mt-1 block w-full"
                                            v-model="order_detail.qty" required />
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_item_description'" :name="order_detail.id + '_item_description'" type="text" class="mt-1 block w-full"
                                            v-model="order_detail.item_description" required />

                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>                              
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_amount'" :name="order_detail.id + '_amount'" type="number" step=".01" class="mt-1 block w-full"
                                            v-model="order_detail.amount" required />
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left">                                    
                                        <input :id="order_detail.id + '_date_required'" :name="order_detail.id + '_date_required'" type="date" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            v-model="order_detail.date_required" required />
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left">
                                        <select
                                            class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            :id="order_detail.id + '_priority'" :name="order_detail.id + '_priority'" v-model.number="order_detail.priority_id">
                                            <option value="">- Select -</option>
                                            <option :value="priority.id" v-for="priority in priorities">{{
                                                priority.name }}
                                            </option>
                                        </select>
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left"> 
                                        <TextInput :id="order_detail.id + '_account'" :name="order_detail.id + '_account'" type="text" class="mt-1 block w-full"
                                            v-model="order_detail.account" required />

                                        <InputError class="mt-2" :message="form.errors.details" /></td>
                                    <td class="p-2 text-left">
                                        <select disabled="true"
                                            class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            :id="order_detail.id + '_status'" :name="order_detail.id + '_status'" v-model.number="order_detail.status_id">
                                            <option value="">- Select -</option>
                                            <option :value="status.id" v-for="status in statuses">{{
                                                status.name }}
                                            </option>
                                        </select>
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-right ">
                                        <button :id="order_detail.id + '_btn_remove_detail'" :name="order_detail.id + '_btn_remove_detail'" @click.prevent="removeDetail(order_detail.id, $event)" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canEdit">
                                            <TrashIcon class="h-4 w-4 text-white"/>
                                        </button>
                                    </td>
                                </tr>
                            </Table>

                            <FormFooter :cancel_href="route('purchase_order.index', {'page': props.currentPage})" :processing="form.processing"
                                primary_label="Create" :errors="form.errors" :status="status" />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
