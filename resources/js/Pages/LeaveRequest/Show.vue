<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { formatDateTZ } from '@/helpers/dates';

// Components
import LeaveRequestApproval from '@/Components/LeaveRequestApproval.vue'; // Adjust path as needed
import CommentBox from '@/Components/CommentBox.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    leave_request: Object,
    form_input_groups: Array,
    statuses: Array,
});

const emit = defineEmits(['close']);
const page = usePage();

/**
 * Helper to resolve nested data based on input names from Create.vue
 * This ensures if you change the field name in the group, it reflects here.
 */
const getDisplayValue = (name) => {
    if (name === 'leave_type_id') return props.leave_request.leave_type?.name;
    if (name === 'department_id') return props.leave_request.department?.name;
    if (name === 'start_date' || name === 'end_date') return formatDateTZ(props.leave_request[name]);
    return props.leave_request[name] || 'N/A';
};
</script>

<template>
    <Head :title="`Leave Request #${leave_request.id}`" />

    <div class="w-full max-w-4xl mx-auto animate-in fade-in zoom-in duration-200 text-left">
        <div class="py-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <div>
                        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                            Leave Request Details
                        </h2>
                        <p class="text-sm text-gray-500">Submitted by {{ leave_request.user?.full_name }}</p>
                    </div>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition p-1 rounded-full hover:bg-gray-100">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="grid gap-8">
                    <template v-for="group in form_input_groups" :key="`grp-${group.group_label}`">
                        <div :class="(group.style === 'framed' ? 'bg-gray-50 p-5 rounded-xl border border-gray-200 shadow-sm' : 'contents')">
                            <h3 class="text-xs font-bold text-primary-500 tracking-widest mb-4 uppercase">
                                {{ group.group_label }}
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-6">
                                <div v-for="input in group.inputs" :key="input.name" :class="input.type === 'textarea' ? 'md:col-span-2 lg:col-span-3' : ''">
                                    <h4 class="uppercase text-[10px] font-bold text-gray-400 mb-1">{{ input.label }}</h4>
                                    <p class="text-gray-900">
                                        {{ getDisplayValue(input.name) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="border-t pt-6">
                        <h3 class="text-xs font-bold text-primary-500 tracking-widest mb-4 uppercase">Status & Approval</h3>
                        <LeaveRequestApproval 
                            :leave_request="leave_request" 
                            :statuses="statuses" 
                            :allowEdit="true"
                            @statusUpdated="() => {}" 
                        />
                    </div>

                    <div class="flex flex-col md:flex-row md:justify-between items-start md:items-start gap-4">
                        <div class="flex justify-start py-2 w-full md:w-full">
                            <CommentBox ref="commentBoxRef" :object_id="props.leave_request.id" :object_type="'leave_request'" />
                        </div>
                        <div class="flex justify-start py-2 w-full md:w-full">
                            <AttachmentBox :object_id="props.leave_request.id" :object_type="'leave_request'"/>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-gray-100 flex justify-end">
                    <button 
                        @click="emit('close')"
                        class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold hover:bg-gray-200 transition"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>