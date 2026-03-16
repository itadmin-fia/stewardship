<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Head, router, Link } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import isBetween from 'dayjs/plugin/isBetween';
import isSameOrBefore from 'dayjs/plugin/isSameOrBefore';
import isSameOrAfter from 'dayjs/plugin/isSameOrAfter';
import utc from 'dayjs/plugin/utc';
import timezone from 'dayjs/plugin/timezone';
import Checkbox from '@/Components/Checkbox.vue'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import { formatDateTimeTZ } from '@/helpers/dates';
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';

// Initialize Dayjs Plugins
dayjs.extend(isBetween);
dayjs.extend(isSameOrBefore);
dayjs.extend(isSameOrAfter);
dayjs.extend(utc);
dayjs.extend(timezone);

const props = defineProps({
    leave_requests: Object, // Changed to Object as it's likely paginated
    departments: Array,
    leave_types: Array,
    statuses: Array,
    approvers: Array,
    requests: Array,
    holidays: Array,
});

const getInitialDate = () => {
    const { month, year } = route().params;
    if (month && year) {
        // Construct date: year, month (0-indexed), and 1st day
        return dayjs().year(year).month(month - 1).date(1);
    }
    return dayjs();
};

const currentViewDate = ref(getInitialDate());
const today = dayjs();
const loading = ref(false);
const isCompact = ref(false);
const calendar = ref(route().params.calendar !== 'false'); // Sync with URL state

// Trigger a server-side fetch whenever calendar view or date window changes
const refreshCalendarData = () => {
    loading.value = true;
    router.get(route('leave_request.index'), {
        calendar: calendar.value,
        month: currentViewDate.value.month() + 1, // Carbon is 1-indexed, JS is 0-indexed
        year: currentViewDate.value.year(),
        approved: route().params.approved,
    }, {
        preserveState: true,
        only: ['leave_requests', 'holidays'], // Only fetch the changing data
        onSuccess: () => { loading.value = false },
        onError: () => { loading.value = false }
    });
};

// Updated Navigation Functions
const navigate = (dir) => {
    currentViewDate.value = dir === 'next' 
        ? currentViewDate.value.add(1, 'month') 
        : currentViewDate.value.subtract(1, 'month');
    refreshCalendarData();
};

const jumpToDate = (type, val) => {
    currentViewDate.value = type === 'month' 
        ? currentViewDate.value.month(val) 
        : currentViewDate.value.year(val);
    refreshCalendarData();
};

// Watch for the calendar toggle to switch between Table (Paginated) and Calendar (Full Month)
watch(calendar, (newVal) => {
    loading.value = true;
    router.get(route('leave_request.index'), {
        calendar: newVal,
        approved: route().params.approved,
        // Reset to today's month/year when switching back to calendar
        month: currentViewDate.value.month() + 1, // Carbon is 1-indexed, JS is 0-indexed
        year: currentViewDate.value.year(),
    }, {
        onSuccess: () => { loading.value = false }
    });
});

// Fixed: Correctly determine "approved" status from route params
const approvedStatus = computed(() => {
    const val = route().params.approved?.toLowerCase();
    if (val === 'true') return 1;
    if (val === 'false') return 0;
    return -1;
});

const checkWidth = () => {
    isCompact.value = window.innerWidth < 1024; 
};

onMounted(() => {
    checkWidth();
    window.addEventListener('resize', checkWidth);
    const leave_id = route().params.leave_request;

    // Check if an ID was passed in the URL (e.g., /leave-requests?leave_request=123)
    if (leave_id) 
    {
        router.get(route('leave_request.show', leave_id), {}, {
        preserveState: true,
        preserveScroll: true,
        });
    }
});

onUnmounted(() => {
    window.removeEventListener('resize', checkWidth);
});

const months = [
    "January", "February", "March", "April", "May", "June",
    "July", "August", "September", "October", "November", "December"
];
const years = Array.from({ length: 16 }, (_, i) => today.year() - 5 + i);

