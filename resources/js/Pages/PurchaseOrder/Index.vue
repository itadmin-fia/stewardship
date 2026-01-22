<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import TableHead from '@/Components/TableHead.vue';
import { formatDateTZ } from '@/helpers/dates';
import CompleteButton from '@/Components/CompleteButton.vue';

const props = defineProps({
    purchase_orders: Object,
    departments: Array,
    priorities: Array,
    statuses: Array,
});

const table = ref({
    columns: [
        {
            label: 'Department',
            sortable: true,
            sort_label: 'department.name',
            width: 'w-40'
        },
        {
            label: 'Order Description',
            sortable: true,
            sort_label: 'description',
            width: 'w-56'
        },
        {
            label: 'Date',
            sortable: true,
            sort_label: 'date',
            width: 'w-36'
        },
        {
            label: 'Date Required',
            sortable: true,
            sort_label: 'date_required',
            width: 'w-36'
        },
        {
            label: 'Supplier',
            sortable: true,
            sort_label: 'supplier',
            width: 'w-56'
        },
        {
            label: 'Priority',
            sortable: true,
            sort_label: 'priority.name',
            width: 'w-24'
        },   
        {
            label: 'Status',
            sortable: true,
            sort_label: 'status.name',
            width: 'w-40'
        },
        {
            label: 'Total',
            sortable: true,
            sort_label: 'total',
            width: 'w-36'
        }, 
    ],
    filter_columns: [
        {
            filter_type: 'object_select',
            filter_name: 'department',
            items: props.departments,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'text_input',
            filter_name: 'description'
        },
        {
            filter_type: 'date_input',
            filter_name: 'date'
        },
        {
            filter_type: 'date_input',
            filter_name: 'date_required'
        },
        {
            filter_type: 'text_input',
            filter_name: 'supplier'
        },
        {
            filter_type: 'object_select',
            filter_name: 'priority',
            items: props.priorities,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'object_select',
            filter_name: 'status',
            items: props.statuses,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'number_input',
            filter_name: 'total'
        },
    ],
    filters: {
        department: route().params.department ?? '',
        description: route().params.description ?? '',
        date: route().params.date ?? '',
        date_required: route().params.date_required ?? '',
        supplier: route().params.supplier ?? '',
        priority: route().params.priority ?? '',
        status: route().params.status ?? '',
        total: route().params.total ?? '',
    },
    sort: route().params.sort ?? 'description',
    sort_direction: route().params.sort_direction ?? 'asc',
    set_filters_value: (key, id = null) => {
        switch (key) {
            case 'department':
                return props.departments.find(cs => cs.id == table.value.filters[key])?.name
            case 'priority':
                return props.priorities.find(cs => cs.id == table.value.filters[key])?.name
            case 'status':
                return props.statuses.find(cs => cs.id == table.value.filters[key])?.name
            default:
                return '';
        }
    }
})

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('purchase_order.index'), { 
        only: ['purchase_orders'],
        department: table.value.filters.department, 
        description: table.value.filters.description, 
        date: table.value.filters.date,
        date_required: table.value.filters.date_required,
        supplier: table.value.filters.supplier, 
        priority: table.value.filters.priority, 
        status: table.value.filters.status,
        total: table.value.filters.total,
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
        label: 'Purchase Orders',
        href: ''
    },
    {
        label: 'View Orders',
        href: ''
    },
]

</script>

<template>
    <Head title="Purchase Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Purchase Orders
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="table.columns.length" :items_length="props.purchase_orders.data.length" :min_width="1500">
                            <template v-slot:head>
                                <TableHead 
                                :table="table" 
                                @refresh="refreshList"
                                />
                            </template>

                                <tr class="border-b border-gray-200" v-for="purchase_order in purchase_orders.data" :key="purchase_order.id">
                                    <td class="p-2 text-left">
                                        <Link :href="($page.props.auth.user.role?.permissions?.['department'] ?? 0 >= 1 ? route('department.show', purchase_order.department.id) : '')"v-if="purchase_order.department">
                                            {{ purchase_order.department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('purchase_order.show', purchase_order.id)">
                                            {{ purchase_order.description }}
                                        </Link>
                                    </td>                                    
                                    <td class="p-2 text-left">{{ purchase_order.date }}</td>
                                    <td class="p-2 text-left">{{ formatDateTZ(purchase_order.date_required) }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.supplier }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.priority.name }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.status.name }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.total }} ₱</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="purchase_order.status.name === 'Complete'" :href="route('purchase_order.edit', purchase_order.id)" />
                                            <DeleteButton :heading="`Delete ${purchase_order.description}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="purchase_order.status.name === 'Complete' || purchase_order.status.name === 'Delivered'" :href="route('purchase_order.destroy', purchase_order.id)" />
                                            <CompleteButton :heading="`Complete Purchase Order ${purchase_order.id}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="purchase_order.status.name !== 'Delivered'" :href="route('purchase_order.complete', purchase_order.id)" />  
                                        </span>
                                    </td>
                                </tr>
                        </Table>
                        <PaginationLinks :pagination="purchase_orders" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>