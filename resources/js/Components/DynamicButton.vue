<script setup>

const emit = defineEmits(['clicked']);

const props = defineProps({
    processing: Boolean,
    classes: {
        type: String,
        default: 'bg-gray-600 hover:bg-gray-500 active:bg-gray-700 focus:ring-gray-500'
    },
    label: {
        type: String,
        default: 'Confirm'
    },
    tooltip: {
        type: String,
        default: 'Execute'
    },    
});

const onClick = () => {
    emit('clicked');
};

</script>

<template>
    <button 
        :aria-label="props.tooltip"
        :title="props.tooltip"
        :class="[(props.processing ? 'opacity-25' : ''), props.classes, 'inline-flex items-center px-4 py-2 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-offset-2 transition ease-in-out duration-150']"
        :disabled="props.processing" @click.prevent="submit" @click="onClick">
        {{ props.label }}
    </button>
</template>
