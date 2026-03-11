<script setup>
import { Link } from '@inertiajs/vue3';


defineProps({
    pagination: Object,
});
</script>

<template>
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-center mt-4">
        <div class="text-xs text-gray-400">
            Showing {{ pagination.from ?? 0 }} to {{ pagination.to ?? 0 }} of {{ pagination.total }} records
        </div>
        <div class="flex gap-2" v-if="pagination.links?.length > 3 ">
            <Link class="text-gray-400"  :href="pagination.first_page_url" v-if="1 != pagination.current_page">First Page</Link>
            <template v-for="(link, index) in pagination.links.filter(l => !(l.label.includes('Next') || l.label.includes('Previous')))" :key="index">
                <Link class="text-gray-400" :class="{'text-primary-500': link.active}"  :href="link.url" v-if="link.url">{{ link.label }}</Link>
            </template>
            <Link class="text-gray-400"  :href="pagination.last_page_url" v-if="pagination.last_page != pagination.current_page">Last Page</Link>
        </div>
    </div>
</template>
