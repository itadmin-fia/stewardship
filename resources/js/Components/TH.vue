<script setup>
    defineProps({
        heading: String,
        width: String,    });

</script>

<template>
    <th :class="`p-2 text-left ${width}`">
        <div class="flex items-center gap-4">
            <span>{{ heading }}</span>
            <slot></slot>
        </div>
    </th>
    
</template>
