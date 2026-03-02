<script setup>
import { Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import DynamicButton from './DynamicButton.vue';

const props = defineProps({
    processing: Boolean,
    status: String,
    errors: Object,
    cancel_href: String,
    primary_label: String,
    show_primary: {
        type: Boolean,
        default: true
    },
    show_cancel: {
        type: Boolean,
        default: true
    },
    extra_buttons: {
        type: Array,
        default: []
    }
});

</script>

<template>
    <div class="flex items-center justify-between gap-4 py-2">

        <div>
            <slot></slot>
        </div>

        <div>
            <Link :href="cancel_href ?? route('dashboard')" class="ml-4" :class="{ 'opacity-25': props.processing }" :disabled="props.processing" v-if="show_cancel">
                Cancel
            </Link>

            <template v-for="button in extra_buttons">
                <DynamicButton 
                    v-if="button.show ?? true"
                    :processing="props.processing" 
                    :classes="(button.classes ?? 'ml-4 bg-gray-600 hover:bg-gray-500 active:bg-gray-700 focus:ring-gray-500')"
                    :label="(button.label ?? 'Default')"
                    :tooltip="(button.tooltip ?? 'Default Tooltip')"
                    @clicked="button.clicked">
                </DynamicButton>
            </template>

            <PrimaryButton dusk="submit-button" class="ml-4" :class="{ 'opacity-25': props.processing }" :disabled="props.processing" v-if="show_primary">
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
