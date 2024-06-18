<script setup>
import { computed, ref } from 'vue';
import { ChevronDownIcon, ChevronUpIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    heading: String,
    active: Boolean,
});

const expanded = ref(props.active)

const headingClasses = computed(() =>
    props.active
        ? 'block w-full pl-8 pr-8 py-2 text-left text-base font-medium text-secondary-700 bg-secondary-200 focus:outline-none focus:text-secondary-800 focus:bg-secondary-200 focus:border-secondary-700 transition duration-150 ease-in-out'
        : 'block w-full pl-8 pr-8 py-2 text-left text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out'
);

const containerClasses = computed(() =>
    props.active
        ? 'block w-full border-l-4 border-secondary-400 text-left text-base font-medium text-secondary-700 bg-secondary-100 focus:outline-none focus:text-secondary-800 focus:bg-secondary-100 focus:border-secondary-700 transition duration-150 ease-in-out'
        : 'block w-full border-l-4 border-transparent text-left text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out'
);
</script>

<template>
    <div class="">
        <div @click="expanded = !expanded" class="cursor-pointer flex gap-4 justify-between items-center uppercase text-xs" :class="headingClasses">
            <span>{{ heading }}</span>
            <span>
                <ChevronDownIcon class="h-4 w-4 text-secondary-800" v-if="!expanded"/>
                <ChevronUpIcon class="h-4 w-4 text-secondary-800" v-else/>
            </span>
        </div>
        <div v-if="expanded" class="border-b border-t border-secondary-300">
            <slot />
        </div>
    </div>
</template>
