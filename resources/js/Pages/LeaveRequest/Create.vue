<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

// In-house Components
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FormFooter from '@/Components/FormFooter.vue';
import Checkbox from '@/Components/Checkbox.vue';
import CommentBox from '@/Components/CommentBox.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';

const props = defineProps({
    form_input_groups: Array,
    submit_route: String,
    leave_types: Array,
    departments: Array,
    statuses: Array,
    defaultDepts: Array,
    initial_date: String, // Provided by the controller (defaults to today or calendar selection)
});

const emit = defineEmits(['close']);

// 1. Determine the day of the week (0 = Sunday, 6 = Saturday)
const day = props.initial_date ? new Date(props.initial_date).getDay() : null;

// 2. Define time strings based on the day
// We check for Saturday (6). Weekdays (1-5) get 07:30/16:30. 
// Sunday (0) defaults to weekday hours or you can adjust as needed.
const isSaturday = day === 6;
const startTime = isSaturday ? '07:00' : '07:30';
const endTime   = isSaturday ? '16:00' : '16:30';

const form = useForm({
    leave_type_id: '',
    department_id: props.defaultDepts?.[0] ?? '',
    start_date: props.initial_date ? `${props.initial_date}T${startTime}` : '',
    end_date: props.initial_date ? `${props.initial_date}T${endTime}` : '',
    reason: '',
});

const status = ref('');
const reqAttachments = ref(false);
const requestId = ref(null);
const attachmentCount = ref(0); // Track uploaded files

const submit = () => {
    // If we already have a requestId, the button should now "Finish" and close
    if (requestId.value && attachmentCount.value > 0 && reqAttachments.value === true) {
        emit('close');
        return;
    }

    if(!requestId.value)
    {
        const leave_type = props.leave_types.find(lt => lt.id === form.leave_type_id);
        reqAttachments.value = leave_type.requires_attachment;

        form.post(props.submit_route, {
            preserveScroll: true,
            preserveState: true,
            only: ['flash'],
            onSuccess: (page) => {
                // Check if the flash/props contain the new leave request ID
            
                const newId = page.props.flash?.id;
                
                if (newId && reqAttachments.value === true) {
                    requestId.value = newId;
                    status.value = "Leave request saved. Please upload required attachments to complete.";
                    router.reload({ 
                        only: ['leave_requests'], // Matches the key in your Index controller
                        preserveState: true,
                        preserveScroll: true,
                    });
                } else {
                    // If no ID is returned, assume no attachment is needed and close
                    emit('close');
                    router.reload({ 
                        only: ['leave_requests'],
                        preserveState: true,
                        preserveScroll: true,
                    });    
                }
            },
            onError: () => {
                status.value = `Please correct the errors and try again`;
            }
        });
    }
};

// Logic to handle the file upload completion
const handleAttachment = (attachments) => {
    attachmentCount.value = attachments.count;
};

const lastDates = ref({
    start_date: '',
    end_date: ''
});

const handleDateSnap = (fieldName) => {
    const currentValue = form[fieldName];
    if (!currentValue) return;

    // 1. Extract the current parts
    const [currentDate, currentTime] = currentValue.split('T');

    // 2. Check if the DATE part actually changed
    if (currentDate !== lastDates.value[fieldName]) {
        
        // The date is different, so the user likely just clicked a new day in the picker.
        // We now determine the "Smart Default" for this new day.
        const dateObj = new Date(currentDate + 'T00:00');
        const isSaturday = dateObj.getDay() === 6;

        let targetTime = '';
        if (fieldName === 'start_date') {
            targetTime = isSaturday ? '07:00' : '07:30';
        } else if (fieldName === 'end_date') {
            targetTime = isSaturday ? '16:00' : '16:30';
        }

        // 3. Update the form with the smart default
        form[fieldName] = `${currentDate}T${targetTime}`;

        // 4. Update our tracker so the NEXT hit (time change) doesn't trigger this
        lastDates.value[fieldName] = currentDate;
    } 
    // If currentDate === lastDates.value[fieldName], the user is just changing 
    // the TIME part on the same day, so we do nothing and let them keep their value.
};

