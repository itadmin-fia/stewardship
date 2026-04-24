<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ref, onBeforeMount } from 'vue';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { PlusIcon } from '@heroicons/vue/24/outline';
import { TrashIcon } from '@heroicons/vue/24/outline';
import PurchaseOrderApproval from '@/Components/PurchaseOrder/PurchaseOrderApproval.vue';
import XeroAccountSummary from '@/Components/PurchaseOrder/XeroAccountSummary.vue';
import CommentBox from '@/Components/CommentBox.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    purchase_order: Object,
    departments: Array,
    priorities: Array,
    statuses: Array,
    accounts: Array,
    suppliers: Array,
    currentPage: String,
    approved: String,
    complete: String,
});

console.log(props.suppliers);

const page = usePage();

function get_date(date){
   var conv = new Date(date);
   var d = (conv.getDate() < 10 ? '0' : '' )+ conv.getDate();
   var m = ((conv.getMonth() + 1) < 10 ? '0' :'') + (conv.getMonth() + 1);
   var y = conv.getFullYear();
   var x = String(y+"-"+m+"-"+d); 
   return x;
}

const approval = props.statuses.find(o => o.name === "Awaiting Approval");

var form = useForm({
    id: props.purchase_order.id,
    department_id: props.purchase_order.department_id,
    description: props.purchase_order.description,
    date: get_date(props.purchase_order.date),
    date_required: get_date(props.purchase_order.date_required),
    xero_contact_id: props.purchase_order.xero_contact_id,
    priority_id: props.purchase_order.priority_id,
    status_id: props.purchase_order.status_id,
    total: props.purchase_order.total,
    details: props.purchase_order.details
});

const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage, 'approved': props.approved, 'complete': props.complete})
    },
    {
        label: props.purchase_order.description,
        href: route('purchase_order.show', props.purchase_order.id)
    },
    {
        label: 'Edit',
        href: ''
    }
]

let status = ref('')

const canEdit = page.props.auth.user.admin ? true : page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0 >= 2;
const canComplete = page.props.auth.user.admin ? true : page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0 >= 5;

const submit = () => {
    var $submit = [];
    var $total = 0.00;
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].price > 0 && form.details[i].item_description != '' && form.details[i].xero_account_id > 0 && form.details[i].qty > 0)
        {
            $submit.push(form.details[i]);
            $total = $total + Number(form.details[i].amount);
        }
    }
    if($submit.length > 0)
    {
        form.details = $submit;
        form.total = $total;
        form.put(route('purchase_order.update', form.id), {
            onSuccess: () => {
                status.value = `Purchase Order ${form.description} for ${props.purchase_order.department.name} successfully updated`            
                setTimeout(() => status.value = '', 2000)
            },
            onError: () => {
                status.value = `Please correct the errors and try again`
            }
        });
    }
    else
    {
        form.errors.no_details = "At least 1 item must have a valid Price, Qty, Description and Xero Account to proceed."
        status.value = `Please correct the errors and try again`
    }
};

const addDetail = (event) =>
{
    if(event)
        event.preventDefault();
    var cnt = form.details.length+1;
    form.details.push({id: (cnt * -1), item_description: '', qty: 1, price: 0.00, xero_account_id: null, status_id: approval.id, amount: 0.00}); 
}

const removeDetail = (detail_id, event) =>
{
    event.preventDefault();
    var $detail = form.details.find(d => d.id === detail_id);
    form.total = form.total - $detail.amount;
    form.details = form.details.filter(p => p.id !== detail_id);
    
    var $cnt = 0;
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].id < 0)
        {
            form.details[i].id = ($cnt+1) * -1;
            $cnt++;
        }            
    }
}

const triggerDetail = (detail, account_id) => {
    // 1. Create a "mock" event object to satisfy event.target.value
    const mockEvent = {
        target: {
            value: account_id,
            setCustomValidity: (msg) => {
                console.log(msg);
            }
        }
    };

    // 2. Call your existing updateDetail with the mocked event
    updateDetail(detail, 'Account', mockEvent);
};

const updateDetail = (detail, label, event) =>
{
    if(event.target.value == 0)
        event.target.setCustomValidity(label + ' must be greater than 0.');
    else
    {
        event.target.setCustomValidity('');
        var $total = form.total - detail.amount;
        detail.amount = detail.qty * detail.price;
        form.total = $total + detail.amount;
        detail.xero_account = props.accounts.find(a=> detail.xero_account_id == a.id);
        detail.account_total = accountTotals.value[detail.xero_account_id] ?? 0;
    }
}

