<script setup>
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { formatDateTZ } from '@/helpers/dates';
import XeroAccountSummary from './XeroAccountSummary.vue';
import { ref, onBeforeMount } from 'vue';
import CommentBox from '../CommentBox.vue';
import AttachmentBox from '../AttachmentBox.vue';

const props = defineProps({
    purchase_order: Object,
});

const page = usePage();

const getPendingBudget = (detail_id, account_id) =>{
    var $pending = 0;
    for(let i = 0; i < props.purchase_order.details.length; i++)
    {
        if(props.purchase_order.details[i].id != detail_id && props.purchase_order.details[i].xero_account_id == account_id && props.purchase_order.details[i].amount !== undefined)
        {
            $pending += Number(props.purchase_order.details[i].amount);
        }
    }
    return $pending;
}

const overBudget = ref(false);
const handleBudgetCheck = (event) => {
  // 1. event.source is the 'trigger' div/ref from the component
  var $det = props.purchase_order.details.find(d => d.id == event.detail_id)
  if(event.remaining < 0)
  {
    overBudget.value = true;    
    $det.over_budget = true;
    const element = event.source;
    
    if (element) {
        // 2. Find the nearest table row
        const row = element.closest('tr');
        
        if (row) {
        // 3. Add the animation class
        row.classList.add('animate-shake-row');
        
        // 4. Remove it after 1 second so it can be re-triggered
        setTimeout(() => {
            row.classList.remove('animate-shake-row');
        }, 500);
        }
    }
  }
  else
  {
    overBudget.value = false;
    $det.over_budget = false;
    for(let i = 0; i < props.purchase_order.details.length; i++)
    {
        if(props.purchase_order.details[i].over_budget)
        {
            overBudget.value = true;
            break;
        }
    }
  }
};

const setAccountTotals = () => {
    var $budgets = [];
    for(let i = 0; i < props.purchase_order.details.length; i++)
    {
        if($budgets[props.purchase_order.details[i].xero_account_id] === undefined)
            $budgets[props.purchase_order.details[i].xero_account_id] = 0;

        $budgets[props.purchase_order.details[i].xero_account_id] += Number(props.purchase_order.details[i].amount);
    }
    for(let i = 0; i < props.purchase_order.details.length; i++)
    {
        props.purchase_order.details[i].account_total = $budgets[props.purchase_order.details[i].xero_account_id];
    }
}

const commentBoxRef = ref(null);
const refreshComments = () => {
    if(commentBoxRef !== null && commentBoxRef.value !== null)
        commentBoxRef.value.refreshComments();
}

defineExpose({
    refreshComments
});

onBeforeMount(() => {
    setAccountTotals();
});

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
                {{ purchase_order.supplier?.name }}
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
            <td class="p-2 text-left">
                <p>
                    {{ order_detail.qty }}
                </p>
            </td>                                           
            <td class="p-2 text-left">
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
            <td class="p-2 text-left">
                <p>
                    <XeroAccountSummary @budget_check="handleBudgetCheck" :detail_id="order_detail.id" :xero_account="order_detail.xero_account" :amount="order_detail.amount" :pending="getPendingBudget(order_detail.id, order_detail.xero_account_id)" :account_total="order_detail.account_total"></XeroAccountSummary>
                </p>
            </td>
        </tr>
    </Table>
    <div class="flex flex-col md:flex-row md:justify-between items-start md:items-start gap-4">
        <div class="flex justify-start py-2 w-full md:w-full">
            <CommentBox ref="commentBoxRef" :object_id="props.purchase_order.id" :object_type="'purchase_order'" />
        </div>
        <div class="flex justify-start py-2 w-full md:w-full">
            <AttachmentBox :object_id="props.purchase_order.id" :object_type="'purchase_order'"/>
        </div>
        <div class="flex items-start justify-start md:justify-end pt-2 md:px-8 w-full md:w-auto">
            <h2 style="min-width: 200px;" :class="['font-semibold text-xl leading-tight', overBudget ? 'text-red-700' : 'text-gray-800']">
                Total: {{ $format.php(props.purchase_order.total) }} <span v-if="overBudget"><br/>OVERBUDGET</span>
            </h2>
        </div>
    </div>
</template>