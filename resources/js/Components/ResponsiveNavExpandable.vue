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
        ? 'block w-full pl-4 pr-8 py-2 text-left text-base font-medium text-primary-200 bg-primary-900 focus:outline-none focus:text-primary-800 focus:bg-primary-200 transition duration-150 ease-in-out'
        : 'block w-full pl-4 pr-8 py-2 text-left text-base font-medium text-secondary-100 hover:text-secondary-100 hover:font-bold focus:outline-none focus:text-secondary-100 focus:font-bold transition duration-150 ease-in-out'
);

const containerClasses = computed(() =>
    props.active
        ? 'block w-full border-l-4  text-left text-base font-medium text-secondary-700 bg-secondary-100 focus:outline-none focus:text-secondary-800 focus:bg-secondary-100 transition duration-150 ease-in-out'
        : 'block w-full border-l-4 border-transparent text-left text-base font-medium text-secondary-600 hover:text-secondary-800 hover:bg-secondary-50 focus:outline-none focus:text-secondary-800 focus:bg-secondary-50 transition duration-150 ease-in-out'
);
</script>

<template>
    <div  class="border-b border-t border-primary-900">
        <div @click="expanded = !expanded" class="cursor-pointer flex gap-4 justify-between items-center uppercase text-sm" :class="headingClasses">
            <span>{{ heading }}</span>
            <span v-if="active">
                <ChevronDownIcon class="h-4 w-4 text-secondary-200" v-if="!expanded "/>
                <ChevronUpIcon class="h-4 w-4 text-white" v-else/>
            </span>
            <span v-else>
                <ChevronDownIcon class="h-4 w-4 text-secondary-500" v-if="!expanded "/>
                <ChevronUpIcon class="h-4 w-4 text-secondary-500" v-else/>
            </span>
        </div>
        <div v-if="expanded">
            <slot />
        </div>
    </div>
</template>
