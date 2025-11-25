<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';

const year = (new Date()).getFullYear();
const props = defineProps({
    version: String,
});

</script>

<template>
     <footer class="bg-white border-b border-gray-100">
        <div class="py-4 px-4 sm:px-6 lg:px-8 grid gap-4" :class="{'max-w-7xl mx-auto': !$page.props.auth.user?.role?.permissions}">
            <div class="grid place-content-center">
                <Link href="/">
                    <ApplicationLogo class="h-16 w-auto fill-current text-gray-500" />
                </Link>
            </div>
            <div class="text-center">
                
            </div>
            <div class="text-center text-sm">Copyright © {{ year }} FIA - v {{ props.version }}</div>
        </div>
    </footer>
</template>
