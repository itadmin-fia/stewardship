<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import { Head, router, Link, usePage } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import isBetween from 'dayjs/plugin/isBetween';
import isSameOrBefore from 'dayjs/plugin/isSameOrBefore';
import Checkbox from '@/Components/Checkbox.vue'
import { ChevronLeftIcon, ChevronRightIcon, DocumentMagnifyingGlassIcon } from '@heroicons/vue/24/outline';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import { formatDateTimeTZ } from '@/helpers/dates';
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';
import ViewButton from '@/Components/ViewButton.vue';

// Initialize Dayjs Plugins
dayjs.extend(isBetween);
dayjs.extend(isSameOrBefore);

const props = defineProps({
    leave_requests: Object, 
    departments: Array,
    leave_types: Array,
    statuses: Array,
    approvers: Array,
    requests: Array,
    holidays: Array,
});

const page = usePage();

const getInitialDate = () => {
    const { month, year } = route().params;
    if (month && year) {
        return dayjs().year(year).month(month - 1).date(1);
    }
    return dayjs();
};

const currentViewDate = ref(getInitialDate());
const today = dayjs();
const loading = ref(false);
const isCompact = ref(false);
const calendar = ref(route().params.calendar !== 'false');

const refreshCalendarData = () => {
    loading.value = true;
    router.get(route('leave_request.index'), {
        calendar: calendar.value,
        month: currentViewDate.value.month() + 1,
        year: currentViewDate.value.year(),
        approved: route().params.approved,
    }, {
        preserveState: true,
        only: ['leave_requests', 'holidays'],
        onSuccess: () => { loading.value = false },
        onError: () => { loading.value = false }
    });
};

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

watch(calendar, (newVal) => {
    loading.value = true;
    props.leave_requests = [];
    router.get(route('leave_request.index'), {
        calendar: newVal,
        approved: route().params.approved,
        month: currentViewDate.value.month() + 1,
        year: currentViewDate.value.year(),
    }, {
        onSuccess: () => { loading.value = false }
    });
});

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
    if (leave_id) {
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.delete('leave_request');
        const newRelativePathQuery = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
        window.history.replaceState({}, '', newRelativePathQuery);
        loading.value = true;
        router.get(route('leave_request.show', leave_id), {}, {
            preserveState: true,
            preserveScroll: true,
            onFinish: () => { loading.value = false; }
        });
    }
});

onUnmounted(() => {
    window.removeEventListener('resize', checkWidth);
});

const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
const years = Array.from({ length: 16 }, (_, i) => today.year() - 5 + i);

