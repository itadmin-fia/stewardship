<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, Link, usePage, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import FormFooter from '@/Components/FormFooter.vue';
import TextArea from '@/Components/TextArea.vue';
import CommentBox from '@/Components/CommentBox.vue';

const props = defineProps({
    purchase_order_approval: Object,
    statuses: Array,
    currentPage: String,
});

const page = usePage();

var deptApproval = false;
var businessApproval = false;

var form = useForm({
    id: props.purchase_order_approval.id,
    purchase_order_id: props.purchase_order_approval.purchase_order_id,
    update_type: businessApproval ? 1 : 0,
    comment: '',
    status_id: businessApproval ? props.purchase_order_approval.business_status_id : props.purchase_order_approval.department_status_id
});

function updForm() {
    deptApproval = props.purchase_order_approval.date_department_approved === null ? page.props.auth.user.admin ? true : props.purchase_order_approval.department_user_id === page.props.auth.user.id : false;
    businessApproval = (props.purchase_order_approval.date_department_approved !== null && props.purchase_order_approval.date_business_approved === null) ? page.props.auth.user.admin ? true : props.purchase_order_approval.business_user_id === page.props.auth.user.id : false;
    form.update_type = businessApproval ? 1 : 0;
    form.comment = '';
    form.status_id = businessApproval ? props.purchase_order_approval.business_status_id : props.purchase_order_approval.department_status_id;
};

updForm();

let status = ref('')
const submit = () => {
    var updStatus = props.statuses.find(st => st.id === form.status_id);
    form.comment = '[' + updStatus.name + ' for ' + (businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name) +  ']: ' + form.comment;
    form.put(route('purchase_order_approval.update', form.id), {
        onSuccess: () => {
            updForm();
            status.value = `${page.props.auth.user.full_name} ${updStatus.name} for ${businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name} Purchase Order ${props.purchase_order_approval.purchase_order.description}`            
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};


const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage})
    },
    {
        label: props.purchase_order_approval.purchase_order.description,
        href: route('purchase_order_approval.index', {'page': props.currentPage})
    }
]


</script>