// --- Calendar Logic ---
const daysInMonth = computed(() => {
    const startOfMonth = currentViewDate.value.startOf('month');
    const endOfMonth = currentViewDate.value.endOf('month');
    const todayStr = today.format('YYYY-MM-DD');
    const currentMonthStr = startOfMonth.format('MM');

    const holidayMap = new Map();
    const leaveMap = new Map();

    // 1. Map Holidays
    props.holidays.forEach(h => {
        const hDate = dayjs(h.holiday_date);
        if (h.is_recurring && hDate.format('MM') === currentMonthStr) {
            holidayMap.set(hDate.format('MM-DD'), h);
        } else if (hDate.isBetween(startOfMonth, endOfMonth, 'day', '[]')) {
            holidayMap.set(hDate.format('YYYY-MM-DD'), h);
        }
    });

    // 2. Map Leaves (UTC -> Local)
    const allLeaves = props.leave_requests.data || props.leave_requests;
    allLeaves.forEach(l => {
        const localStart = dayjs.utc(l.start_date).local();
        const localEnd = dayjs.utc(l.end_date).local();
        
        let current = localStart.startOf('day');
        const end = localEnd.startOf('day');
        
        // Loop safety + Increment logic
        while (current.isSameOrBefore(end, 'day')) {
            const dateStr = current.format('YYYY-MM-DD');
            if (!leaveMap.has(dateStr)) leaveMap.set(dateStr, []);
            leaveMap.get(dateStr).push(l);
            current = current.add(1, 'day'); // CRITICAL: Incrementing breaks the loop
        }
    });

    const days = [];
    // Padding
    for (let i = 0; i < startOfMonth.day(); i++) {
        days.push({ padding: true });
    }

    // Actual Days
    for (let d = 1; d <= startOfMonth.daysInMonth(); d++) {
        const dateObj = startOfMonth.date(d);
        const dateStr = dateObj.format('YYYY-MM-DD');
        const monthDayStr = dateObj.format('MM-DD');

        const leavesOnDay = (leaveMap.get(dateStr) || []).map(l => {
            const localStart = dayjs.utc(l.start_date).local();
            const localEnd = dayjs.utc(l.end_date).local();

            const isStart = localStart.isSame(dateObj, 'day');
            const isEnd = localEnd.isSame(dateObj, 'day');
            const isRowStart = dateObj.day() === 0;

            return {
                ...l,
                isStart,
                isEnd,
                showLabel: isStart || isRowStart
            };
        });

        days.push({ 
            day: d, 
            date: dateStr, 
            holiday: holidayMap.get(dateStr) || holidayMap.get(monthDayStr),
            leave_requests: leavesOnDay,
            isToday: dateStr === todayStr,
            isPast: dateObj.isBefore(today, 'day'),
        });
    }
    return days;
});

const goToDate = (date) => {
    currentViewDate.value = dayjs(date);
    refreshCalendarData();
};

const table = ref({
    columns: [
        { label: 'Requestor', sortable: true, sort_label: 'requestor', width: 'w-36' },       
        { label: 'Department', sortable: true, sort_label: 'department', width: 'w-36' },    
        { label: 'Start Date', sortable: true, sort_label: 'start_date', width: 'w-36' },
        { label: 'End Date', sortable: true, sort_label: 'end_date', width: 'w-36' },
        { label: 'Days', sortable: true, sort_label: 'total_days', width: 'w-12' },
        { label: 'Reason', sortable: true, sort_label: 'reason', width: 'w-40' }, 
        { label: 'Approver', sortable: true, sort_label: 'approver', width: 'w-36' },
        { label: 'Approved Date', sortable: true, sort_label: 'approved_date', width: 'w-36' },
        { label: 'Status', sortable: true, sort_label: 'status.name', width: 'w-40' },
    ],
    filters: {
        search: route().params.search ?? '',
        field: route().params.field ?? '',
        id: route().params.id ?? '',
    },
    sort: route().params.sort ?? 'start_date',
    sort_direction: route().params.sort_direction ?? 'asc',
});

