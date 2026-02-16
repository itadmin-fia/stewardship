<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

// In-house Components
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import FormFooter from '@/Components/FormFooter.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';

const props = defineProps({
    form_input_groups: Array,
    initial_date: String, 
    submit_route: String,
});

const emit = defineEmits(['close']);

// Form initialization
const form = useForm({
    name: '',
    holiday_date: props.initial_date,
    is_recurring: false,
});

const submit = () => {
    form.post(props.submit_route, {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <Head title="Add Holiday" />

    <div class="w-full max-w-2xl mx-auto animate-in fade-in zoom-in duration-200">
       
        <div class="py-4">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Add New Holiday
                    </h2>
                    <button @click="emit('close')" class="text-gray-400 hover:text-gray-600 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="grid gap-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <InputLabel for="holiday_date" value="Holiday Date" />
                            <TextInput 
                                id="holiday_date" 
                                type="date" 
                                class="mt-1 block w-full" 
                                v-model="form.holiday_date" 
                                required
                            />
                            <InputError class="mt-2" :message="form.errors.holiday_date" />
                        </div>

                        <div class="flex items-end pb-2">
                            <div class="flex items-center">
                                <input 
                                    id="is_recurring" 
                                    type="checkbox" 
                                    v-model="form.is_recurring" 
                                    class="rounded border-gray-300 text-secondary-600 shadow-sm focus:ring-secondary-500 h-5 w-5"
                                />
                                <InputLabel for="is_recurring" value="Recurring Annual Holiday" class="ml-3" />
                            </div>
                        </div>
                    </div>

                    <div v-for="group in form_input_groups" :key="group.group_label">
                        <div v-for="input in group.inputs" :key="input.name">
                            <div v-if="input.name === 'name'">
                                <InputLabel :for="input.name" :value="input.label" />
                                <TextInput 
                                    :id="input.name" 
                                    type="text" 
                                    placeholder="e.g. Good Friday"
                                    class="mt-1 block w-full" 
                                    v-model="form[input.name]" 
                                    :required="input.required"
                                    autofocus 
                                />
                                <InputError class="mt-2" :message="form.errors[input.name]" />
                            </div>
                        </div>
                    </div>

                    <FormFooter 
                        :cancel_href="null" 
                        @cancel="emit('close')"
                        :processing="form.processing"
                        primary_label="Create Holiday" 
                        :errors="form.errors" 
                    />
                </form>
            </div>
        </div>
    </div>
</template>