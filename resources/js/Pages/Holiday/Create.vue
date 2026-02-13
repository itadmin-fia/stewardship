<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    form_input_groups: Array,
    form_data: Object, // Contains initial_date
    submit_route: String,
    cancel_route: String,
});

const form = useForm({
    name: '',
    holiday_date: props.form_data.initial_date,
    is_recurring: false,
});

const submit = () => {
    form.post(props.submit_route, {
        onSuccess: () => closeModal(),
    });
};

// Logic to close the modal (assuming a standard Inertia modal wrapper or listener)
const closeModal = () => {
    window.history.back(); // Or use a specific modal closing event
};
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-1">Add New Holiday</h3>
                <p class="text-sm text-gray-500 mb-6">Create a public holiday for the system.</p>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Date</label>
                        <input 
                            type="text" 
                            :value="form.holiday_date" 
                            disabled 
                            class="w-full bg-gray-100 border-gray-300 text-gray-500 rounded-lg cursor-not-allowed italic"
                        />
                        <p class="mt-1 text-[10px] text-gray-400">To change the date, cancel and select a different day on the calendar.</p>
                    </div>

                    <div v-for="group in form_input_groups" :key="group.group_label">
                        <div v-for="input in group.inputs.filter(i => i.name === 'name')" :key="input.name">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ input.label }}</label>
                            <input 
                                v-model="form.name" 
                                type="text" 
                                :placeholder="input.placeholder"
                                class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                                :class="{'border-red-500': form.errors.name}"
                            />
                            <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                        </div>
                    </div>

                    <div class="flex items-center p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <input 
                            id="recurring" 
                            type="checkbox" 
                            v-model="form.is_recurring"
                            class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                        />
                        <label for="recurring" class="ml-3 block text-sm text-gray-700 font-medium">
                            Recurring Annual Holiday
                        </label>
                    </div>

                    <div class="mt-8 flex gap-3">
                        <button 
                            type="button" 
                            @click="closeModal" 
                            class="flex-1 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="flex-1 px-4 py-2 text-sm font-medium text-white bg-green-800 rounded-lg hover:bg-green-700 disabled:opacity-50 transition"
                        >
                            {{ form.processing ? 'Saving...' : 'Add Holiday' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>