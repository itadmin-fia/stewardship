<script setup>
import { isObject } from '@/helpers/currency';

    const props = defineProps({
        obj: Object,
        indent: {
            type: Number,
            default: 0
        }
    });

    const indent1 = 'px-' + String(props.indent * 4);
    const indent2 = 'px-' + String((props.indent + 1) * 4);
</script>

<template>
    <details v-if="Object.hasOwn(obj, 'Name') || Object.hasOwn(obj, 'name') || Object.hasOwn(obj, 'PurchaseOrderNumber') || Object.hasOwn(obj, 'Description') || Object.hasOwn(obj, 'InvoiceNumber') || Object.hasOwn(obj, 'summary')">
        <summary :class="indent1">{{ obj['Name'] }}{{ obj['name'] }}{{ obj['PurchaseOrderNumber'] }}{{ (!Object.hasOwn(obj, 'Name') && !Object.hasOwn(obj, 'name')) ? obj['Description'] : '' }}{{ obj['InvoiceNumber'] }}{{ obj['summary'] }}</summary>
        <!-- Content to be shown/hidden goes here -->
        <p v-for="(propt, name) in obj">
            <details v-if="isObject(propt)">
                <summary :class="indent2">{{ name }}</summary>
                <!-- Content to be shown/hidden goes here -->
                <ObjectVisualizer :obj="propt" :indent="props.indent + 2"/>            
            </details>
            <details v-else-if="Array.isArray(propt)">
                <summary :class="indent2">{{ name }}</summary>
                <!-- Content to be shown/hidden goes here -->
                <ObjectVisualizer v-for="arr_obj in propt" :obj="arr_obj" :indent="props.indent + 2"/>            
            </details>
            <p v-else :class="indent2">{{ name }}: {{ propt }}</p>
        </p>
    </details>
    <p v-for="(propt, name) in obj" v-else>
        <details v-if="isObject(propt)">
            <summary :class="indent1">{{ name }}</summary>
            <!-- Content to be shown/hidden goes here -->
            <ObjectVisualizer :obj="propt" :indent="props.indent + 1"/>            
        </details>
        <details v-else-if="Array.isArray(propt)">
            <summary :class="indent1">{{ name }}</summary>
            <!-- Content to be shown/hidden goes here -->
            <ObjectVisualizer v-for="arr_obj in propt" :obj="arr_obj" :indent="props.indent + 1"/>            
        </details>
        <p v-else :class="indent1">{{ name }}: {{ propt }}</p>
    </p>
</template>