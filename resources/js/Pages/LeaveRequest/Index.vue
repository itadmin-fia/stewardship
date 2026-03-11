<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import Checkbox from '@/Components/Checkbox.vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import { formatDateTZ } from '@/helpers/dates';
import ConfirmButton from '@/Components/ConfirmButton.vue';
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';

const props = defineProps({
    leave_requests: Array,
    departments: Array,
    leave_types: Array,
    statuses: Array,
    approvers: Array,
    requests: Array,
    holidays: Array,
});

const currentViewDate = ref(dayjs()); 
const today = dayjs();
const loading = ref(false);
const isCompact = ref(false);
const approved = computed(() => {
  switch(route.query.active?.toLowerCase())
  {
    case 'true': return 1;
    case 'false': return 0;
    default: return -1;
  }
});

const checkWidth = () => {
    // 1024px is usually where calendar cells get tight

    isCompact.value = window.innerWidth < 1024; 
};

onMounted(() => {
    checkWidth();
    window.addEventListener('resize', checkWidth);
});

onUnmounted(() => {
    window.removeEventListener('resize', checkWidth);
});

// --- Dropdown Constants ---
const months = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];
// Generates a range: 5 years ago to 10 years in the future
const years = Array.from({ length: 16 }, (_, i) => today.year() - 5 + i);
const allowPrev = !currentViewDate.value.subtract(1, 'month').isBefore(today, 'month');

// --- Calendar Logic ---
const daysInMonth = computed(() => {
    const startOfMonth = currentViewDate.value.startOf('month');
    const days = [];
    
    for (let i = 0; i < startOfMonth.day(); i++) {
        days.push({ padding: true });
    }

    for (let d = 1; d <= startOfMonth.daysInMonth(); d++) {
        const dateObj = startOfMonth.date(d);
        const dateStr = dateObj.format('YYYY-MM-DD');
        const isPast = dateObj.isBefore(today, 'day');
        
        const holiday = props.holidays.find(h => {
            if (h.is_recurring) {
                return dayjs(h.holiday_date).format('MM-DD') === dateObj.format('MM-DD');
            }
            return h.holiday_date === dateStr;
        });

        days.push({ 
            day: d, 
            date: dateStr, 
            holiday: holiday,
            isToday: dateStr === today.format('YYYY-MM-DD'),
            isPast: isPast
        });
    }
    return days;
});

/**
 * Centralized Navigation Logic
 * Handles both the relative (next/prev) and absolute (jump to) movements
 */
const updateCalendarView = (newDate) => {
    
    currentViewDate.value = newDate;
};

const navigate = (direction) => {
    const newDate = direction === 'next' 
        ? currentViewDate.value.add(1, 'month') 
        : currentViewDate.value.subtract(1, 'month');
    updateCalendarView(newDate);
};

const jumpToDate = (type, value) => {
    const newDate = type === 'month' 
        ? currentViewDate.value.month(value) 
        : currentViewDate.value.year(value);
    updateCalendarView(newDate);
};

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
    props.leave_types.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Leave Type'});
    });
    props.statuses.forEach(function(item) {
        $db.push({id: item.id, text: item.name, field: 'Status'});
    });
    props.approvers.forEach(function(item) {
        $db.push({id: item.id, text: item.full_name, field: 'Approver'});
    });
    props.leave_requests.forEach(function(item) {
        $db.push({id: -1, text: item.reason, field: 'Reason'});
        $db.push({id: -1, text: String(item.start_date), field: 'Start Date'});
        $db.push({id: -1, text: String(item.end_date), field: 'End Date'});
        $db.push({id: -1, text: String(item.approved_date), field: 'Approved Date'});
        $db.push({id: item.user.id, text: item.user.full_name, field: 'Requestor'});
    });

    return $db;
}

