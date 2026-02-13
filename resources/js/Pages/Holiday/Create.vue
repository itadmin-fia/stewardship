<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    form_input_groups: Array,
    initial_date: String,
    submit_route: String,
});

const emit = defineEmits(['close']);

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
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Add Holiday</h3>
                    <p class="text-xs text-gray-500">Assigning for {{ form.holiday_date }}</p>
                </div>
                <button @click="emit('close')" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Holiday Name</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        placeholder="e.g. Christmas Day"
                        class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                        :class="{'border-red-500': form.errors.name}"
                        autofocus
                    />
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                </div>

                <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <input id="recurring" type="checkbox" v-model="form.is_recurring" class="h-4 w-4 text-green-600 rounded" />
                    <label for="recurring" class="ml-3 block text-sm text-gray-700">Recurring Annual Holiday</label>
                </div>

                <div class="mt-6 flex gap-3">
                    <button type="button" @click="emit('close')" class="flex-1 px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                        Cancel
                    </button>
                    <button type="submit" :disabled="form.processing" class="flex-1 px-4 py-2 text-sm font-medium text-white bg-green-800 rounded-lg hover:bg-green-700 transition">
                        {{ form.processing ? 'Saving...' : 'Add Holiday' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>