<template>
    <Head title="Purchase Order Approval - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ props.purchase_order_approval.purchase_order.description }}
                <CommentBox :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['comments'] ?? 0" :object_id="props.purchase_order_approval.purchase_order_id" :object_type="'purchase_order'"></CommentBox>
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
                                {{ props.purchase_order_approval.purchase_order.description }}
                            </p>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4">                              
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Department</h3>
                                <p>
                                    <Link :href="route('department.show', props.purchase_order_approval.department?.id)">
                                        {{ props.purchase_order_approval.department.name }}
                                    </Link>
                                </p>
                            </div>                                         
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Date</h3>
                                <p>
                                    {{ props.purchase_order_approval.purchase_order.date }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Supplier</h3>
                                <p>
                                    {{ props.purchase_order_approval.purchase_order.supplier }}
                                </p>
                            </div>
                        </div>
                        <div class="flex flex-col md:flex-row gap-4"> 
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Date Required</h3>
                                <p>
                                    {{ props.purchase_order_approval.purchase_order.date_required }}
                                </p>
                            </div>                        
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Priority</h3>
                                <p>
                                    {{ props.purchase_order_approval.purchase_order.priority.name }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
                                <p>
                                    {{ props.purchase_order_approval.purchase_order.status.name }}
                                </p>
                            </div>
                        </div>
                        <div>
                            <Table  :loading="loading" :columns="5" :items_length="props.purchase_order_approval.purchase_order.details.length">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="" width="w-4">Qty</TH>
                                        <TH heading="" width="w-16">Item Description</TH>
                                        <TH heading="" width="w-6">Amount</TH>
                                        <TH heading="" width="w-14">Xero Account</TH>
                                        <TH heading="" width="w-10">Order Status</TH>
                                    </tr>
                                </template>

                                <tr class="border-b border-gray-200" v-for="order_detail in props.purchase_order_approval.purchase_order.details" :key="order_detail.id">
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
                        <div class="px-4 py-4 bg-gray-100">
                            <p>
                                Department Approval
                            </p>
                        </div>
                        <form @submit.prevent="submit" v-if="deptApproval">
                            <div class="flex flex-col md:flex-row gap-4" >                             
                                <div class="flex-1">
                                    <InputLabel for="status_id" value="Approval Status" />
                                    <select
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        :id="'status_id'" :name="'status_id'" v-model.number="form.status_id">
                                        <option value="0">- Select -</option>
                                        <template v-for="status in statuses">
                                            <option :value="status.id" v-if="status.name != 'Complete' || canComplete">{{
                                                status.name }}
                                            </option>
                                        </template>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.status_id" />
                                </div>                            
                            </div>
                            <div class="flex flex-col md:flex-row gap-4 py-2" >    
                                <div class="flex-1">
                                    <InputLabel for="comment" value="Comment" />
                                    <TextArea
                                        id="comment"
                                        name="comment"
                                        type="text"
                                        rows="3"
                                        class="mt-1 block w-full"
                                        v-model="form.comment"
                                        :readonly="form.processing"
                                    />  
                                    <InputError class="mt-2" :message="form.errors.comment" />
                                </div>     
                            </div>
                            <FormFooter :processing="form.processing" primary_label="Submit" :errors="form.errors" :status="status" :show_cancel="false" />
                        </form>
                        <div class="flex flex-col md:flex-row gap-4 py-4" v-else> 
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Approver</h3>
                                <p>
                                    {{ props.purchase_order_approval.department_user.full_name }}
                                </p>
                            </div>                        
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
                                <p>
                                    {{ props.purchase_order_approval.department_status.name }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Approval Date</h3>
                                <p>
                                    {{ props.purchase_order_approval.date_department_approved }}
                                </p>
                            </div>
                        </div>                        
                        <div class="px-4 py-4 bg-gray-100">
                            <p>
                                Business Approval
                            </p>
                        </div>
                        <form @submit.prevent="submit" v-if="businessApproval">
                            <div class="flex flex-col md:flex-row gap-4" >                             
                                <div class="flex-1">
                                    <InputLabel for="status_id" value="Approval Status" />
                                    <select
                                        class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm mt-1 block w-full"
                                        :id="'status_id'" :name="'status_id'" v-model.number="form.status_id">
                                        <option value="0">- Select -</option>
                                        <template v-for="status in statuses">
                                            <option :value="status.id" v-if="status.name != 'Complete' || canComplete">{{
                                                status.name }}
                                            </option>
                                        </template>
                                    </select>
                                    <InputError class="mt-2" :message="form.errors.status_id" />
                                </div>                            
                            </div>
                            <div class="flex flex-col md:flex-row gap-4 py-2" >    
                                <div class="flex-1">
                                    <InputLabel for="comment" value="Comment" />
                                    <TextArea
                                        id="comment"
                                        name="comment"
                                        type="text"
                                        rows="3"
                                        class="mt-1 block w-full"
                                        v-model="form.comment"
                                        :readonly="form.processing"
                                    />  
                                    <InputError class="mt-2" :message="form.errors.comment" />
                                </div>     
                            </div>
                            <FormFooter :processing="form.processing" primary_label="Submit" :errors="form.errors" :status="status" :show_cancel="false" />
                        </form>
                        <div class="flex flex-col md:flex-row gap-4 py-4" v-else> 
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Approver</h3>
                                <p>
                                    {{ props.purchase_order_approval.business_user.full_name }}
                                </p>
                            </div>                        
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
                                <p>
                                    {{ props.purchase_order_approval.business_status.name }}
                                </p>
                            </div>
                            <div class="flex-1"> 
                                <h3 class="uppercase text-xs font-bold text-primary-500">Approval Date</h3>
                                <p>
                                    {{ props.purchase_order_approval.date_business_approved }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