// --- Calendar Logic ---
const daysInMonth = computed(() => {
    const startOfMonth = currentViewDate.value.startOf('month');
    const endOfMonth = currentViewDate.value.endOf('month');
    const todayStr = today.format('YYYY-MM-DD');
    const currentMonthStr = startOfMonth.format('MM');

    const holidayMap = new Map();
    const leaveMap = new Map(); // DateStr -> Array of Slots [LeaveObj, null, LeaveObj]

    // 1. Map Holidays
    props.holidays.forEach(h => {
        const hDate = dayjs(h.holiday_date);
        if (h.is_recurring && hDate.format('MM') === currentMonthStr) {
            holidayMap.set(hDate.format('MM-DD'), h);
        } else if (hDate.isBetween(startOfMonth, endOfMonth, 'day', '[]')) {
            holidayMap.set(hDate.format('YYYY-MM-DD'), h);
        }
    });

    // 2. Map Leaves (UTC -> Local + Lane Stacking)
    const allLeaves = props.leave_requests.data || props.leave_requests;
    
    // Sort leaves: Longest first ensures better visual stacking
    const sortedLeaves = [...allLeaves].sort((a, b) => {
        const durA = dayjs(a.end_date).diff(dayjs(a.start_date));
        const durB = dayjs(b.end_date).diff(dayjs(b.start_date));
        return durB - durA || dayjs(a.start_date).diff(dayjs(b.start_date));
    });

    sortedLeaves.forEach(l => {
        const localStart = dayjs(l.start_date + 'Z');
        const localEnd = dayjs(l.end_date + 'Z');
        const startStr = localStart.format('YYYY-MM-DD');
        const endStr = localEnd.format('YYYY-MM-DD');

        // A. Find first slot available across all days of this leave
        let slot = 0;
        let slotFound = false;
        while (!slotFound) {
            let isAvailable = true;
            let check = dayjs(startStr);
            while (check.isSameOrBefore(dayjs(endStr), 'day')) {
                const daySlots = leaveMap.get(check.format('YYYY-MM-DD')) || [];
                if (daySlots[slot]) {
                    isAvailable = false;
                    break;
                }
                check = check.add(1, 'day');
            }
            if (isAvailable) slotFound = true;
            else slot++;
        }

        // B. Fill the lane
        let fill = dayjs(startStr);
        while (fill.isSameOrBefore(dayjs(endStr), 'day')) {
            const dateStr = fill.format('YYYY-MM-DD');
            if (!leaveMap.has(dateStr)) leaveMap.set(dateStr, []);
            
            leaveMap.get(dateStr)[slot] = {
                ...l,
                isStart: dateStr === startStr,
                isEnd: dateStr === endStr,
                showLabel: dateStr === startStr || fill.day() === 0
            };
            fill = fill.add(1, 'day');
        }
    });

    const days = [];
    for (let i = 0; i < startOfMonth.day(); i++) { days.push({ padding: true }); }

    for (let d = 1; d <= startOfMonth.daysInMonth(); d++) {
        const dateObj = startOfMonth.date(d);
        const dateStr = dateObj.format('YYYY-MM-DD');
        const monthDayStr = dateObj.format('MM-DD');

        days.push({ 
            day: d, 
            date: dateStr, 
            holiday: holidayMap.get(dateStr) || holidayMap.get(monthDayStr),
            leave_requests: leaveMap.get(dateStr) || [], 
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

const show_total = false;

const table = ref({
    columns: [
        { label: 'Requestor', sortable: true, sort_label: 'requestor', width: 'w-36' },       
        { label: 'Department', sortable: true, sort_label: 'department', width: 'w-28' },    
        { label: 'Start Date', sortable: true, sort_label: 'start_date', width: 'w-40' },
        { label: 'End Date', sortable: true, sort_label: 'end_date', width: 'w-40' },
        ...(show_total ? [{ label: 'Days', sortable: true, sort_label: 'total_days', width: 'w-12' }] : []),
        { label: 'Approver', sortable: true, sort_label: 'approver', width: 'w-36' },
        { label: 'Approved Date', sortable: true, sort_label: 'approved_date', width: 'w-40' },
        { label: 'Status', sortable: true, sort_label: 'status.name', width: 'w-36' },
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
        month: currentViewDate.value.month() + 1,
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

const check_view = (leave) => {
    const $user = page.props.auth.user;
    return ($user?.admin || ($user?.role?.permissions?.['leave_request'] ?? 0) > 5 || $user?.id === leave.approver_id || $user?.id === leave.user_id);    
} 
</script>

<template>
    <Head :title="pageLabel" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ pageLabel }}
                <div class="flex items-center gap-4">
                    <a v-if="$page.props.auth.user.admin || ($page.props.auth.user.role?.permissions?.['leave_request'] ?? 0) > 5"
                        title="View Data Link Spreadsheet"
                        href="https://docs.google.com/spreadsheets/d/10fi60vdKk09jQOGL3A8-RV9wcLUt3ppokXlrt4AdzD4/edit" 
                        target="_blank" 
                        rel="noopener noreferrer"
                        class="px-2 py-1 inline-flex items-center bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        <DocumentMagnifyingGlassIcon class="h-5 w-5 text-white"/>Sheet
                    </a>
                    <CreateButton 
                        tooltip="Create Leave Request"
                        :admin="$page.props.auth.user.admin" 
                        :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                        :href="route('leave_request.create', { date: today.format('YYYY-MM-DD') })" 
                        :dynamic="true" 
                    />
                </div>
            </h2>
        </template>

        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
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
                                        'border-r border-b relative group min-h-[110px] flex flex-col',
                                        cell.padding ? 'bg-gray-50/50' : '',
                                        cell.holiday ? 
                                            cell.holiday.is_non_working ? 'bg-red-50/60 hover:bg-red-50' : 
                                            cell.holiday.is_working ? 'bg-yellow-50/60 hover:bg-yellow-50' :                                                 
                                            'bg-blue-50/60 hover:bg-blue-50' : 
                                            'bg-white hover:bg-slate-50',
                                        cell.isToday ? 'ring-2 ring-inset ring-blue-500 z-10' : ''
                                    ]">
                                    
                                    <div class="flex justify-between items-start mb-1">
                                        <span v-if="!cell.padding" :class="[
                                            'text-sm pl-2 pt-2', 
                                            cell.holiday 
                                                ? ['font-bold', cell.holiday.is_non_working ? 'text-red-600' : cell.holiday.is_working ? 'text-yellow-600' : 'text-blue-600'] 
                                                : 'text-gray-500'
                                        ]">
                                            {{ cell.day }}
                                        </span>

                                        <div v-if="cell.holiday" class="flex flex-col items-end text-right overflow-hidden ml-2">
                                            <span :class="[
                                                'text-[10px] pr-2 pt-2 sm:text-xs leading-tight font-medium truncate w-full',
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

                                    <div class="flex flex-col gap-1 flex-grow overflow-hidden">
                                        <template v-for="(leave, slotIdx) in cell.leave_requests" :key="slotIdx">
                                            <Link v-if="leave && check_view(leave) === true" 
                                                :href="route('leave_request.show', leave.id)"
                                                :style="{ 
                                                        backgroundColor: leave.leave_type?.color + '20', 
                                                        color: leave.leave_type?.color,                 
                                                        borderColor: leave.leave_type?.color + '40',
                                                        // Add the diagonal stripes if not approved
                                                        backgroundImage: !leave.approved_date 
                                                            ? `repeating-linear-gradient(45deg, transparent, transparent 5px, ${leave.leave_type?.color}15 5px, ${leave.leave_type?.color}15 10px)` 
                                                            : 'none'
                                                    }"
                                                :class="[
                                                    'block text-[10px] h-5 leading-5 px-1 truncate border-y relative transition-all font-medium',
                                                    leave.isStart ? 'rounded-l-md ml-1 border-l' : '-ml-2 border-l-0',
                                                    leave.isEnd ? 'rounded-r-md mr-1 border-r' : '-mr-2 border-r-0',
                                                    !leave.approved_date ? 'opacity-80' : '',
                                                ]"
                                            >
                                                {{ (leave.showLabel ? leave.user.full_name + ' - ' + leave.leave_type.name : '') }}
                                            </Link>
                                            <div v-else :style="{ 
                                                        backgroundColor: leave.leave_type?.color + '20', 
                                                        color: leave.leave_type?.color,                 
                                                        borderColor: leave.leave_type?.color + '40',
                                                        // Add the diagonal stripes if not approved
                                                        backgroundImage: !leave.approved_date 
                                                            ? `repeating-linear-gradient(45deg, transparent, transparent 5px, ${leave.leave_type?.color}15 5px, ${leave.leave_type?.color}15 10px)` 
                                                            : 'none'
                                                    }"
                                                :class="[
                                                    'block text-[10px] h-5 leading-5 px-1 truncate border-y relative transition-all font-medium',
                                                    leave.isStart ? 'rounded-l-md ml-1 border-l' : '-ml-2 border-l-0',
                                                    leave.isEnd ? 'rounded-r-md mr-1 border-r' : '-mr-2 border-r-0',
                                                    !leave.approved_date ? 'opacity-80' : '',
                                                ]">{{ (leave.showLabel ? leave.user.full_name + ' - ' + leave.leave_type.name : '') }}</div>
                                        </template>
                                    </div>

                                    <div v-if="!cell.padding" class="absolute bottom-1 right-1 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 p-0.5 rounded shadow-sm z-20">
                                        <CreateButton 
                                            tooltip="Create Leave Request"
                                            :compact="isCompact"
                                            :admin="$page.props.auth.user.admin" 
                                            :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" 
                                            :block="false" 
                                            :href="route('leave_request.create', { date: cell.date })" 
                                            :dynamic="true" 
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <template v-else>
                            <SmartSearch :table="table" :buildDbMethod="buildSmartDB" @refresh="refreshList" v-model="table.filters.search" />
                            <Table :loading="loading" :columns="table.columns.length" :items_length="props.leave_requests.data?.length || 0" :min_width="1500">
                                <template v-slot:head>
                                    <SmartTH :table="table" @refresh="refreshList" />
                                </template>

                                <tr class="border-b" v-for="leave_request in (props.leave_requests.data || props.leave_requests)" :key="leave_request.id">
                                    <td class="p-2"><Link :href="route('leave_request.show', leave_request.id)">{{ leave_request.user.full_name }}</Link></td>
                                    <td class="p-2">{{ leave_request.department?.name }}</td>
                                    <td class="p-2">{{ leave_request.formatted_start_date }}</td>
                                    <td class="p-2">{{ leave_request.formatted_end_date }}</td>
                                    <td v-if="total_days" class="p-2">{{ leave_request.total_days }}</td>                  
                                    <td class="p-2">{{ leave_request.approver?.full_name }}</td>
                                    <td class="p-2">{{ formatDateTimeTZ(leave_request.approved_date) }}</td>
                                    <td class="p-2">{{ leave_request.status?.name }}</td>
                                    <td class="p-2 text-right">
                                        <div class="flex gap-2 justify-end">
                                            <ViewButton tooltip="View Leave Request" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" :href="route('leave_request.show', leave_request.id)" :dynamic="true" />
                                            <EditButton tooltip="Edit Leave Request" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" :href="route('leave_request.edit', leave_request.id)" :dynamic="true" />
                                            <DeleteButton tooltip="Delete Leave Request" :heading="`Delete ${leave_request.leave_type.name}?`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['leave_request'] ?? 0" :href="route('leave_request.destroy', leave_request.id)" />
                                        </div>
                                    </td>
                                </tr>
                            </Table>
                            <PaginationLinks :pagination="props.leave_requests" />
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>