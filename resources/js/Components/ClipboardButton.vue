<script setup>
import { ClipboardDocumentCheckIcon } from "@heroicons/vue/24/outline"
import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        href: String,
        permission: Number,
        admin: Boolean,
        block: {
            type: Boolean,
            default: false
        },
        tooltip: {
            type: String,
            default: 'Examine'
        }
    });

    const canEdit = props.block ? false : props.admin ? true : props.permission >= 2

</script>

<template>
    <Link :href="href" 
        :aria-label="props.tooltip"
        :title="props.tooltip"
        class="inline-flex items-center px-2 py-1 bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" 
        v-if="canEdit">
        <ClipboardDocumentCheckIcon class="h-5 w-5 text-white"/>
    </Link>
</template>
