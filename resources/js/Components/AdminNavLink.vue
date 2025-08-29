<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    active: Boolean,
    indent: Boolean,
});

const classes = computed(() =>
    (props.active
        ? 'block w-full pr-8 py-2 border-l-4 border-secondary-400 text-left text-base font-medium text-secondary-700 bg-secondary-100 focus:outline-none focus:text-secondary-800 focus:bg-secondary-100 focus:border-secondary-700 transition duration-150 ease-in-out'
        : 'block w-full pr-8 py-2 border-l-4 border-transparent text-left text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out')
    + (props.indent ? ' pl-12' : ' pl-8')
);
</script>

<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
