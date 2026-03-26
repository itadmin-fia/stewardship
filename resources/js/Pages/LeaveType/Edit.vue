<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// In-house Components
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FormFooter from '@/Components/FormFooter.vue';
import Checkbox from '@/Components/Checkbox.vue';

const props = defineProps({
    leave_type: Object,
    form_input_groups: Array,
    submit_route: String,
});

const emit = defineEmits(['close']);

// Form initialization hydrated with existing record data
const form = useForm({
    name: props.leave_type.name,
    requires_attachment: props.leave_type.requires_attachment,
    is_paid: props.leave_type.is_paid,
    allow_negative_balance: props.leave_type.allow_negative_balance,
    color: props.leave_type.color,
});

let status = ref('')

const submit = () => {
    // Standard patch for update operations
    form.put(props.submit_route, {
        preserveScroll: true,
        onSuccess: () => {
            emit('close');
        },
        onError: () => {
            status.value = `Please correct the errors and try again`;
        }
    });
};
</script>

<template>
    <Head :title="`Edit ${leave_type.name}`" />

    <div class="w-full max-w-md mx-auto animate-in fade-in zoom-in duration-200">
       
        <div class="py-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Edit Leave Type: {{ leave_type.name }}
                    </h2>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="grid gap-4">
                    
                    <template v-for="group in form_input_groups" :key="`grp-${group.group_label}`" class="contents">
                        <div :class="(group.style === 'framed' ? 'bg-gray-50 p-4 rounded-lg border border-gray-100' : '')">
                            <h3 class="text-xs font-bold text-gray-500 tracking-widest mb-4">{{ group.group_label }}</h3>
                            <div class="grid gap-4">
                                <div v-for="input in group.inputs" :key="input.name">
                                    <div v-if="input.type === 'date' || input.type === 'text'">
                                        <InputLabel :for="input.name" :value="input.label"/>
                                        <TextInput 
                                            :aria-label="input.tooltip"
                                            :title="input.tooltip"
                                            :id="input.name" 
                                            :type="input.type" 
                                            :placeholder="input.placeholder"
                                            class="mt-1 block w-full" 
                                            v-model="form[input.name]" 
                                            :required="input.required"
                                        />
                                        <InputError class="mt-2" :message="form.errors[input.name]" />
                                    </div>
                                    <div v-if="input.type === 'checkbox'" class="flex items-center">
                                        <Checkbox 
                                        	:aria-label="input.tooltip"
	                                        :title="input.tooltip"
                                            :id="input.name" 
                                            v-model:checked="form[input.name]" 
                                            :label="input.label"/>
                                    </div>
                                    <div v-if="input.type === 'color'">
                                        <InputLabel :for="input.name" :value="input.label"/>
                                        <input                                        
                                            :aria-label="input.tooltip"
                                            :title="input.tooltip"
                                            :id="input.name" 
                                            :type="input.type" 
                                            type="color" 
                                            v-model="form[input.name]" 
                                            :required="input.required"
                                        />
                                        <InputError class="mt-2" :message="form.errors[input.name]" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <FormFooter 
                        :cancel_href="'#'" 
                        @cancel="emit('close')"
                        :processing="form.processing"
                        primary_label="Update Leave Type" 
                        :errors="form.errors" 
                        :status="status" 
                    />
                </form>
            </div>
        </div>
    </div>
</template>