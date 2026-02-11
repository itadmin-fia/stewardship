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
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';

const props = defineProps({
    purchase_order_approvals: Object,
    departments: Array,
    statuses: Array,
    users: Array,
    approvals: Array,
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
    filters: {
        search: route().params.search ?? '',
        field: route().params.field ?? '',
        id: route().params.id ?? '',
        approved: approved,
    },
    sort: route().params.sort ?? 'description',
    sort_direction: route().params.sort_direction ?? 'asc',
})

const buildSmartDB = () => {
    var $db = [];
    props.departments.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Department'});
    });
    props.users.forEach(function(item) {
        $db.push({id: item.id, text: item.full_name, field: 'Head of Dept'});
        $db.push({id: item.id, text: item.full_name, field: 'Business Mgr'});
    });
    props.statuses.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Dept Status'});
        $db.push({id: item.id, text: item.name, field: 'Business Status'});
    });
    props.approvals.forEach(function(item) {
        $db.push({id: item.purchase_order_id, text: String(item.purchase_order_id), field: 'PO#'});
        $db.push({id: -1, text: item.description, field: 'Description'});
        $db.push({id: -1, text: String(item.date_required), field: 'Date Required'});
        $db.push({id: -1, text: String(item.total), field: 'Total'});
    });

    return $db;
}

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('purchase_order_approval.index'), { 
        only: ['purchase_order_approvals'],
        search: table.value.filters.search, 
        field: table.value.filters.field,
        id: table.value.filters.id,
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
                        <SmartSearch :table="table" :buildDbMethod="buildSmartDB" @refresh="refreshList" v-model="table.filters.search"></SmartSearch>
                        <Table  :loading="loading" :columns="table.columns.length" :items_length="props.purchase_order_approvals.data.length" :min_width="1500">
                            <template v-slot:head>
                                <SmartTH 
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