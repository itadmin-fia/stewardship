<script setup>
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { formatDateTZ } from '@/helpers/dates';
import XeroAccountSummary from './XeroAccountSummary.vue';

const props = defineProps({
    purchase_order: Object,
    supplier: String,
});

const page = usePage();
</script>

<template>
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
                <Link :href="(page.props.auth.user.role?.permissions?.['department'] ?? 0 >= 1 ? route('department.show', purchase_order.department?.id) : '')" v-if="purchase_order.department">
                    {{ purchase_order.department.name }}
                </Link>
                <span class="text-red-600" v-else>None</span>
            </p>
        </div>                                         
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Date</h3>
            <p>
                {{ formatDateTZ(purchase_order.date) }}
            </p>
        </div>
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Supplier</h3>
            <p>
                {{ props.supplier }}
            </p>
        </div>
    </div>
    <div class="flex flex-col md:flex-row gap-4"> 
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Date Required</h3>
            <p>
                {{ formatDateTZ(purchase_order.date_required) }}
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
    <Table  :loading="loading" :columns="5" :items_length="purchase_order.details.length" :min_width="1200">
        <template v-slot:head>
            <tr class="border-b-2 border-gray-800">
                <TH heading="" width="w-16" gap="">Item Description</TH>
                <TH heading="" width="w-4" gap="">Qty</TH>                    
                <TH heading="" width="w-6" gap="">Unit Price</TH>
                <TH heading="" width="w-14" gap="">Xero Account</TH>
                <TH heading="" width="w-10" gap="">Order Status</TH>
                <TH heading="" width="w-6" gap="">Amount</TH>
            </tr>
        </template>

        <tr class="border-b border-gray-200" v-for="order_detail in purchase_order.details" :key="order_detail.id">
            <td class="p-2 text-left">
                <p>
                    {{ order_detail.item_description }}
                </p>
            </td>   
            <td class="p-2 text-right">
                <p>
                    {{ order_detail.qty }}
                </p>
            </td>                                           
            <td class="p-2 text-right">
                <p>
                    {{ $format.php(order_detail.price) }}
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
            <td class="p-2 text-right">
                <p>
                    <XeroAccountSummary :xero_account="order_detail.xero_account" :amount="order_detail.amount" :pending="(order_detail.id > 0 ? -order_detail.amount : 0)"></XeroAccountSummary>
                </p>
            </td>
        </tr>
    </Table>
    <div class="flex flex-col gap-4"> 
        <div class="flex justify-end py-2 px-8">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right">
                Total: {{ $format.php(purchase_order.total) }}
            </h2>
        </div>
    </div>
</template>