</script>

<template>
    <Head title="Request Leave" />

    <div class="w-full max-w-2xl mx-auto animate-in fade-in zoom-in duration-200 text-left">
        <div class="py-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                <div class="flex justify-between items-center mb-6 border-b pb-4">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        New Leave Request
                    </h2>
                    <button @click="emit('close')" :disabled="requestId && attachmentCount === 0" class="text-gray-400 hover:text-gray-600 transition p-1 rounded-full hover:bg-gray-100">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form v-if="!requestId" @submit.prevent="submit" class="grid gap-6">
                    
                    <template v-for="group in form_input_groups" :key="`grp-${group.group_label}`">
                        <div :class="(group.style === 'framed' ? 'bg-gray-50 p-5 rounded-xl border border-gray-200 shadow-sm' : 'contents')">
                            <h3 class="text-xs font-bold text-gray-400 tracking-widest mb-4 uppercase">{{ group.group_label }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-4">
                                <div v-for="input in group.inputs" :key="input.name" :class="input.type === 'textarea' ? 'md:col-span-2' : ''">
                                    
                                    <InputLabel :for="input.name" :value="input.label" class="mb-1" />

                                    <template v-if="input.type === 'select'">
                                        <select 
                                            :id="input.name"
                                            v-model="form[input.name]"
                                            class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition"
                                            :required="input.required"
                                        >
                                            <option value="" disabled>Select {{ input.label }}</option>
                                            <template v-if="input.name === 'leave_type_id'">
                                                <option v-for="type in leave_types" :key="type.id" :value="type.id">{{ type.name }}</option>
                                            </template>
                                            <template v-if="input.name === 'department_id'">
                                                <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                                            </template>
                                        </select>
                                    </template>

                                    <template v-else-if="input.type === 'textarea'">
                                        <textarea 
                                            :id="input.name"
                                            v-model="form[input.name]"
                                            class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm transition"
                                            rows="3"
                                            :placeholder="input.placeholder"
                                            :required="input.required"
                                        ></textarea>
                                    </template>

                                    <template v-else-if="['text', 'date', 'datetime-local'].includes(input.type)">
                                        <TextInput 
                                            :id="input.name" 
                                            :type="input.type" 
                                            class="mt-1 block w-full" 
                                            v-model="form[input.name]" 
                                            :required="input.required"
                                            :placeholder="input.placeholder"
                                            :title="input.tooltip"
                                            @input="input.type === 'datetime-local' ? handleDateSnap(input.name) : null"
                                        />
                                    </template>

                                    <template v-else-if="input.type === 'checkbox'">
                                        <div class="flex items-center mt-2 h-10">
                                            <Checkbox :id="input.name" v-model:checked="form[input.name]" :label="input.label" />
                                        </div>
                                    </template>

                                    <InputError class="mt-2" :message="form.errors[input.name]" />
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <FormFooter 
                            :cancel_href="'#'" 
                            @cancel="emit('close')"
                            :processing="form.processing"
                            primary_label="Submit Request" 
                            :errors="form.errors" 
                            :status="status" 
                        />
                    </div>
                </form>

                <div v-else-if="requestId && reqAttachments === true" class="animate-in slide-in-from-right duration-300">
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg mb-6">
                        <p class="text-blue-800 text-sm">
                            <strong>Request #{{ requestId }} Created.</strong> Please upload supporting documents (e.g., Medical Certificate) to finalize your request.
                        </p>
                    </div>
                    <AttachmentBox :object_id="requestId" :object_type="'leave_request'" @handle-attachment="handleAttachment"/>
                    <CommentBox :object_id="requestId" :object_type="'leave_request'" />

                    <div class="mt-8 flex justify-end">
                        <button 
                            @click="submit"
                            :disabled="attachmentCount === 0"
                            :class="[
                                'px-6 py-2 rounded-lg font-bold transition',
                                attachmentCount > 0 
                                    ? 'bg-green-600 text-white hover:bg-green-700' 
                                    : 'bg-gray-200 text-gray-400 cursor-not-allowed'
                            ]"
                        >
                            Complete Submission
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>