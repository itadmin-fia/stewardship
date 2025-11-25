<script setup>
import { usePage, useForm } from '@inertiajs/vue3';
import { ref, onBeforeMount } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import FormFooter from '@/Components/FormFooter.vue';
import TextArea from '@/Components/TextArea.vue';
import { formatDateTZ } from '@/helpers/dates';
import { forEach } from 'lodash';

const props = defineProps({
    purchase_order_approval: Object,
    statuses: Array,
    allowEdit: Boolean = false,
});

const page = usePage();

var deptApproval = false;
var businessApproval = false;
var approved_id = 0;
var denied_id = 0;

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
    fixStatuses();
    var updStatus = props.statuses.find(st => st.id === form.status_id);
    form.comment = '[' + updStatus.name + ' for ' + (businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name) +  ']: ' + form.comment;
    form.put(route('purchase_order_approval.update', form.id), {
        onSuccess: () => {
            updForm();
            status.value = `${page.props.auth.user.full_name} ${updStatus.name} for ${businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name} Purchase Order ${props.purchase_order_approval.purchase_order.description}`            
            setTimeout(() => status.value = '', 2000)
            fixStatuses();
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

const fixStatuses = () => {
    if(Array.isArray(props.statuses) === false)
    {
        const statuses = [];
        for(let i = 1; i <= Object.entries(props.statuses).length; i++)
        {
            statuses.push(props.statuses[i]);
        }
        props.statuses = statuses;
    }
    approved_id = props.statuses.find(st => st.name === "Approved").id;
    denied_id = props.statuses.find(st => st.name === "Denied").id;
}

onBeforeMount(() => {
    fixStatuses();
});
</script>

<template>                
    <div class="px-4 py-4 bg-gray-100">
        <p>
            Department Approval
        </p>
    </div>
    <div class="flex flex-col md:flex-row gap-4 py-4"> 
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
                {{ formatDateTZ(props.purchase_order_approval.date_department_approved) }}
            </p>
        </div>
    </div>  
    <form @submit.prevent="submit" v-if="deptApproval && allowEdit">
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
        <div class="flex flex-col md:flex-row gap-4">  
            <div class="flex-1"> 
                <InputError class="mt-2" :message="form.errors.comment" />
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing" type="submit" @click="form.status_id = approved_id"
                >Approve</button>       
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing" type="submit" @click="form.status_id = denied_id"
                >Deny</button>       
            </div>
        </div>
    </form>                              
    <div class="px-4 py-4 bg-gray-100">
        <p>
            Business Approval
        </p>
    </div>
    <div class="flex flex-col md:flex-row gap-4 py-4"> 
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
                {{ formatDateTZ(props.purchase_order_approval.date_business_approved) }}
            </p>
        </div>
    </div>
    <form @submit.prevent="submit" v-if="businessApproval && allowEdit">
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
            </div>     
        </div>
        <div class="flex flex-col md:flex-row gap-4">  
            <div class="flex-1"> 
                <InputError class="mt-2" :message="form.errors.comment" />
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing" type="submit" @click="form.status_id = approved_id"
                >Approve</button>       
            </div>
            <div class="flex justify-end">
                <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': form.processing }" :disabled="form.processing" type="submit" @click="form.status_id = denied_id"
                >Deny</button>       
            </div>
        </div>
    </form>        
</template>