const refreshList = () => {
    loading.value = true
    router.get(route('leave_request.index'), { 
        only: ['leave_requests', 'requests'],
        search: table.value.filters.search, 
        field: table.value.filters.field,
        id: table.value.filters.id,
        approved: route().params.approved,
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

const pageLabel = (approved === 1 ? 'Approved Leave' : approved === 0 ? 'Leave Approvals' : 'Leave Requests');

const breadcrumbs = [
    { label: 'Leave Management', href: '' },
    { label: pageLabel, href: '' },
];

const calendar = ref(true);
</script>

<template>
    <Head :title="pageLabel" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ pageLabel }}
            </h2>
        </template>

        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="encapsulate">
                <div class="py-4">
                    <div class="sm:px-6 lg:px-8">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                            <div class="grid">
                                <div class="mb-4">
                                    <Checkbox v-model:checked="calendar" label="Calendar View" />
                                </div>
                                <div class="overflow-x-auto" v-if="calendar">                            
                                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                                        <div class="flex gap-2">
                                            <h2 class="text-2xl font-bold text-gray-800 mr-4 hidden lg:block">
                                                {{ currentViewDate.format('MMMM YYYY') }}
                                            </h2> 
                                        </div>
                                        <div class="flex gap-2">
                                        <select 
                                                :value="currentViewDate.month()" 
                                                @change="jumpToDate('month', $event.target.value)"
                                                class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm text-sm"
                                            >
                                                <option v-for="(month, index) in months" :key="month" :value="index">
                                                    {{ month }}
                                                </option>
                                            </select>

                                            <select 
                                                :value="currentViewDate.year()" 
                                                @change="jumpToDate('year', $event.target.value)"
                                                class="border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm text-sm"
                                            >
                                                <option v-for="year in years" :key="year" :value="year">
                                                    {{ year }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="flex gap-2">
                                            <button @click="navigate('prev')" class="px-4 py-2 border rounded hover:bg-gray-50 transition text-sm font-medium"><ChevronLeftIcon class="h-4 w-4 text-secondary-800"/></button>
                                            <button @click="updateCalendarView(dayjs())" class="px-4 py-2 border rounded hover:bg-gray-50 transition text-sm font-medium bg-gray-50">Today</button>
                                            <button @click="navigate('next')" class="px-4 py-2 border rounded hover:bg-gray-50 transition text-sm font-medium"><ChevronRightIcon class="h-4 w-4 text-secondary-800"/></button>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-7 border-l border-t border-gray-200 min-h-[600px] relative">
                                        <div v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" 
                                            class="p-2 border-r border-b bg-gray-50 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                            {{ day }}
                                        </div>
                                        
                                        <div v-for="(cell, idx) in daysInMonth" :key="idx" 
                                            :class="[
                                                'p-2 border-r border-b relative transition-all group min-h-[100px]',
                                                cell.padding ? 'bg-gray-50/50' : '',
                                                cell.holiday ? 
                                                    cell.holiday.is_non_working ? 'bg-red-50/60 hover:bg-red-50' : 
                                                    cell.holiday.is_working ? 'bg-yellow-50/60 hover:bg-yellow-50' :                                                 
                                                    'bg-blue-50/60 hover:bg-blue-50' : 
                                                'bg-white hover:bg-slate-50',
                                                cell.isToday ? 'ring-2 ring-inset ring-blue-500 z-10' : ''
                                            ]">
                                            
                                            <span v-if="!cell.padding" :class="['text-sm', cell.holiday ? ['font-bold', cell.holiday.is_non_working ? 'text-red-600' : cell.holiday.is_working ? 'text-yellow-600'  : 'text-blue-600'] : 'text-gray-500']">
                                                {{ cell.day }}
                                            </span>
                                            
                                            <div v-if="cell.holiday" :class="['mt-1 text-[10px] sm:text-xs leading-tight font-medium', cell.holiday.is_non_working ? 'text-red-800' : cell.holiday.is_working ? 'text-yellow-800' : 'text-blue-800']">
                                                {{ cell.holiday.name }}
                                                <div class="block">
                                                    <span v-if="cell.holiday.is_recurring" class="inline-flex italic text-[9px] opacity-70 pr-2">Annual</span>
                                                    <span v-if="cell.holiday.is_non_working" class="inline-flex italic text-[9px] opacity-70 pr-2">Special Non-Working</span>
                                                    <span v-if="cell.holiday.is_working" class="inline-flex italic text-[9px] opacity-70 pr-2">Special Working</span>
                                                </div>
                                            </div>

                                            <div v-if="!cell.padding" class="absolute bottom-1 right-1 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 p-0.5 rounded shadow-sm z-20">
                                                <template v-if="cell.leave_request">
                                                    <EditButton 
                                                        :compact="isCompact"
                                                        :admin="$page.props.auth.user.admin" 
                                                        :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                        :block="cell.isPast" 
                                                        :href="route('leave_request.edit', cell.leave_request.id)" 
                                                        :dynamic="true" 
                                                    />
                                                    <DeleteButton 
                                                        :compact="isCompact"
                                                        :heading="`Delete ${cell.leave_request.name}`" 
                                                        :admin="$page.props.auth.user.admin" 
                                                        :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                        :block="cell.isPast" 
                                                        :href="route('leave_request.destroy', cell.leave_request.id)" 
                                                    />
                                                </template>

                                                <template v-else>
                                                    <CreateButton 
                                                        :compact="isCompact"
                                                        :admin="$page.props.auth.user.admin" 
                                                        :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                        :block="cell.isPast" 
                                                        :href="route('leave_request.create', { date: cell.date })" 
                                                        :dynamic="true" 
                                                    />
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else>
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
                                                <td class="p-2 text-left">{{ purchase_order.supplier }}</td>                     
                                                <td class="p-2 text-left">{{ purchase_order.date }}</td>
                                                <td class="p-2 text-left">{{ formatDateTZ(purchase_order.date_required) }}</td>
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
                </div>
                <div id="loader-wrapper" v-if="loading">
                    <div id="loader" style="top:10%;"></div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>