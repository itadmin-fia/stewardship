<script setup>
import { usePage, useForm } from '@inertiajs/vue3';
import { ref, onBeforeMount, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextArea from '@/Components/TextArea.vue';
import { formatDateTZ } from '@/helpers/dates';
import { DocumentCheckIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    leave_request: Object, // Replaces purchase_order_approval
    statuses: Array,
    allowEdit: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['statusUpdated']);
const page = usePage();

let approved_id = 0;
let denied_id = 0;
const status = ref('');

// Determine if the current user has authority to approve
const canApprove = computed(() => {
    const isAdmin = page.props.auth.user.admin;
    const isAssignedApprover = props.leave_request.approver_id === page.props.auth.user.id;
    const isAlreadyProcessed = props.leave_request.approved_date !== null;

    return (isAdmin || isAssignedApprover) && !isAlreadyProcessed;
});

const form = useForm({
    id: props.leave_request.id,
    comment: '',
    status_id: props.leave_request.status_id
});

const fixStatuses = () => {
    const appStatus = props.statuses.find(st => st.name === "Approved");
    const denStatus = props.statuses.find(st => st.name === "Denied");
    if (appStatus) approved_id = appStatus.id;
    if (denStatus) denied_id = denStatus.id;
};

const submit = () => {
    const updStatus = props.statuses.find(st => st.id === form.status_id);
    
    // Auto-prefix comment with [Status for Approver Name]
    const prefix = `[${updStatus.name} by ${page.props.auth.user.full_name}]: `;
    if (!form.comment.startsWith(prefix)) {
        form.comment = prefix + form.comment;
    }

    form.put(route('leave_request.update', form.id), {
        preserveScroll: true,
        preserveState: true,
        only: ['flash'],
        onSuccess: () => {
            form.comment = '';
            status.value = '';
            emit('statusUpdated');
        },
        onError: () => {
            status.value = `Error updating request. Please try again.`;
        }
    });
};

onBeforeMount(() => {
    fixStatuses();
});
</script>

<template>
    <div class="inline-flex text-primary-500">
        <div class="px-2 flex"><DocumentCheckIcon class="h-5 w-5"/></div>
        <h3 class="font-bold flex">Leave Approval</h3>
    </div>
    <div class="flex flex-col md:flex-row gap-4 py-4"> 
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Approver</h3>
            <p>
                {{ props.leave_request.approver.full_name }}
            </p>
        </div>                        
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
            <p>
                {{ props.leave_request.status.name }}
            </p>
        </div>
        <div class="flex-1"> 
            <h3 class="uppercase text-xs font-bold text-primary-500">Approval Date</h3>
            <p>
                {{ formatDateTZ(props.leave_request.approved_date) }}
            </p>
        </div>
    </div>  

    <form @submit.prevent="submit" v-if="canApprove && allowEdit">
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