const getPendingBudget = (detail_id, account_id) =>{
    var $pending = 0;
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].id != detail_id && form.details[i].xero_account_id == account_id && form.details[i].amount !== undefined)
        {
            $pending += Number(form.details[i].amount);
        }
    }
    return $pending;
}

const overBudget = ref(false);
const handleBudgetCheck = (event) => {
  // 1. event.source is the 'trigger' div/ref from the component
  var $det = form.details.find(d => d.id == event.detail_id)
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
    for(let i = 0; i < form.details.length; i++)
    {
        if(form.details[i].over_budget)
        {
            overBudget.value = true;
            break;
        }
    }
  }
};

const accountTotals = ref([]);
const setAccountTotals = () => {
    var $budgets = [];
    for(let i = 0; i < form.details.length; i++)
    {
        if($budgets[form.details[i].xero_account_id] === undefined)
            $budgets[form.details[i].xero_account_id] = 0;

        $budgets[form.details[i].xero_account_id] += Number(form.details[i].amount);
    }
    for(let i = 0; i < form.details.length; i++)
    {
        form.details[i].account_total = $budgets[form.details[i].xero_account_id];
    }
    return $budgets;
}

onBeforeMount(() => {
    accountTotals.value = setAccountTotals();
    if(form.details.length < 3)
    {
        var cnt = 3 - form.details.length;
        for(let i = 0; i < cnt; i++)
        {
            addDetail(null);
        }
    }
    filter_accounts();
});

const rAccounts = ref([]);

const filter_accounts = ($reset = false) =>
{
    rAccounts.value = props.accounts.filter(a => a.department_id === form.department_id);
    if($reset === true)
    {
        for(let i = 0; i < form.details.length; i++)
        {
            form.details[i].xero_account_id = null;    
        }
    }
}

</script>

