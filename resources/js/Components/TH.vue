<script setup>
    defineProps({
        heading: String,
        width: String, 
        justify: {
          type: String,
          default() {
            return 'justify-start'
          }
        }   
    });

</script>

<template>
    <th :class="`p-2 text-left ${width}`">
        <div :class="`flex items-center ${justify} gap-4`">
            <span>{{ heading }}</span>
            <slot></slot>
        </div>
    </th>
    
</template>
