<script setup>
    defineProps({
        heading: String,
        width: String, 
        justify: {
          type: String,
          default() {
            return 'justify-start'
          }
        },   
        gap: {
          type: String,
          default() {
            return 'gap-4'
          }
        }   
    });

</script>

<template>
    <th :class="`p-2 text-left ${width}`">
        <div :class="`flex items-center ${justify} ${gap}`">
            <span>{{ heading }}</span>
            <slot></slot>
        </div>
    </th>
    
</template>
