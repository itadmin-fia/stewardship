<script setup >
import { Link } from '@inertiajs/vue3';


defineProps({
    breadcrumbs: Array,
});
</script>

<template>
    <div class="px-4 sm:px-6 lg:px-8 pt-4 flex gap-2 items-center text-xs">
        <Link :href="route('dashboard')">
            Dashboard
        </Link>
        <span v-for="breadcrumb in breadcrumbs" :key="breadcrumb.label" class="flex gap-2 items-center ">
            /
            <Link :href="breadcrumb.href" v-if="breadcrumb.href">
                {{ breadcrumb.label }}
            </Link>
            <span v-else>{{ breadcrumb.label }}</span>
        </span>
    </div>
</template>
