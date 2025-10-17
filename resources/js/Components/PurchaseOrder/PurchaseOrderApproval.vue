<script setup>
import { usePage, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import FormFooter from '@/Components/FormFooter.vue';
import TextArea from '@/Components/TextArea.vue';
import { forEach } from 'lodash';

const props = defineProps({
    purchase_order_approval: Object,
    statuses: Array,
    allowEdit: Boolean = false,
});

debugger;
const page = usePage();
const statuses = [];
for(let i = 1; i <= Object.entries(props.statuses).length; i++)
{
    statuses.push(props.statuses[i]);
}
props.statuses = statuses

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
    debugger;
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
                {{ props.purchase_order_approval.date_department_approved }}
            </p>
        </div>
    </div>  
    <form @submit.prevent="submit" v-if="deptApproval && allowEdit">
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
                {{ props.purchase_order_approval.date_business_approved }}
            </p>
        </div>
    </div>
    <form @submit.prevent="submit" v-if="businessApproval && allowEdit">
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
</template>