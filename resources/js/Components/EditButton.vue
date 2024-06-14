<script setup>
import { PencilIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

    const props = defineProps({
        href: String,
        permission: Number,
        admin: Boolean,
    });

    const canEdit = props.admin ? true : props.permission >= 2

</script>

<template>
    <Link :href="href" class="inline-flex items-center px-4 py-2 bg-sky-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-sky-700 focus:bg-sky-700 active:bg-sky-900 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canEdit">
        <PencilIcon class="h-4 w-4 text-white"/>
    </Link>
</template>
