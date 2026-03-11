<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import Checkbox from '@/Components/Checkbox.vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import { formatDateTimeTZ } from '@/helpers/dates';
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

// --- Calendar Logic ---
const daysInMonth = computed(() => {
    const startOfMonth = currentViewDate.value.startOf('month');
    const endOfMonth = currentViewDate.value.endOf('month');
    const todayStr = today.format('YYYY-MM-DD');
    const currentMonthStr = startOfMonth.format('MM');

    const holidayMap = new Map();
    const leaveMap = new Map();

    // 1. Populate Holidays
    props.holidays.forEach(h => {
        const hDate = dayjs(h.holiday_date);
        const monthDay = hDate.format('MM-DD');
        
        if (h.is_recurring && hDate.format('MM') === currentMonthStr) {
            holidayMap.set(monthDay, h);
        } else if (hDate.isBetween(startOfMonth, endOfMonth, 'day', '[]')) {
            holidayMap.set(hDate.format('YYYY-MM-DD'), h);
        }
    });

    // 2. Populate Leave Map (Supporting Multiple Requests)
    props.leave_requests.forEach(l => {
        let current = dayjs(l.start_date);
        const end = dayjs(l.end_date);

        while (current.isSameOrBefore(end, 'day')) {
            if (current.isBetween(startOfMonth, endOfMonth, 'day', '[]')) {
                const dateKey = current.format('YYYY-MM-DD');
                
                // Get existing array for this date, or start a new one
                const existingLeaves = leaveMap.get(dateKey) || [];
                existingLeaves.push(l);
                
                leaveMap.set(dateKey, existingLeaves);
            }
            current = current.add(1, 'day');
        }
    });

    const days = [];
    
    // Padding
    for (let i = 0; i < startOfMonth.day(); i++) {
        days.push({ padding: true });
    }

    // Build the Days
    for (let d = 1; d <= startOfMonth.daysInMonth(); d++) {
        const dateObj = startOfMonth.date(d);
        const dateStr = dateObj.format('YYYY-MM-DD');
        const monthDayStr = dateObj.format('MM-DD');

        days.push({ 
            day: d, 
            date: dateStr, 
            holiday: holidayMap.get(dateStr) || holidayMap.get(monthDayStr),
            // This is now an ARRAY of leave requests
            leave_requests: leaveMap.get(dateStr) || [], 
            isToday: dateStr === todayStr,
            isPast: dateObj.isBefore(today, 'day'),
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
            label: 'Requestor',
            sortable: true,
            sort_label: 'requestor',
            width: 'w-36'
        },       
        {
            label: 'Department',
            sortable: true,
            sort_label: 'department',
            width: 'w-36'
        },    
        {
            label: 'Start Date',
            sortable: true,
            sort_label: 'start_date',
            width: 'w-36'
        },
        {
            label: 'End Date',
            sortable: true,
            sort_label: 'end_date',
            width: 'w-36'
        },
        {
            label: 'Total Days',
            sortable: true,
            sort_label: 'total_days',
            width: 'w-12'
        },
        {
            label: 'Reason',
            sortable: true,
            sort_label: 'reason',
            width: 'w-40'
        }, 
        {
            label: 'Approver',
            sortable: true,
            sort_label: 'approver',
            width: 'w-36'
        },
        {
            label: 'Approved Date',
            sortable: true,
            sort_label: 'approved_date',
            width: 'w-36'
        },
        {
            label: 'Status',
            sortable: true,
            sort_label: 'status.name',
            width: 'w-40'
        },
    ],
    filters: {
        search: route().params.search ?? '',
        field: route().params.field ?? '',
        id: route().params.id ?? '',
    },
    sort: route().params.sort ?? 'start_date',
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
                                                        :heading="`Delete Leave Request`" 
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
                                    <Table  :loading="loading" :columns="table.columns.length" :items_length="props.leave_requests.data.length" :min_width="1500">
                                        <template v-slot:head>
                                            <div class="flex justify-begin">
                                                <SmartTH :table="table" @refresh="refreshList" />
                                            </div>
                                            <div class="flex justify-end">
                                                <CreateButton 
                                                    :compact="isCompact"
                                                    :admin="$page.props.auth.user.admin" 
                                                    :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                    :href="route('leave_request.create', { date: today })" 
                                                    :dynamic="true" 
                                                />
                                            </div>
                                        </template>

                                            <tr class="border-b border-gray-200" v-for="leave_request in leave_requests.data" :key="leave_request.id">
                                                <td class="p-2 text-left">
                                                    <Link :href="route('leave_request.show', leave_request.id)">
                                                        {{ leave_request.user.full_name }}
                                                    </Link>
                                                </td>
                                                <td class="p-2 text-left">
                                                    <Link :href="($page.props.auth.user.role?.permissions?.['department'] ?? 0 >= 1 ? route('department.show', leave_request.department.id) : '')"v-if="leave_request.department">
                                                        {{ leave_request.department.name }}
                                                    </Link>
                                                </td>
                                                <td class="p-2 text-left">{{ formatDateTimeTZ(leave_request.start_date) }}</td>
                                                <td class="p-2 text-left">{{ formatDateTimeTZ(leave_request.end_date) }}</td>
                                                <td class="p-2 text-left">{{ leave_request.total_days }}</td>
                                                <td class="p-2 text-left">{{ leave_request.reason }}</td>                     
                                                <td class="p-2 text-left">{{ leave_request.approver.full_name }}</td>
                                                <td class="p-2 text-left">{{ formatDateTimeTZ(leave_request.approved_date) }}</td>
                                                <td class="p-2 text-left">{{ leave_request.status.name }}</td>
                                                <td class="p-2 text-right ">
                                                    <span class="flex gap-2 items-center justify-end">
                                                        <EditButton 
                                                            :compact="isCompact"
                                                            :admin="$page.props.auth.user.admin" 
                                                            :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                            :block="leave_request.approved" 
                                                            :href="route('leave_request.edit', leave_request.id)" 
                                                            :dynamic="true" 
                                                        />
                                                        <DeleteButton 
                                                            :compact="isCompact"
                                                            :heading="`Delete Leave Request`" 
                                                            :admin="$page.props.auth.user.admin" 
                                                            :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                            :block="leave_request.approved" 
                                                            :href="route('leave_request.destroy', leave_request.id)" 
                                                        />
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