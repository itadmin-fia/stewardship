<script setup>
import SortableTH from '@/Components/SortableTH.vue';
import TH from '@/Components/TH.vue';
import TableAppliedFiltersRow from '@/Components/TableAppliedFiltersRow.vue'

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
    <tr class="bg-gray-200">
        <template v-for="column in table.filter_columns">
            <td class="px-2 py-1" v-if="column.filter_type == 'text_input' || column.filter_type == 'number_input'">
                <input
                    :type="(column.filter_type == 'text_input' ? 'text' : 'number')"
                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                    v-model="table.filters[column.filter_name]"
                    placeholder="Search"
                    
                />
            </td>
            <td class="px-2 py-1" v-else-if="column.filter_type == 'object_select'">
                <select
                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                    v-model="table.filters[column.filter_name]"
                >
                <option value="">- Select -</option>
                <option :value="item[column.item_value]" v-for="item in column.items">{{ item[column.item_label] }}</option>
                </select>
            </td>
            <td class="px-2 py-1" v-else-if="column.filter_type == 'select'">
                <select
                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs capitalize"
                    v-model="table.filters[column.filter_name]"
                >
                <option value="">- Select -</option>
                <option :value="item" v-for="item in column.items">{{ item }}</option>
                </select>
            </td>
            <td class="px-2 py-1" v-else-if="column.filter_type == 'date_input'">
                <input
                    type="date"
                    class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                    v-model="table.filters[column.filter_name]"
                    
                />
            </td>
            <td v-else></td>
        </template>
        <td></td>
    </tr>
    <TableAppliedFiltersRow 
    :table="table" 
    @refresh="$emit('refresh')"
    />
    
</template>