const buildSmartDB = () => {
    let $db = [];
    props.departments.forEach(item => $db.push({id: item.id, text: item.name, field: 'Department'}));
    props.leave_types.forEach(item => $db.push({id: item.id, text: item.name, field: 'Leave Type'}));
    props.statuses.forEach(item => $db.push({id: item.id, text: item.name, field: 'Status'}));
    props.approvers.forEach(item => $db.push({id: item.id, text: item.full_name, field: 'Approver'}));
    props.requests.forEach(item => {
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
        ...table.value.filters,
        approved: route().params.approved,
        calendar: false,
        month: currentViewDate.value.month() + 1, // Carbon is 1-indexed, JS is 0-indexed
        year: currentViewDate.value.year(),
        sort: table.value.sort, 
        sort_direction: table.value.sort_direction
    }, {
        preserveState: true,
        onSuccess: () => { loading.value = false },
        onError: () => { loading.value = false }
    })
}

const pageLabel = computed(() => {
    if (approvedStatus.value === 1) return 'Approved Leave';
    if (approvedStatus.value === 0) return 'Leave Approvals';
    return 'Leave Requests';
});

const breadcrumbs = computed(() => [
    { label: 'Leave Management', href: '' },
    { label: pageLabel.value, href: '' },
]);

const holidayTooltip = (hol) => {
    return `${hol.name}: ${(hol.is_recurring ? 'Annual ' : '')}${(hol.is_non_working ? 'Special Non-Working ' : '')}${(hol.is_working ? 'Special Working' : '')}`;
}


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
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                            <div class="mb-4">
                                <Checkbox v-model:checked="calendar" label="Calendar View" />
                            </div>

                            <div class="overflow-x-auto" v-if="calendar">                            
                                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                                    <h2 class="text-2xl font-bold text-gray-800 hidden lg:block">
                                        {{ currentViewDate.format('MMMM YYYY') }}
                                    </h2> 
                                    <div class="flex gap-2">
                                        <select :value="currentViewDate.month()" @change="jumpToDate('month', $event.target.value)" class="border-gray-300 rounded-md text-sm">
                                            <option v-for="(month, index) in months" :key="month" :value="index">{{ month }}</option>
                                        </select>
                                        <select :value="currentViewDate.year()" @change="jumpToDate('year', $event.target.value)" class="border-gray-300 rounded-md text-sm">
                                            <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                                        </select>
                                    </div>
                                    <div class="flex gap-2">
                                        <button @click="navigate('prev')" class="p-2 border rounded hover:bg-gray-50"><ChevronLeftIcon class="h-4 w-4"/></button>
                                        <button @click="goToDate(dayjs())" class="px-4 py-2 border rounded hover:bg-gray-50 bg-gray-50 text-sm">Today</button>
                                        <button @click="navigate('next')" class="p-2 border rounded hover:bg-gray-50"><ChevronRightIcon class="h-4 w-4"/></button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-7 border-l border-t border-gray-200 min-h-[600px] relative">
                                    <div v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" 
                                        class="p-2 border-r border-b bg-gray-50 text-center text-xs font-bold uppercase text-gray-500">
                                        {{ day }}
                                    </div>
                                    
                                    <div v-for="(cell, idx) in daysInMonth" :key="idx" 
                                    	:aria-label="cell.holiday ? holidayTooltip(cell.holiday) : ''"
	                                    :title="cell.holiday ? holidayTooltip(cell.holiday) : ''"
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
                                        
                                        <div class="flex justify-between items-start mb-1 min-h-[1.5rem]">
                                            <span v-if="!cell.padding" :class="[
                                                'text-sm', 
                                                cell.holiday 
                                                    ? ['font-bold', cell.holiday.is_non_working ? 'text-red-600' : cell.holiday.is_working ? 'text-yellow-600' : 'text-blue-600'] 
                                                    : 'text-gray-500'
                                            ]">
                                                {{ cell.day }}
                                            </span>

                                            <div v-if="cell.holiday" class="flex flex-col items-end text-right overflow-hidden ml-2">
                                                <span :class="[
                                                    'text-[10px] sm:text-xs leading-tight font-medium truncate w-full',
                                                    cell.holiday.is_non_working ? 'text-red-800' : cell.holiday.is_working ? 'text-yellow-800' : 'text-blue-800'
                                                ]">
                                                    {{ cell.holiday.name }}
                                                    <div class="block">
                                                        <span v-if="cell.holiday.is_recurring" class="inline-flex italic text-[9px] opacity-70 pl-2">Annual</span>
                                                        <span v-if="cell.holiday.is_non_working" class="inline-flex italic text-[9px] opacity-70 pl-2">Special Non-Working</span>
                                                        <span v-if="cell.holiday.is_working" class="inline-flex italic text-[9px] opacity-70 pl-2">Special Working</span>
                                                    </div>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-1 flex-grow">
                                            <Link v-for="leave in cell.leave_requests" 
                                                :key="leave.id"
                                                :href="route('leave_request.show', leave.id)"
                                                :title="`${leave.user.full_name}: ${leave.reason}`"
                                                :class="[
                                                    'block text-[10px] py-0.5 px-1 truncate transition-all border-y z-0',
                                                    'bg-blue-100 text-blue-800 border-blue-200 hover:bg-blue-200',
                                                    leave.isStart ? 'rounded-l ml-1 border-l' : '-ml-1',
                                                    leave.isEnd ? 'rounded-r mr-1 border-r' : '-mr-1'
                                                ]">
                                                <span v-if="leave.showLabel" class="whitespace-nowrap">
                                                    <strong>{{ leave.user.full_name }}</strong> <span class="opacity-75">{{ leave.reason }}</span>
                                                </span>
                                                &nbsp;
                                            </Link>
                                        </div>

                                        <div v-if="!cell.padding" class="absolute bottom-1 right-1 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 p-0.5 rounded shadow-sm z-20">
                                            <CreateButton 
                                                tooltip="Create Leave Request"
                                                :compact="isCompact"
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('leave_request.create', { date: cell.date })" 
                                                :dynamic="true" 
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-else>
                                <div class="flex justify-between"> 
                                    <SmartSearch :table="table" :buildDbMethod="buildSmartDB" @refresh="refreshList" v-model="table.filters.search" />
                                    <div>
                                        <CreateButton 
                                            tooltip="Create Leave Request"
                                            :compact="isCompact"
                                            :admin="$page.props.auth.user.admin" 
                                            :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                            :href="route('leave_request.create', { date: today })" 
                                            :dynamic="true" 
                                        />
                                    </div>
                                </div>
                                <Table :loading="loading" :columns="table.columns.length" :items_length="props.leave_requests.data?.length || 0" :min_width="1500">
                                    <template v-slot:head>
                                        <SmartTH :table="table" @refresh="refreshList" />
                                    </template>

                                    <tr class="border-b" v-for="leave_request in (props.leave_requests.data || props.leave_requests)" :key="leave_request.id">
                                        <td class="p-2"><Link :href="route('leave_request.show', leave_request.id)">{{ leave_request.user.full_name }}</Link></td>
                                        <td class="p-2">{{ leave_request.department?.name }}</td>
                                        <td class="p-2">{{ formatDateTimeTZ(leave_request.start_date) }}</td>
                                        <td class="p-2">{{ formatDateTimeTZ(leave_request.end_date) }}</td>
                                        <td class="p-2">{{ leave_request.total_days }}</td>
                                        <td class="p-2">{{ leave_request.reason }}</td>                     
                                        <td class="p-2">{{ leave_request.approver?.full_name }}</td>
                                        <td class="p-2">{{ formatDateTimeTZ(leave_request.approved_date) }}</td>
                                        <td class="p-2">{{ leave_request.status?.name }}</td>
                                        <td class="p-2 text-right">
                                            <div class="flex gap-2 justify-end">
                                                <EditButton tooltip="Edit Leave Request" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" :block="false" :href="route('leave_request.edit', leave_request.id)" />
                                                <DeleteButton tooltip="Delete Leave Request" :heading="`Delete ${leave_request.leave_type.name} Leave?`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" :block="false" :href="route('leave_request.destroy', leave_request.id)" />
                                            </div>
                                        </td>
                                    </tr>
                                </Table>
                                <PaginationLinks :pagination="props.leave_requests" />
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