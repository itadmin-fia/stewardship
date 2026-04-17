<script setup>
import { PlusIcon } from '@heroicons/vue/24/outline';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    href: String,
    permission: Number,
    admin: Boolean,
    block: {
        type: Boolean,
        default: false
    },
    dynamic: {
        type: Boolean,
        default: false
    },
    compact: {
        type: Boolean,
        default: false
    },
	tooltip: {
        type: String,
        default: 'Create Record'
    },
});

const canEdit = props.admin ? true : props.permission >= 3;

// Logic for Dynamic Modal injection
const openDynamicModal = () => {
    if (props.block) return;

    /**
     * We use router.visit with 'preserveState' and 'preserveScroll'.
     * The Controller will return an Inertia::render('Holiday/Create') 
     * call. Because it's a "visit", Inertia will swap the component 
     * out or show it as a modal if you have a Modal listener.
     */
    router.visit(props.href, {
        preserveState: true,
        preserveScroll: true,
        // This ensures the page doesn't fully reload, 
        // allowing the Modal to pop over the calendar.
    });
};
</script>

<template>
    <template v-if="!dynamic">
        <Link v-if="canEdit && !block" :href="href" 
	        :aria-label="props.tooltip"
	        :title="props.tooltip"
            :class="[(!compact ? 'px-2 py-1' : 'px-1 py-1'), 'inline-flex items-center bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150']">
            <PlusIcon :class="[(!compact ? 'h-5 w-5' : 'h-3 w-3'), 'text-white']"/>
        </Link>
    </template>

    <template v-else>
        <button 
            v-if="canEdit && !block" 
            type="button"
            @click.stop="openDynamicModal" 
	        :aria-label="props.tooltip"
	        :title="props.tooltip"
            :class="[(!compact ? 'px-2 py-1' : 'px-1 py-1'), 'inline-flex items-center bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150']">
            <PlusIcon :class="[(!compact ? 'h-5 w-5' : 'h-3 w-3'), 'text-white']"/>
        </button>
    </template>
</template>