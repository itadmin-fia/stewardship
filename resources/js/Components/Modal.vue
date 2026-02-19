<script setup>
import { ref } from 'vue';
import {XCircleIcon } from '@heroicons/vue/24/outline'

    defineProps({
        processing: Boolean,
        message: String,
        button_classes: String,
        tooltip: {
            type: String,
            default: 'Execute'
        }
    })

const modal = ref()

const toggleModal = () => {
    if(modal?.value?.open) {
        modal?.value?.classList.add("hide")
        setTimeout(() => modal?.value?.close(), 200)
        
    } else {
        modal?.value?.classList.remove("hide")
        modal?.value?.showModal()
    }
}

defineExpose({
  toggleModal
})


</script>

<template>
    <button
        type="button"
        :aria-label="tooltip"
        :title="tooltip"
        :class="button_classes"
        @click.prevent="toggleModal()"
    >
        <slot name="button"></slot>
    </button>
    <dialog ref="modal" class="p-0 rounded-lg shadow-xl">
            <header class="flex gap-4 items-center bg-gray-900">
                <div class="flex-1 text-white py-4 px-8 text-left">
                    <slot name="header"></slot>
                </div>
                <div class="h-12 flex content-center pr-8"><button type="button" @click.prevent="toggleModal()" :disabled="!!processing"><XCircleIcon class="h-5 w-5 text-white"/></button></div>
            </header>
            <main class="bg-white px-8 py-12">
               <slot></slot>

            </main>
            <footer class="bg-gray-200 grid px-8 py-4">
                <div class="bg-gray-200 flex justify-end gap-4">
                    <button type="button" @click.prevent="toggleModal()" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500 active:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    :class="{ 'opacity-25': processing }" :disabled="!!processing"
                    >Close</button>
                    <slot name="submit_button"></slot>
                </div>
                <div v-if="message" class="text-sm text-gray-900 text-center mt-4 multiline-text" v-html="message">
                </div>
            </footer>
    </dialog>
</template>
<style>

dialog[open] {
    animation: show .3s ease normal;
}
dialog[open]::backdrop {
    animation: showBackdrop .3s ease normal;
}
dialog::backdrop {
    backdrop-filter: blur(2px);
}
dialog.hide {
    animation: hide .3s ease normal;
}
@keyframes show{
    from {
        opacity: 0;
        transform: scale(0);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}
@keyframes showBackdrop{
    from {
        backdrop-filter: blur(0px);
    }
    to {
        backdrop-filter: blur(2px);
    }
}
@keyframes hide{
    to {
        opacity: 0;
        transform: scale(0);
    }
}
</style>