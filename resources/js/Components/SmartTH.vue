<script setup>
import SortableTH from '@/Components/SortableTH.vue';
import TH from '@/Components/TH.vue';

    const props = defineProps({
        table: Object,    
    });

    const emit = defineEmits(['refresh'])

    const setSort = (newSort) => {
        if(props.table.sort == newSort)
        {
            props.table.sort_direction = props.table.sort_direction == 'asc' ? 'desc' : 'asc'
        } else {
            props.table.sort = newSort
            props.table.sort_direction = 'asc'
        }
        emit('refresh')
    }

</script>

<template>
    <tr class="border-b-2 border-gray-800">
        <template v-for="column in table.columns">
            <SortableTH 
                :sort="table.sort" 
                :sort_direction="table.sort_direction" 
                :heading="column.label" 
                :sort_label="column.sort_label" 
                @setSort="setSort" 
                :width="column.width" 
                 :justify="column.justify ?? 'justify-start'"
                v-if="column.sortable"
            >    
            </SortableTH>
            <TH 
                :heading="column.label" 
                :width="column.width" 
                 :justify="column.justify ?? 'justify-start'"
                v-else
            >

            </TH>
        </template>     
        <TH heading="" width="w-24"></TH>
    </tr>    
</template>
