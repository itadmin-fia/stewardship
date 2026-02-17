<script setup>
import { computed } from 'vue';

const emit = defineEmits(['update:checked']);

const props = defineProps({
    checked: {
        type: [Array, Boolean],
        default: false,
    },
    value: {
        type: String,
        default: null,
    },
    label: String
});

const proxyChecked = computed({
    get() {
        return props.checked;
    },

    set(val) {
        emit('update:checked', val);
    },
});
</script>


<template>
    <label class="group flex items-start cursor-pointer select-none">
        <input 
            type="checkbox" 
            :value="value" 
            class="sr-only peer" 
            v-model="proxyChecked"
        >
        
        <div class="relative min-w-[2.75rem] h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-secondary-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary-600 mt-0.5"></div> 
        
        <span v-if="label" class="ml-3 text-sm font-medium text-primary-900 flex-1 leading-6">
            {{ label }}
        </span>
    </label>
</template>