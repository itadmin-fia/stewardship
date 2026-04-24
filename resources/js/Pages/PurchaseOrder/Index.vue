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
import { formatDateTZ } from '@/helpers/dates';
import ConfirmButton from '@/Components/ConfirmButton.vue';
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';

const props = defineProps({
    purchase_orders: Object,
    departments: Array,
    priorities: Array,
    statuses: Array,
    orders: Array,
    suppliers: Array,
});

console.log(props.suppliers);

const page = usePage();
const admin = page.props.auth.user.admin;
const permission = page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0
const canComplete = admin || permission >=6;
const canEdit = admin || permission >= 2;
const canDelete = admin || permission >= 4;
const canDeliver = admin || permission >= 5;

const complete = route().params.complete == 'true' ? true : false;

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
            label: 'Supplier',
            sortable: false,
            width: 'w-40'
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
    filters: {
        search: route().params.search ?? '',
        field: route().params.field ?? '',
        id: route().params.id ?? '',
    },
    sort: route().params.sort ?? 'description',
    sort_direction: route().params.sort_direction ?? 'asc',
})

const buildSmartDB = () => {
    var $db = [];
    props.departments.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Department'});
    });
    props.priorities.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Priority'});
    });
    props.statuses.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Status'});
    });
    props.suppliers.forEach(function(item) {
        $db.push({id: item.contact_id, text: item.name, field: 'Supplier'});
    });
    props.orders.forEach(function(item) {
        $db.push({id: item.id, text: String(item.id), field: 'PO#'});
        $db.push({id: -1, text: item.description, field: 'Description'});
        $db.push({id: -1, text: String(item.date), field: 'Date'});
        $db.push({id: -1, text: String(item.date_required), field: 'Date Required'});
        $db.push({id: -1, text: String(item.total), field: 'Total'});
    });

    return $db;
}

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('purchase_order.index'), { 
        only: ['purchase_orders'],
        search: table.value.filters.search, 
        field: table.value.filters.field,
        id: table.value.filters.id,
        complete: complete,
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

const getDueDateColor = (order) => {
    const status = order.status.name;
    
    // 1. Exit if status is Delivered or Complete
    if (status === 'Delivered' || status === 'Complete') {
        return ''; 
    }

    const dueDate = new Date(order.date_required);
    const today = new Date();
    
    // Set 'today' to midnight to compare only dates
    today.setHours(0, 0, 0, 0);

    // Calculate the difference in time
    const twoWeeksFromNow = new Date();
    twoWeeksFromNow.setDate(today.getDate() + 14);

    if (dueDate < today) {
      return 'color: red; font-weight: bold;'; // Already occurred
    } else if (dueDate <= twoWeeksFromNow) {
      return 'color: orange; font-weight: bold;'; // Within next 2 weeks
    }

    return ''; // Default (no special color)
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
                        <SmartSearch :table="table" :buildDbMethod="buildSmartDB" @refresh="refreshList" v-model="table.filters.search"></SmartSearch>
                        <Table  :loading="loading" :columns="table.columns.length" :items_length="props.purchase_orders.data.length" :min_width="1500">
                            <template v-slot:head>
                                <SmartTH :table="table" @refresh="refreshList" />
                            </template>

                                <tr class="border-b border-gray-200" v-for="purchase_order in purchase_orders.data" :key="purchase_order.id">
                                    <td class="p-2 text-left">{{ purchase_order.id }}</td>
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
                                    <td class="p-2 text-left">{{ purchase_order.supplier?.name }}</td>                     
                                    <td class="p-2 text-left">{{ formatDateTZ(purchase_order.date) }}</td>
                                    <td class="p-2 text-left" :style="getDueDateColor(purchase_order)">{{ formatDateTZ(purchase_order.date_required) }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.priority.name }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.status.name }}</td>
                                    <td class="p-2 text-left">{{ $format.php(purchase_order.total) }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton tooltip="Edit Purchase Order" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="(purchase_order.status.name === 'Complete' || purchase_order.status.name === 'Delivered') && !canComplete" :href="route('purchase_order.edit', purchase_order.id)" />
                                            <DeleteButton tooltip="Delete Purchase Order" :heading="`Delete ${purchase_order.description}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :block="(purchase_order.status.name === 'Complete' || purchase_order.status.name === 'Delivered') && !canComplete" :href="route('purchase_order.destroy', purchase_order.id)" />
                                            <ConfirmButton tooltip="Items Ordered" :heading="`Ordered Purchase Order ${purchase_order.id}`" :show="canDeliver && purchase_order.status.name === 'Approved'" :href="route('purchase_order.ordered', purchase_order.id)" message="Please confirm you have ordered everything." confirm_label="Items Ordered" button_classes="bg-amber-600 hover:bg-amber-500 active:bg-amber-700 focus:ring-amber-500" /> 
                                            <ConfirmButton tooltip="Items Delivered" :heading="`Deliver Purchase Order ${purchase_order.id}`" :show="canDeliver && purchase_order.status.name === 'Ordered'" :href="route('purchase_order.deliver', purchase_order.id)" message="Please confirm you have delivered everything." confirm_label="Confirm Delivery" button_classes="bg-gray-600 hover:bg-gray-500 active:bg-gray-700 focus:ring-gray-500" icon="ArchiveBoxArrowDownIcon" />  
                                            <ConfirmButton tooltip="Complete Purchase Order" :heading="`Complete Purchase Order ${purchase_order.id}`" :show="canComplete && purchase_order.status.name === 'Delivered'" :href="route('purchase_order.complete', purchase_order.id)" message="Completing will set the status to Complete and submit/sync to Xero." confirm_label="Complete Order" />  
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