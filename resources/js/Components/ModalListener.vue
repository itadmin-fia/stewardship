<script setup>
import { computed, defineAsyncComponent, ref, watch } from 'vue';
import { usePage, router } from '@inertiajs/vue3';

const page = usePage();
const modalData = computed(() => page.props.modal);
const show = ref(false);
const pages = import.meta.glob('../Pages/**/*.vue');

const component = computed(() => {
if (!modalData.value?.component) return null;
    
    const path = `../Pages/${modalData.value.component}.vue`;
    
    return defineAsyncComponent(pages[path]);
});

watch(modalData, (value) => {
    if (value && value.component) {
        show.value = true;
    }
    else
    {
        show.value = false;
    }
}, { immediate: true });

const close = () => {
    show.value = false;
    
    /**
     * IMPORTANT: 
     * Since the modal data came from the session via the controller, 
     * we should tell Inertia to "clear" that modal state so it doesn't 
     * accidentally pop back up if the page re-renders.
     */
    router.reload({ only: ['modal'] }); 
};
</script>

<template>
    <Teleport to="body">
        <transition 
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition ease-in duration-150"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center p-4">
                
                <div 
                    class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" 
                    @click.self="close"
                ></div>
                
                <div class="relative z-10 w-full flex justify-center pointer-events-none">
                    
                    <div class="pointer-events-auto">
                        <component v-if="modalData && modalData.props"
                            :is="component" 
                            v-bind="modalData.props" 
                            @close="close" 
                        />
                    </div>
                </div>

            </div>
        </transition>
    </Teleport>
</template>