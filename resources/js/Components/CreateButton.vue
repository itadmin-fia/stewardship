<script setup>
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        href: String,
        permission: Number,
        admin: Boolean,
        tooltip: {
            type: String,
            default: 'Create Record'
        }
    });

    const canEdit = props.admin ? true : props.permission >= 2;

</script>

<template>
    <Link :href="href" 
        :aria-label="props.tooltip"
        :title="props.tooltip"
        class="inline-flex items-center px-2 py-1 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" 
        v-if="canEdit">
        <PlusIcon class="h-5 w-5 text-white"/>
    </Link>
</template>
