<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

// Components
import CommentBox from '@/Components/CommentBox.vue';
import AttachmentBox from '@/Components/AttachmentBox.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import FormFooter from '@/Components/FormFooter.vue';

const props = defineProps({
    leave_request: Object,
    departments: Array,
    leave_types: Array,
    statuses: Array,
    submit_route: String,
});

const emit = defineEmits(['close']);

const form = useForm({
    department_id: props.leave_request.department_id,
    leave_type_id: props.leave_request.leave_type_id,
    start_date: props.leave_request.start_date_form,
    end_date: props.leave_request.end_date_form,
    reason: props.leave_request.reason,
    // status_id omitted as requested
});

const status = ref('');
const submit = () => {
    form.put(props.submit_route, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
            router.reload({ 
                only: ['leave_requests'],
                preserveState: true,
                preserveScroll: true,
            });            
        },
        onError: () => {
            status.value = `Please correct the errors and try again`;
        }
    });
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
    <Head :title="`Edit Leave Request #${leave_request.id}`" />

    <div class="w-full mx-auto animate-in fade-in zoom-in duration-200" style="max-width: 1300px;">
        <div class="py-4 px-2 sm:px-4">
            <form @submit.prevent="submit" class="bg-white shadow-xl sm:rounded-lg flex flex-col overflow-hidden" style="max-height: 90vh;">
                
                <div class="flex justify-between items-center px-6 py-4 border-b bg-white z-10">
                    <div>
                        <h2 class="font-semibold text-lg text-gray-800 leading-tight">
                            Edit Leave Request #{{ leave_request.id }}
                        </h2>
                        <p class="text-[11px] text-gray-500 uppercase tracking-tight">
                            Requester: {{ leave_request.user?.full_name }}
                        </p>
                    </div>
                    <button type="button" @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition p-2 rounded-full hover:bg-gray-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6 custom-scrollbar">
                    <div class="grid gap-6">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-lg border border-gray-100">
                            <div>
                                <h4 class="uppercase text-[10px] font-bold text-gray-400 mb-0.5">Current Status</h4>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold uppercase bg-amber-100 text-amber-700">
                                    {{ leave_request.status?.name }}
                                </span>
                            </div>
                            <div>
                                <h4 class="uppercase text-[10px] font-bold text-gray-400 mb-0.5">Assigned Approver</h4>
                                <p class="text-sm text-gray-600 font-medium">
                                    {{ leave_request.approver?.full_name || 'Not Assigned' }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <InputLabel for="start_date" value="Start Date & Time" />
                                <TextInput 
                                    id="start_date" 
                                    type="datetime-local" 
                                    class="mt-1 block w-full text-sm" 
                                    v-model="form.start_date" 
                                    required 
                                    @input="handleDateSnap('start_date')"
                                />
                                <InputError :message="form.errors.start_date" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="end_date" value="End Date & Time" />
                                <TextInput 
                                    id="end_date" 
                                    type="datetime-local" 
                                    class="mt-1 block w-full text-sm" 
                                    v-model="form.end_date" 
                                    required 
                                    @input="handleDateSnap('end_date')"
                                />
                                <InputError :message="form.errors.end_date" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <InputLabel for="department" value="Department" />
                                <select id="department" v-model="form.department_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm text-sm">
                                    <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                                </select>
                                <InputError :message="form.errors.department_id" class="mt-2" />
                            </div>
                            <div>
                                <InputLabel for="leave_type" value="Leave Type" />
                                <select id="leave_type" v-model="form.leave_type_id" class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm text-sm">
                                    <option v-for="type in leave_types" :key="type.id" :value="type.id">{{ type.name }}</option>
                                </select>
                                <InputError :message="form.errors.leave_type_id" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <InputLabel for="reason" value="Reason for Leave" />
                            <textarea 
                                id="reason" 
                                v-model="form.reason" 
                                rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-md shadow-sm text-sm"
                                placeholder="Provide details about your request..."
                            ></textarea>
                            <InputError :message="form.errors.reason" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 border-t pt-6">
                            <CommentBox :object_id="leave_request.id" :object_type="'leave_request'" />
                            <AttachmentBox :object_id="leave_request.id" :object_type="'leave_request'"/>
                        </div>
                    </div>
                        <FormFooter 
                        :cancel_href="'#'" 
                        @cancel="emit('close')"
                        :processing="form.processing"
                        primary_label="Update Request" 
                        :errors="form.errors" 
                        :status="status" 
                    />
                </div>                
            </form>
        </div>
    </div>
</template>

<style scoped>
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
</style>