<script setup>
defineProps({
    obj: Object,
});
</script>

<template>
    <p v-for="(propt, name) in obj">
        <details v-if="Object.prototype.hasOwnProperty.call(obj, propt)">
            <summary >{{ name }}</summary>
            <!-- Content to be shown/hidden goes here -->
            <ObjectVisualizer :obj="propt"/>            
        </details>
        <details v-else-if="Array.isArray(propt)">
            <summary >{{ name }}</summary>
            <!-- Content to be shown/hidden goes here -->
            <ObjectVisualizer v-for="arr_obj in propt" :obj="arr_obj"/>            
        </details>
        <p v-else>{{ name }}: {{ propt }}</p>
    </p>
</template>