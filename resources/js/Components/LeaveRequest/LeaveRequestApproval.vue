<script setup>
import { usePage, useForm } from '@inertiajs/vue3';
import { ref, onBeforeMount, computed } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextArea from '@/Components/TextArea.vue';
import { formatDateTZ } from '@/helpers/dates';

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
        onSuccess: () => {
            status.value = `Leave Request ${updStatus.name} successfully.`;
            setTimeout(() => status.value = '', 3000);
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
    <div class="bg-white shadow overflow-hidden sm:rounded-lg border border-gray-200">
        <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
            <p class="text-sm font-medium text-gray-700 uppercase tracking-wider">
                Leave Request Approval
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-white">
            <div>
                <h3 class="uppercase text-xs font-bold text-gray-500">Approver</h3>
                <p class="text-gray-900 font-medium">
                    {{ props.leave_request.approver?.full_name ?? 'Not Assigned' }}
                </p>
            </div>
            <div>
                <h3 class="uppercase text-xs font-bold text-gray-500">Status</h3>
                <p :class="[
                    'font-bold',
                    props.leave_request.status?.name === 'Approved' ? 'text-green-600' : 
                    props.leave_request.status?.name === 'Denied' ? 'text-red-600' : 'text-amber-600'
                ]">
                    {{ props.leave_request.status?.name }}
                </p>
            </div>
            <div>
                <h3 class="uppercase text-xs font-bold text-gray-500">Approved Date</h3>
                <p class="text-gray-900">
                    {{ props.leave_request.approved_date ? formatDateTZ(props.leave_request.approved_date) : '' }}
                </p>
            </div>
        </div>

        <div v-if="canApprove && allowEdit" class="p-4 border-t border-gray-100 bg-slate-50">
            <form @submit.prevent="submit">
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
        </div>
    </div>
</template>