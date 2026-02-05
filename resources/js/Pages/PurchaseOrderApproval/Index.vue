<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import ClipboardButton from '@/Components/ClipboardButton.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import TableHead from '@/Components/TableHead.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { formatDateTZ } from '@/helpers/dates';

const props = defineProps({
    purchase_order_approvals: Object,
    departments: Array,
    statuses: Array,
    users: Array,
});

const page = usePage();
const canComplete = page.props.auth.user.admin ? true : page.props.auth.user.role?.permissions?.['purchase_order'] >= 5;

const approved = ref(route().params.approved == 'true' ? true : false)
const table = ref({
    columns: [
        {
            label: 'PO#',
            sortable: true,
            sort_label: 'id',
            width: 'w-12'
        },
        {
            label: 'Department',
            sortable: true,
            sort_label: 'department',
            width: 'w-40'
        },
        {
            label: 'Order Description',
            sortable: true,
            sort_label: 'description',
            width: 'w-56'
        },
        {
            label: 'Date Required',
            sortable: true,
            sort_label: 'date_required',
            width: 'w-36'
        },
        {
            label: 'Head of Dept',
            sortable: true,
            sort_label: 'department_user',
            width: 'w-40'
        },
        {
            label: 'Dept Status',
            sortable: true,
            sort_label: 'department_status',
            width: 'w-40'
        },   
        {
            label: 'Business Mgr',
            sortable: true,
            sort_label: 'business_user',
            width: 'w-40'
        },
        {
            label: 'Business Status',
            sortable: true,
            sort_label: 'business_status',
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
            filter_type: 'text_input',
            filter_name: 'id'
        },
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
            filter_name: 'date_required'
        },
        {
            filter_type: 'object_select',
            filter_name: 'department_user',
            items: props.users,
            item_value: 'id',
            item_label: 'full_name',
        },
        {
            filter_type: 'object_select',
            filter_name: 'department_status',
            items: props.statuses,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'object_select',
            filter_name: 'business_user',
            items: props.users,
            item_value: 'id',
            item_label: 'full_name',
        },
        {
            filter_type: 'object_select',
            filter_name: 'business_status',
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
        id: route().params.id ?? '',
        department: route().params.department ?? '',
        description: route().params.description ?? '',
        date_required: route().params.date_required ?? '',
        department_user: route().params.department_user ?? '',
        department_status: route().params.department_status ?? '',
        business_user: route().params.business_user ?? '',
        business_status: route().params.business_status ?? '',
        total: route().params.total ?? '',
        approved: approved,
    },
    sort: route().params.sort ?? 'description',
    sort_direction: route().params.sort_direction ?? 'asc',
    set_filters_value: (key, id = null) => {
        switch (key) {
            case 'department':
                return props.departments.find(cs => cs.id == table.value.filters[key])?.name
            case 'department_user':
                return props.users.find(cs => cs.id == table.value.filters[key])?.full_name
            case 'department_status':
                return props.statuses.find(cs => cs.id == table.value.filters[key])?.name
            case 'business_user':
                return props.users.find(cs => cs.id == table.value.filters[key])?.full_name
            case 'business_status':
                return props.statuses.find(cs => cs.id == table.value.filters[key])?.name
            default:
                return '';
        }
    }
})

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('purchase_order_approval.index'), { 
        only: ['purchase_order_approvals'],
        id: table.value.filters.id,
        department: table.value.filters.department, 
        description: table.value.filters.description, 
        date_required: table.value.filters.date_required,
        department_user: table.value.filters.department_user, 
        department_status: table.value.filters.department_status, 
        business_user: table.value.filters.business_user,
        business_status: table.value.filters.business_status,
        total: table.value.filters.total,
        approved: table.value.filters.approved,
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
        label: 'Approvals',
        href: ''
    },
]

</script>

<template>
    <Head title="Purchase Order Approvals" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Purchase Order Approvals
            </h2>
        </template>
        <div>
            <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1 justify-content-start">
                    <Breadcrumbs :breadcrumbs="breadcrumbs" />
                </div>
                <div class="flex justify-end pt-4 px-8">
                    <Checkbox v-model:checked="approved" label="Approved?" v-if="canComplete" />
                </div>
            </div>
            <div class="py-4">                
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="table.columns.length" :items_length="props.purchase_order_approvals.data.length" :min_width="1500">
                            <template v-slot:head>
                                <TableHead 
                                :table="table" 
                                @refresh="refreshList"
                                />
                            </template>

                                <tr class="border-b border-gray-200" v-for="approval in purchase_order_approvals.data" :key="approval.id">
                                    <td class="p-2 text-right">{{ approval.purchase_order.id }}</td>
                                    <td class="p-2 text-left">
                                        <Link :href="($page.props.auth.user.role?.permissions?.['department'] ?? 0 >= 1 ? route('department.show', approval.department.id) : '')" v-if="approval.department">
                                            {{ approval.department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('purchase_order.show', approval.purchase_order.id)">
                                            {{ approval.purchase_order.description }}
                                        </Link>
                                    </td>                                    
                                    <td class="p-2 text-left">{{ formatDateTZ(approval.purchase_order.date_required) }}</td>
                                    <td class="p-2 text-left">{{ approval.department_user.full_name }}</td>
                                    <td class="p-2 text-left">{{ approval.department_status.name }}</td>
                                    <td class="p-2 text-left">{{ approval.business_user.full_name }}</td>
                                    <td class="p-2 text-left">{{ approval.business_status.name }}</td>
                                    <td class="p-2 text-left">{{ approval.purchase_order.total }} ₱</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <ClipboardButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order_approval.show', approval.id)" />  
                                        </span>
                                    </td>
                                </tr>
                        </Table>
                        <PaginationLinks :pagination="purchase_order_approvals" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>