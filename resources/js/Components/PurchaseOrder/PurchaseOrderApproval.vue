<script setup>
import { usePage, useForm } from '@inertiajs/vue3';
import { ref, onBeforeMount } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextArea from '@/Components/TextArea.vue';
import { formatDateTZ } from '@/helpers/dates';
import { DocumentCheckIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    purchase_order_approval: Object,
    statuses: Array,
    allowEdit: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['statusUpdated']);

const page = usePage();

var deptApproval = false;
var businessApproval = false;
var approved_id = 0;
var denied_id = 0;
const canOverride = page.props.auth.user.admin;

var form = useForm({
    id: props.purchase_order_approval.id,
    purchase_order_id: props.purchase_order_approval.purchase_order_id,
    update_type: 0,
    comment: '',
    status_id: props.purchase_order_approval.department_status_id
});

function updForm() {
    deptApproval = props.purchase_order_approval.date_department_approved === null ? canOverride ? true : props.purchase_order_approval.department_user_id === page.props.auth.user.id : false;
    businessApproval = (props.purchase_order_approval.date_department_approved !== null && props.purchase_order_approval.date_business_approved === null) ? canOverride ? true : props.purchase_order_approval.business_user_id === page.props.auth.user.id : false;
    form.update_type = businessApproval ? 1 : 0;
    form.comment = '';
    form.status_id = businessApproval ? props.purchase_order_approval.business_status_id : props.purchase_order_approval.department_status_id;
};

updForm();

let status = ref('')
const submit = () => {
    fixStatuses();
    var updStatus = props.statuses.find(st => st.id === form.status_id);
    var append = !form.comment.startsWith('[' + updStatus.name) ? '[' + updStatus.name + ' for ' + (businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name) +  ']: ' : '';
    form.comment = append + form.comment;
    form.put(route('purchase_order_approval.update', form.id), {
        onSuccess: () => {
            updForm();
            status.value = `${page.props.auth.user.full_name} ${updStatus.name} for ${businessApproval ? props.purchase_order_approval.business_user.full_name : props.purchase_order_approval.department_user.full_name} Purchase Order ${props.purchase_order_approval.purchase_order.description}`            
            setTimeout(() => status.value = '', 2000)
            fixStatuses();
            emit('statusUpdated');
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

const fixStatuses = () => {
    if(props.purchase_order_approval.approved === 0)
    {
        approved_id = props.statuses.find(st => st.name === "Approved").id;
        denied_id = props.statuses.find(st => st.name === "Denied").id;
    }
}

onBeforeMount(() => {
    fixStatuses();
});
</script>

<template>    
    <div class="inline-flex text-primary-500">
        <div class="px-2 flex"><DocumentCheckIcon class="h-5 w-5"/></div>
        <h3 class="font-bold flex">Department Approval</h3>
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
            <div class="flex items-center justify-center gap-2">
                <button 
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing" 
                    type="submit" 
                    @click="form.status_id = approved_id"
                >
                    Approve
                </button>       

                <button 
                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing" 
                    type="submit" 
                    @click="form.status_id = denied_id"
                >
                    Deny
                </button>    
            </div>
        </div>
    </form>        
    <div class="inline-flex text-primary-500">
        <div class="px-2 flex"><DocumentCheckIcon class="h-5 w-5"/></div>
        <h3 class="font-bold flex">Business Approval</h3>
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
            <div class="flex items-center justify-center gap-2">
                <button 
                    class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing" 
                    type="submit" 
                    @click="form.status_id = approved_id"
                >
                    Approve
                </button>       

                <button 
                    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing" 
                    type="submit" 
                    @click="form.status_id = denied_id"
                >
                    Deny
                </button>    
            </div>
        </div>
    </form>   
    <div v-if="status" class="font-medium text-sm text-red-600">
        {{ status }}
        <ul class="list-disc list-inside" v-if="errors && Object.keys(errors)">
            <li v-for="error in Object.entries(errors).filter(error => error)"><a :href="`#${error[0]}`">{{ error[1] }}</a></li>
        </ul>
    </div>     
</template>