<script setup>
import { PencilSquareIcon } from '@heroicons/vue/24/outline';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    permission: Number,
    admin: Boolean,
    // Prevents editing (e.g., for past holidays)
    block: {
        type: Boolean,
        default: false
    },
    // If true, requests the modal via the controller's session flash
    dynamic: {
        type: Boolean,
        default: false
    }
});

const canEdit = props.admin ? true : props.permission >= 2;

const openDynamicModal = () => {
    if (props.block || !canEdit) return;

    /**
     * This triggers the 'edit' method in the controller, 
     * which returns back()->with('modal', [...])
     */
    router.visit(props.href, {
        preserveState: true,
        preserveScroll: true,
    });
};
</script>

<template>
    <template v-if="!dynamic">
        <Link 
            v-if="canEdit && !block" 
            :href="href" 
            class="inline-flex items-center px-3 py-2 bg-blue-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition ease-in-out duration-150"
        >
            <PencilSquareIcon class="h-5 w-5 text-white"/>
        </Link>
    </template>

    <template v-else>
        <button 
            v-if="canEdit && !block" 
            type="button"
            @click.stop="openDynamicModal" 
            class="inline-flex items-center px-3 py-2 bg-blue-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition ease-in-out duration-150"
        >
            <PencilSquareIcon class="h-5 w-5 text-white"/>
        </button>
    </template>
</template>