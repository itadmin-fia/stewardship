<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    item: Object, // The existing Holiday record
    form_input_groups: Array,
    submit_route: String,
    cancel_route: String,
});

const form = useForm({
    name: props.item.name,
    holiday_date: props.item.holiday_date,
    is_recurring: props.item.is_recurring,
});

const submit = () => {
    form.put(props.submit_route, {
        onSuccess: () => closeModal(),
    });
};

const closeModal = () => window.history.back();
</script>

<template>
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="p-6 text-gray-800">
                <h3 class="text-xl font-bold mb-1">Edit Holiday</h3>
                <p class="text-sm text-gray-500 mb-6 font-normal prose prose-sm prose-gray">Modify the details for this holiday.</p>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Assigned Date</label>
                        <div class="px-4 py-2 bg-gray-100 border border-gray-200 rounded-lg text-gray-500 font-medium italic">
                            {{ form.holiday_date }}
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1">Holiday Name</label>
                        <input 
                            v-model="form.name" 
                            type="text" 
                            class="w-full border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500"
                        />
                        <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                    </div>

                    <div class="flex items-center">
                        <input 
                            id="edit_recurring" 
                            type="checkbox" 
                            v-model="form.is_recurring"
                            class="h-4 w-4 text-green-600 rounded border-gray-300"
                        />
                        <label for="edit_recurring" class="ml-2 text-sm text-gray-700">Recurring every year</label>
                    </div>

                    <div class="flex gap-2 pt-4 border-t border-gray-100">
                        <button type="button" @click="closeModal" class="flex-1 py-2 text-sm text-gray-500 hover:text-gray-700">Cancel</button>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="flex-1 py-2 bg-green-800 text-white rounded-lg font-bold hover:bg-green-700 disabled:opacity-50"
                        >
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>