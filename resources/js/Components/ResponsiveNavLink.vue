<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    active: Boolean,
    href: String,
    as: String,
});

const classes = computed(() => {
    return props.active
        ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-secondary-400 dark:border-secondary-600 text-start text-base font-medium text-secondary-700 dark:text-secondary-300 bg-secondary-50 dark:bg-secondary-900/50 focus:outline-none focus:text-secondary-800 dark:focus:text-secondary-200 focus:bg-secondary-100 dark:focus:bg-secondary-900 focus:border-secondary-700 dark:focus:border-secondary-300 transition duration-150 ease-in-out'
        : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-secondary-200 dark:text-secondary-400 hover:text-secondary-800 dark:hover:text-secondary-200 hover:bg-secondary-50 dark:hover:bg-secondary-700 hover:border-secondary-300 dark:hover:border-secondary-600 focus:outline-none focus:text-secondary-800 dark:focus:text-secondary-200 focus:bg-secondary-50 dark:focus:bg-secondary-700 focus:border-secondary-300 dark:focus:border-secondary-600 transition duration-150 ease-in-out';
});
</script>

<template>
    <div>
        <button v-if="as == 'button'" :class="classes" class="w-full text-start">
            <slot />
        </button>

        <Link v-else :href="href" :class="classes">
            <slot />
        </Link>
    </div>
</template>
