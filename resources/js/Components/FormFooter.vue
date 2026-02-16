<script setup>
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';

const props = defineProps({
    processing: Boolean,
    status: String,
    errors: Object,
    cancel_href: String,
    primary_label: String,
    show_cancel: {
        type: Boolean,
        default: true
    }
});

// Define the cancel emit
const emit = defineEmits(['cancel']);

const handleCancel = () => {
    emit('cancel');
};

</script>

<template>
    <div class="flex items-center justify-between gap-4 py-2">

        <div>
            <slot></slot>
        </div>

        <div>
            <Link v-if="cancel_href !== '#' && show_cancel" :href="cancel_href ?? route('dashboard')" class="ml-4" :class="{ 'opacity-25': processing }" :disabled="processing">
                Cancel
            </Link>
            <button v-else-if="show_cancel" type="button" @click.prevent="handleCancel()" class="inline-flex items-center px-3 py-1 bg-white border border-transparent rounded-md text-black tracking-widest hover:bg-gray-200 active:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
                :class="{ 'opacity-25': processing }" :disabled="!!processing"
                >Cancel</button>

            <PrimaryButton dusk="submit-button" class="ml-8" :class="{ 'opacity-25': processing }" :disabled="processing">
                {{ primary_label}}
            </PrimaryButton>
        </div>
    </div>
        
    <div v-if="status" class="font-medium text-sm text-red-600">
        {{ status }}
        <ul class="list-disc list-inside" v-if="errors && Object.keys(errors)">
            <li v-for="error in Object.entries(errors).filter(error => error)"><a :href="`#${error[0]}`">{{ error[1] }}</a></li>
        </ul>
    </div>
    
</template>
