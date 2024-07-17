<script setup>
import { computed, watch } from 'vue';
import { XCircleIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
        table: Object,
    });

    const emit = defineEmits(['refresh'])

    const showFitlersRow = computed(() => Object.values(props.table.filters).some(v => !!(Array.isArray(v) ? v.length : v)))

    const selectedFilters = computed(() => {
        return Object.keys(props.table.filters)
                    .filter(key => !!(Array.isArray(props.table.filters[key]) ? props.table.filters[key].length : props.table.filters[key]))
                    .reduce((carry, key) => {
                        if(Array.isArray(props.table.filters[key])) {
                            props.table.filters[key].forEach((kv) => carry.push({
                                key: key,
                                label: key.replaceAll('_id', ''),
                                value: props.table.set_filters_value(key, kv)
                            }));
                        } else {
                            carry.push({
                                key: key,
                                label: key.replaceAll('_id', ''),
                                value: props.table.set_filters_value(key)
                            })
                        }
                        return carry
                    }, [])
    })

    const removeAllFilters = () => selectedFilters.value.forEach(filter => removeFilter(filter));

    const removeFilter = (filter) => {
        if(Array.isArray(props.table.filters[filter.key])) {
            props.table.filters[filter.key].splice(props.table.filters[filter.key].indexOf(filter.value), 1)
        } else {
            props.table.filters[filter.key] = ''
        }
    }

    watch(
        () => props.table.filters,
        (newValue, oldValue) => emit('refresh'),
        { deep: true }
    )

</script>

<template>
    <transition name="dropdown">
        <tr class="bg-gray-900 text-white" v-if="showFitlersRow">
            <td class="p-2" :colspan="table.columns.length + 1">
                <div class="flex flex-wrap gap-2">
                    <button  class="rounded-md bg-gray-200 text-black text-xs px-2 py-1 inline-flex gap-1" @click.prevent="removeAllFilters">
                        <span class="uppercase">Remove all</span>
                        <XCircleIcon class="h-4 w-4 text-inherit"/>
                    </button>
                    <button  v-for="(filter, index) in selectedFilters" class="rounded-md bg-gray-600 text-gray-100 text-xs px-2 py-1 inline-flex gap-1" @click.prevent="removeFilter(filter)">
                        <span class="uppercase">{{ filter.label }}:</span>{{ filter.value }}
                        <XCircleIcon class="h-4 w-4 text-inherit"/>
                    </button>
                </div>
            </td>
        </tr>
    </transition>
    
</template>