<template>

    <Head title="Purchase Order - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Edit Purchase Order
            </h2>            
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <form @submit.prevent="submit" class="grid gap-4">
                            <div>
                                <InputLabel for="description" value="Order Description" />

                                <TextInput id="description" name="description" type="text" class="mt-1 block w-full"
                                    v-model="form.description" required autofocus maxlength="50" />

                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <InputLabel for="department_id" value="Department" />
                                    <select
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        name="department_id" id="department_id" v-model.number="form.department_id" v-on:change="filter_accounts(true)" required>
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
                                        name="date" id="date" v-model="form.date" readonly />
                                    <InputError class="mt-2" :message="form.errors.date" />
                                </div>                                
                                <div class="flex-1">
                                    <InputLabel for="xero_contact_id" value="Supplier (Leave blank if unknown)" />

                                    <VueSelect
                                        class="style-chooser border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        name="xero_contact_id" id="xero_contact_id" v-model="form.xero_contact_id"
                                        :options="props.suppliers"
                                        :reduce="contact => contact.contact_id"
                                        :get-option-key="contact => contact.contact_id"
                                        label="name"
                                        placeholder="Type to search Suppliers...">
                                    </VueSelect>

                                    <InputError class="mt-2" :message="form.errors.xero_contact_id" />
                                </div>
                            </div>   
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">
                                    <InputLabel for="date_required" value="Date Required" />
                                    <input type="date"
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        name="date_required" id="date_required" v-model="form.date_required" />
                                    <InputError class="mt-2" :message="form.errors.date_required" />
                                </div>
                                <div class="flex-1">
                                    <InputLabel for="priority_id" value="Priority" />
                                    <select
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        :id="'priority_id'" :name="'priority_id'" v-model.number="form.priority_id">
                                        <option value="0">- Select -</option>
                                        <option :value="priority.id" v-for="priority in priorities">{{
                                            priority.name }}
                                        </option>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.priority_id" />
                                </div>
                                <div class="flex-1">
                                    <InputLabel for="status_id" value="Overall Status" />
                                    <select :disabled=!canEdit 
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        :id="'status_id'" :name="'status_id'" v-model.number="form.status_id">
                                        <option value="0">- Select -</option>
                                        <template v-for="status in statuses">
                                            <option :value="status.id" v-if="(status.name != 'Complete' || canComplete) && status.name != 'Approved' && status.name != 'Denied'">{{
                                                status.name }}
                                            </option>
                                        </template>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.status_id" />
                                </div>
                            </div>
                            
                            <Table  :loading="loading" :columns="6" :items_length="form.details.length" :min_width="1200" :overflow="''">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="" width="w-16">Item Description</TH>
                                        <TH heading="" width="w-4">Qty</TH>                                        
                                        <TH heading="" width="w-6">Unit Price</TH>
                                        <TH heading="" width="w-14">Account</TH>
                                        <TH heading="" width="w-10">Order Status</TH>
                                        <TH heading="" width="w-6">Amount</TH>
                                        <TH heading="" width="w-4" class="text-right">
                                            <button id="btn_add_detail" @click.prevent="addDetail($event)" class="inline-flex items-center px-4 py-2 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canEdit">
                                                <PlusIcon class="h-5 w-5 text-white"/>
                                            </button>
                                        </TH>
                                    </tr>
                                </template>

                                <tr class="border-b border-gray-200" v-for="order_detail in form.details" :key="order_detail.id">
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_item_description'" :name="order_detail.id + '_item_description'" type="text" class="mt-1 block w-full"
                                            v-model="order_detail.item_description" maxlength="50" />

                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td> 
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_qty'" :name="order_detail.id + '_qty'" type="number" step="1" class="mt-1 block w-full"
                                            v-model="order_detail.qty" v-on:change="updateDetail(order_detail, 'Qty', $event)" />
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>                                                                 
                                    <td class="p-2 text-left">
                                        <TextInput :id="order_detail.id + '_price'" :name="order_detail.id + '_price'" type="number" step="1" class="mt-1 block w-full"
                                            v-model="order_detail.price" v-on:change="updateDetail(order_detail, 'Unit Price', $event)" />
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left">
                                        <VueSelect
                                            :options="rAccounts"
                                            :reduce="account => account.id"
                                            :get-option-key="account => account.id"
                                            label="name"
                                            v-model="order_detail.xero_account_id"
                                            @option:selected="triggerDetail(order_detail, $event)"
                                            :id="order_detail.id + '_xero_account'"
                                            :name="order_detail.id + '_xero_account_id'"
                                            class="style-chooser border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            placeholder="- Select -"
                                        /> 

                                        <InputError class="mt-2" :message="form.errors.details" /></td>
                                    <td class="p-2 text-left">
                                        <select :disabled=!canEdit 
                                            class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                            :id="order_detail.id + '_status'" :name="order_detail.id + '_status_id'" v-model.number="order_detail.status_id">
                                            <option value="0">- Select -</option>
                                            <template v-for="status in statuses">
                                                <option :value="status.id" v-if="(status.name != 'Complete' || canComplete) && status.name != 'Approved' && status.name != 'Denied'">{{
                                                    status.name }}
                                                </option>
                                            </template>
                                        </select>
                                        <InputError class="mt-2" :message="form.errors.details" />
                                    </td>
                                    <td class="p-2 text-left">
                                        <p>
                                            <XeroAccountSummary @budget_check="handleBudgetCheck" :detail_id="order_detail.id" :xero_account="order_detail.xero_account" :amount="order_detail.amount" :pending="getPendingBudget(order_detail.id, order_detail.xero_account_id)" :account_total="order_detail.account_total"></XeroAccountSummary>
                                        </p>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <button :id="order_detail.id + '_btn_remove_detail'" :name="order_detail.id + '_btn_remove_detail'" @click.prevent="removeDetail(order_detail.id, $event)" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canEdit">
                                            <TrashIcon class="h-4 w-4 text-white"/>
                                        </button>
                                    </td>
                                </tr>
                            </Table>
                            <div class="flex flex-col md:flex-row md:justify-between items-start md:items-start gap-4">  
                                <div class="flex justify-start py-2 w-full md:w-full">
                                    <CommentBox :object_id="props.purchase_order.id" :object_type="'purchase_order'" />
                                </div>
                                <div class="flex justify-start py-2 w-full md:w-full">
                                    <AttachmentBox :object_id="props.purchase_order.id" :object_type="'purchase_order'"/>
                                </div>
                                <div class="flex items-start justify-start md:justify-end pt-2 md:px-8 w-full md:w-auto">
                                    <h2 style="min-width: 200px;" :class="['font-semibold text-xl leading-tight', overBudget ? 'text-red-700' : 'text-gray-800']">
                                        Total: {{ $format.php(form.total) }} <span v-if="overBudget"><br/>OVERBUDGET</span>
                                    </h2>
                                </div>
                            </div>

                            <FormFooter :cancel_href="route('purchase_order.index', {'page': props.currentPage})" :processing="form.processing"
                                primary_label="Update" :errors="form.errors" :status="status" />
                        </form>                        
                        <PurchaseOrderApproval v-if="props.purchase_order.approval" :purchase_order_approval="props.purchase_order.approval" :statuses="props.statuses"></PurchaseOrderApproval>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
