<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { router } from '@inertiajs/vue3';

const loading = ref(false);

// Watch the loading state and toggle the class on the body
watch(loading, (isLoading) => {
    if (isLoading) {
        document.body.classList.add('overflow-hidden');
    } else {
        document.body.classList.remove('overflow-hidden');
    }
});
let unregisterStart = null;
let unregisterFinish = null;

onMounted(() => {
    // Fired when a navigation starts
    unregisterStart = router.on('start', () => {
        loading.value = true;
    });

    // Fired when a navigation finishes (success or error)
    unregisterFinish = router.on('finish', () => {
        loading.value = false;
        document.body.classList.remove('overflow-hidden');
    });
});

onUnmounted(() => {
    // Clean up listeners when layout is destroyed
    if (unregisterStart) unregisterStart();
    if (unregisterFinish) unregisterFinish();
    document.body.classList.remove('overflow-hidden');
});
</script>

<template>
    <Teleport to="body">
        <transition
            enter-active-class="transition opacity-0 duration-200"
            enter-to-class="opacity-100"
            leave-active-class="transition opacity-100 duration-300"
            leave-to-class="opacity-0"
        >
            <div v-if="loading" class="fixed inset-0 z-[110] flex items-center justify-center p-4">
                <div id="loader-wrapper">
                    <div id="loader"></div>
                </div>
            </div>
        </transition>
    </Teleport>
</template>