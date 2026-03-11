<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    holidays: Array,
    past: Boolean,
});

const currentViewDate = ref(dayjs()); 
const today = dayjs();
const loading = ref(false);
const isCompact = ref(false);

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
    // 1. Check if we need to fetch past holidays
    const needsPastHolidays = newDate.isBefore(today, 'month');
    
    // 2. Trigger Inertia reload if the 'past' state doesn't match our new destination
    if (needsPastHolidays !== props.past) {
        loading.value = true;
        router.get(route('holiday.index'), { past: needsPastHolidays }, {
            only: ['holidays', 'past'],
            preserveState: true,
            onSuccess: () => { loading.value = false; },
            onError: () => { loading.value = false; }
        });
    }
    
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

const breadcrumbs = [
    { label: 'Leave Management', href: '' },
    { label: 'Admin', href: '' },
    { label: 'Holidays', href: route('holiday.index') },
];
</script>

<template>
    <Head title="Holiday Calendar" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Holiday Calendar
            </h2>
        </template>

        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="encapsulate">
                <div class="py-4">
                    <div class="sm:px-6 lg:px-8">
                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8">
                            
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
                                        <template v-if="cell.holiday">
                                            <EditButton 
                                                :compact="isCompact"
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('holiday.edit', cell.holiday.id)" 
                                                :dynamic="true" 
                                            />
                                            <DeleteButton 
                                                :compact="isCompact"
                                                :heading="`Delete ${cell.holiday.name}`" 
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('holiday.destroy', cell.holiday.id)" 
                                            />
                                        </template>

                                        <template v-else>
                                            <CreateButton 
                                                :compact="isCompact"
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('holiday.create', { date: cell.date })" 
                                                :dynamic="true" 
                                            />
                                        </template>
                                    </div>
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