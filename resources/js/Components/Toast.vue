<script setup>
    import { computed, ref, watch } from 'vue';
    import { usePage } from '@inertiajs/vue3';

    // const flash = usePage().props.flash;

    // const message = ref(flash.error ?? flash.success ?? flash.status ?? '')
    let typeClasses = ref('bg-gray-600')

    const props = defineProps({
        success: Object,
        error: Object,
        status: Object,
    });
    const message = ref('')
    const open = ref(false)

    watch(
      () => props.success,
      (newValue) => {
        if(! newValue?.message) return
        message.value = newValue.message
        typeClasses.value = 'bg-green-600'
        open.value = true
        setTimeout(() => close(), 6000)  
      },{ immediate: true }
    )

    watch(
      () => props.error,
      (newValue) => {
        if(! newValue?.message) return
        message.value = newValue.message
        typeClasses.value = 'bg-red-600'
        open.value = true
        setTimeout(() => close(), 6000)  
      },{ immediate: true }
    )

    watch(
      () => props.status,
      (newValue) => {
        if(! newValue?.message) return
        message.value = newValue.message
        typeClasses.value = 'bg-gray-600'
        open.value = true
        setTimeout(() => close(), 6000)  
      },{ immediate: true }
    )

   

    const close = () => {
        open.value = false
    };
</script>

<template>
    <Transition name="toast" appear>
        <span :class="`z-[110] fixed right-0 bottom-2 p-4 text-white flex justify-between gap-8 items-center ${typeClasses}`" v-if="open">
            <span>{{ message }}</span>
            <button @click.prevent="close">x</button>
        </span>
    </Transition>
</template>
<style>

.toast-enter-active {
    animation: slide-in 0.5s;
}

.toast-leave-active {
    animation: slide-out 0.5s;
}
@keyframes slide-in {
  0% {
    transform: translateX(100%);
  }
  80% {
    transform: translateX(2.5rem);
  }
  85% {
    transform: translateX(-10px);
  }
  90% {
    transform: translateX(-18px)
  }
  95% {
    transform: translateX(-10px);
  }
  100% {
    transform: translateX(2.5rem);
  }
}
@keyframes slide-out {
  0% {
    transform: translateX(2.5rem);
  }
  5% {
    transform: translateX(2.2rem);
  }
  10% {
    transform: translateX(2.25x);
  }
  20% {
    transform: translateX(2.3rem);
  }
  100% {
    transform: translateX(100%);
  }
}
</style>