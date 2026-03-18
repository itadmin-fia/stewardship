<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

// Components
import LeaveRequestApproval from '@/Components/LeaveRequest/LeaveRequestApproval.vue';
import CommentBox from '@/Components/CommentBox.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    leave_request: Object,
    form_input_groups: Array,
    statuses: Array,
});

const emit = defineEmits(['close']);
const commentBoxRef = ref(null);

/**
 * Helper to resolve nested data. 
 * We skip start_date and end_date here because we are handling them manually below.
 */
const getDisplayValue = (name) => {
    if (name === 'leave_type_id') return props.leave_request.leave_type?.name;
    if (name === 'department_id') return props.leave_request.department?.name;
    return props.leave_request[name] || 'N/A';
};

const statusUpdated = () => {
    if(commentBoxRef.value)
        commentBoxRef.value.refreshComments();
}
</script>

<template>
    <Head :title="`Leave Request #${leave_request.id}`" />

    <div class="w-full mx-auto animate-in fade-in zoom-in duration-200" style="max-width: 1020px;">
        <div class="py-4 px-2 sm:px-4">
            <div class="bg-white shadow-xl sm:rounded-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
                
                <div class="flex justify-between items-center px-6 py-4 border-b bg-white z-10">
                    <div>
                        <h2 class="font-semibold text-lg text-gray-800 leading-tight">
                            Leave Request #{{ leave_request.id }}
                        </h2>
                        <p class="text-[11px] text-gray-500 uppercase tracking-tight">
                            Submitted by {{ leave_request.requestor_full_name || leave_request.user?.full_name }}
                        </p>
                    </div>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition p-2 rounded-full hover:bg-gray-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 custom-scrollbar">
                    <div class="grid gap-4">
                        
                        <h3 class="text-[10px] font-bold text-primary-500 tracking-widest mb-1 uppercase">Timeframe</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <h4 class="uppercase text-xs font-bold text-primary-500 mb-0.5">Dates Requested</h4>
                                <p class="text-sm text-gray-900 font-medium">
                                    {{ props.leave_request.formatted_start_date }} — {{ props.leave_request.formatted_end_date }}
                                </p>
                            </div>
                            <div>
                                <h4 class="uppercase text-xs font-bold text-primary-500 mb-0.5">Days Requested</h4>
                                <p class="text-sm text-gray-900 font-medium">
                                    {{ props.leave_request.total_days }} {{ props.leave_request.total_days <= 1 ? 'Day' : 'Days' }}
                                </p>
                            </div>
                        </div>

                        <h3 class="text-[10px] font-bold text-primary-500 tracking-widest mb-1 uppercase">Request Details</h3>
                        <div class="flex flex-col md:flex-row md:items-center gap-4">
                            <div class="flex-1">
                                <h3 class="uppercase text-xs font-bold text-primary-500">Department</h3>
                                <p>{{ props.leave_request.department?.name }}</p>
                            </div>
                            <div class="flex-1">
                                <h3 class="uppercase text-xs font-bold text-primary-500">Leave Type</h3>
                                <p>{{ props.leave_request.leave_type?.name }}</p>
                            </div>
                            <div class="flex-1">
                                <h3 class="uppercase text-xs font-bold text-primary-500">Status</h3>
                                <span :class="[
                                    'inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase',
                                    props.leave_request.status?.name === 'Approved' ? 'bg-green-100 text-green-700' : 
                                    props.leave_request.status?.name === 'Denied' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700'
                                ]">
                                    {{ props.leave_request.status?.name }}
                                </span>
                            </div>
                        </div>

                        <div class="py-2">
                            <h3 class="uppercase text-xs font-bold text-primary-500">Reason</h3>
                            <p class="text-sm text-gray-900 leading-relaxed whitespace-pre-line">
                                {{ props.leave_request.reason || 'No reason provided.' }}
                            </p>
                        </div>

                        <div class="border-t pt-2">
                            <LeaveRequestApproval 
                                :leave_request="props.leave_request" 
                                :statuses="props.statuses" 
                                :allowEdit="true"
                                @statusUpdated="statusUpdated" 
                            />
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 border-t pt-4">
                            <div class="w-full">
                                <CommentBox ref="commentBoxRef" :object_id="props.leave_request.id" :object_type="'leave_request'" />
                            </div>
                            <div class="w-full">
                                <AttachmentBox :object_id="props.leave_request.id" :object_type="'leave_request'"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Optional: Taming the scrollbar for a cleaner look */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1;
}
</style>