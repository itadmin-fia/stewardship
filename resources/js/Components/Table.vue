<script setup>
const props = defineProps({
    loading: Boolean,
    columns: Number,
    items_length: Number,
    min_width: Number,
    freeze_columns: Number,
    overflow: {
        type: String,
        default: 'overflow-x-auto'
    },   
});

const freezeClass = props.freeze_columns > 0 ? props.freeze_columns.toString() : '0';
const minWidth = props.min_width > 0 ? (props.min_width + 'px') : 'none';
const overflowClass = props.overflow === 'overflow-x-auto' ? 'overflow-hidden' : '';
</script>

<template>
    <div :class="props.overflow">
        <table :class="'table-fixed border-collapse w-full ' + overflowClass + ' freeze-' + freezeClass" :style="'min-width: ' + minWidth + ';'">
            <thead>
                <slot name="head"></slot>
            </thead>
            <tbody>
                <tr class="border-b border-gray-200" v-if="loading">
                    <td :colspan="columns" class="p-2 text-center">
                        <div class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg> 
                            Loading...
                        </div>
                    </td>
                </tr>
                <slot></slot>
                <tr class="border-b border-gray-200" v-if="!items_length">
                    <td :colspan="columns" class="p-2 text-center">There are no records to show</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>
