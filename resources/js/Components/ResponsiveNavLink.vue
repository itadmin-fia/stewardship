<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    active: Boolean,
    href: String,
    as: String,
    indent: Boolean,
});

const classes = computed(() => {
    return (props.active
        ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-secondary-400 text-start text-base font-medium text-secondary-700 bg-secondary-50 focus:outline-none focus:text-secondary-800 focus:bg-secondary-100 focus:border-secondary-700 transition duration-150 ease-in-out'
        : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-secondary-200 hover:text-secondary-800 hover:bg-secondary-50  hover:border-secondary-300 focus:outline-none focus:text-secondary-800 focus:bg-secondary-50 focus:border-secondary-300 transition duration-150 ease-in-out')
    + (props.indent ? ' pl-12' : ' pl-8');
});
</script>
<style>
a.pl-8{
    padding-left:2rem;
}
a.pl-12{
    padding-left:3rem;
}
</style>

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
