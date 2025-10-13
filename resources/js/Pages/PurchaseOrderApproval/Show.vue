<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import EditButton from '@/Components/EditButton.vue';
import CommentBox from '@/Components/CommentBox.vue';

const props = defineProps({
    purchase_order_approval: Object,
    currentPage: String,
});

const page = usePage();

const canEdit = page.props.auth.user.admin ? true : page.props.auth.user.role?.permissions?.['purchase_order'] >= 2;

const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage})
    },
    {
        label: props.purchase_order.description,
        href: ''
    }
]


</script>

<template>
    <Head title="Purchase Order - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ purchase_order.description }}
                <CommentBox :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['comments'] ?? 0" :object_id="props.purchase_order.id" :object_type="'purchase_order'"></CommentBox>
                <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="props.purchase_order.status.name === 'Complete'" :href="route('purchase_order.edit', purchase_order.id)" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Order Description</h3>
                            <p>
                                {{ purchase_order.description }}
                            </p>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4">                              
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Department</h3>
                                <p>
                                    <Link :href="route('department.show', purchase_order.department?.id)" v-if="purchase_order.department">
                                        {{ purchase_order.department.name }}
                                    </Link>
                                    <span class="text-red-600" v-else>None</span>
                                </p>
                            </div>                                         
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Date</h3>
                                <p>
                                    {{ purchase_order.date }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Supplier</h3>
                                <p>
                                    {{ purchase_order.supplier }}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4"> 
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Date Required</h3>
                                <p>
                                    {{ purchase_order.date_required }}
                                </p>
                            </div>                        
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Priority</h3>
                                <p>
                                    {{ purchase_order.priority.name }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
                                <p>
                                    {{ purchase_order.status.name }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <Table  :loading="loading" :columns="5" :items_length="purchase_order.details.length">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="" width="w-4">Qty</TH>
                                        <TH heading="" width="w-16">Item Description</TH>
                                        <TH heading="" width="w-6">Amount</TH>
                                        <TH heading="" width="w-14">Xero Account</TH>
                                        <TH heading="" width="w-10">Order Status</TH>
                                    </tr>
                                </template>

                                <tr class="border-b border-gray-200" v-for="order_detail in purchase_order.details" :key="order_detail.id">
                                    <td class="p-2 text-left">
                                        <p>
                                            {{ order_detail.qty }}
                                        </p>
                                    </td>
                                    <td class="p-2 text-left">
                                        <p>
                                            {{ order_detail.item_description }}
                                        </p>
                                    </td>                              
                                    <td class="p-2 text-left">
                                        <p>
                                            {{ order_detail.amount }}
                                        </p>
                                    </td>
                                    <td class="p-2 text-left">                                    
                                        <p>
                                            {{ order_detail.xero_account.name }}
                                        </p>
                                    </td>
                                    <td class="p-2 text-left">
                                        <p>
                                            {{ order_detail.status.name }}
                                        </p>
                                    </td>
                                </tr>
                            </Table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
