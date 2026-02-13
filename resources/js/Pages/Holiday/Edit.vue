<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    holiday: Object,
    form_input_groups: Array, // Restored
    submit_route: String,
});

const emit = defineEmits(['close']);

const form = useForm({
    name: props.holiday.name,
    holiday_date: props.holiday.holiday_date,
    is_recurring: props.holiday.is_recurring,
});

const submit = () => {
    form.put(props.submit_route, {
        preserveScroll: true,
        onSuccess: () => emit('close'),
    });
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-6">
            <div class="flex justify-between items-start mb-6">
                <h3 class="text-xl font-bold text-gray-900">Edit Holiday</h3>
                <button @click="emit('close')" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Date (Locked)</label>
                    <div class="px-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-gray-400 italic">
                        {{ form.holiday_date }}
                    </div>
                </div>

                <div v-for="group in form_input_groups" :key="group.group_label">
                    <div v-for="input in group.inputs" :key="input.name">
                        <div v-if="input.name === 'name'">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ input.label }}</label>
                            <input 
                                v-model="form[input.name]" 
                                :type="input.type" 
                                :placeholder="input.placeholder"
                                class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                                :class="{'border-red-500': form.errors[input.name]}"
                            />
                            <div v-if="form.errors[input.name]" class="text-red-500 text-xs mt-1">{{ form.errors[input.name] }}</div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <input 
                        id="edit_recurring" 
                        type="checkbox" 
                        v-model="form.is_recurring" 
                        class="h-4 w-4 text-green-600 rounded border-gray-300" 
                    />
                    <label for="edit_recurring" class="ml-3 block text-sm text-gray-700 font-medium">
                        Recurring every year
                    </label>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button" @click="emit('close')" class="flex-1 py-2 text-sm text-gray-500 hover:bg-gray-50 rounded-lg transition border border-gray-200">
                        Cancel
                    </button>
                    <button 
                        type="submit" 
                        :disabled="form.processing" 
                        class="flex-1 py-2 bg-green-800 text-white rounded-lg font-bold hover:bg-green-700 transition"
                    >
                        {{ form.processing ? 'Saving...' : 'Update Holiday' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>