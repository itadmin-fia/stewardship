<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3'
import throttle from 'lodash/throttle'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import TableHead from '@/Components/TableHead.vue'

const props = defineProps({
    departments: Object,
});


const table = ref({
    columns: [
        {
            label: 'Name',
            sortable: true,
            sort_label: 'first_name',
            width: 'w-56'
        },
        {
            label: 'Head',
            sortable: true,
            sort_label: 'email',
            width: 'w-48'
        },
        {
            label: 'Acting Head',
            sortable: true,
            sort_label: 'families.name',
            width: 'w-48'
        },
        {
            label: 'Staff',
            sortable: false,
            width: 'w-16',
            justify: 'justify-end'
        },
    ],
    filter_columns: [
        {
            filter_type: 'text_input',
            filter_name: 'name'
        },
        {},
        {},
        {},
    ],
    filters: {
        name: route().params.name ?? '',
    },
    sort: route().params.sort ?? 'name',
    sort_direction: route().params.sort_direction ?? 'asc',
    set_filters_value: (key, id = null) => {
        switch (key) {
            case 'name':
                return table.value.filters[key]
            default:
                return '';
        }
    }
})

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('department.index'), { 
        only: ['departments'],
        name: table.value.filters.name, 
        sort: table.value.sort, 
        sort_direction: table.value.sort_direction 
    }, {
        preserveState: true,
        onSuccess: () => {
            loading.value = false
        },
        onError: () => {
            loading.value = false
        }
    })
}

const breadcrumbs = [
    {
        label: 'Departments',
        href: ''
    },
]


</script>

<template>
    <Head title="Departments" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Departments
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="5" :items_length="departments.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="name" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Head" sort_label="head_of_department" @setSort="setSort" width="w-32">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Acting Head" sort_label="acting_head_of_department" @setSort="setSort" width="w-32">
                                        
                                    </SortableTH>
                                    <TH heading="" width="w-72">Staff</TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
                                        <input
                                            id="name"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="name"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="head_of_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="head_of_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="acting_head_of_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="acting_head_of_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="department in departments.data" :key="department.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('department.show', department.id)">
                                            {{ department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left" >
                                        <Link :href="route('user.show', department.head_id)"v-if="department.head_of_department">
                                            {{ department.head_of_department.first_name }} {{ department.head_of_department.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('user.show', department.acting_head_id)" v-if="department.acting_head_of_department">
                                            {{ department.acting_head_of_department.first_name }} {{ department.acting_head_of_department.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right">{{ department.staff_count }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.edit', department.id)" />
                                            <DeleteButton :heading="`Delete ${department.first_name} ${department.last_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.destroy', department.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="departments" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
