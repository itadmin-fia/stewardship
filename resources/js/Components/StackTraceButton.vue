<script setup lang="ts">
    import Modal from '@/Components/Modal.vue';

    defineProps<{
        stack_trace: any
    }>();

    const transformLine = (line:any) => `<p>${line.replaceAll(/[A-Za-z]+\.php\([0-9]+\)/g, (match:string) => `<span class="text-red-500">${match}</span>`)}</p>`

</script> 

<template>
    <Modal ref="modal" :processing="false" message="" button_classes="inline-flex items-center p-2 bg-white border border-transparent rounded-md font-semibold text-xs text-green-600 hover:text-white uppercase tracking-widest hover:bg-green-600  active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow">
        <template v-slot:button>
            Details
        </template>
        <template v-slot:header>
           Stack Trace
        </template>
        
        <div class="grid gap-2">
              <div
                class="grid break-words text-left text-xs max-w-screen-lg"
                v-for="(line, index) in stack_trace"
                :key="`line${index}`"
                v-html="transformLine(line)"
              >
              </div>
            </div>
    </Modal>
</template>
