<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { ref, computed } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import dayjs from 'dayjs';

const props = defineProps({
    holidays: Array,
    past: Boolean,
});

const currentViewDate = ref(dayjs()); 
const today = dayjs();
const loading = ref(false);

const daysInMonth = computed(() => {
    const startOfMonth = currentViewDate.value.startOf('month');
    const days = [];
    
    // Grid Padding
    for (let i = 0; i < startOfMonth.day(); i++) {
        days.push({ padding: true });
    }

    for (let d = 1; d <= startOfMonth.daysInMonth(); d++) {
        const dateStr = startOfMonth.date(d).format('YYYY-MM-DD');
        const dateObj = startOfMonth.date(d);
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
            holiday,
            isToday: dateStr === today.format('YYYY-MM-DD'),
            isPast: isPast
        });
    }
    return days;
});

const navigate = (direction) => {
    const newDate = direction === 'next' 
        ? currentViewDate.value.add(1, 'month') 
        : currentViewDate.value.subtract(1, 'month');

    // Trigger partial reload for past holidays if needed
    if (newDate.isBefore(today, 'month') && !props.past) {
        loading.value = true;
        router.get(route('holiday.index'), { past: true }, {
            only: ['holidays', 'past'],
            preserveState: true,
            onSuccess: () => { loading.value = false; },
            onError: () => { loading.value = false; }
        });
    }
    
    currentViewDate.value = newDate;
};

const breadcrumbs = [
    { label: 'Settings', href: '' },
    { label: 'Leave Management', href: '' },
    { label: 'Holidays', href: route('holiday.index') },
];
</script>

<template>
    <Head title="Holiday Calendar" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Holiday Calendar
                <CreateButton 
                    :admin="$page.props.auth.user.admin" 
                    :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                    :href="route('holiday.create')" 
                    :dynamic="true"
                />
            </h2>
        </template>

        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="encapsulate">
                <div class="py-4">
                    <div class="sm:px-6 lg:px-8">
                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8">
                            
                            <div class="flex justify-between items-center mb-6">
                                <h2 class="text-2xl font-bold flex items-center">
                                    {{ currentViewDate.format('MMMM YYYY') }}
                                </h2>
                                <div class="flex gap-2">
                                    <button @click="navigate('prev')" class="px-4 py-2 border rounded hover:bg-gray-50 transition">Prev</button>
                                    <button @click="currentViewDate = dayjs()" class="px-4 py-2 border rounded hover:bg-gray-50 transition">Today</button>
                                    <button @click="navigate('next')" class="px-4 py-2 border rounded hover:bg-gray-50 transition">Next</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-7 border-l border-t border-gray-200 min-h-[600px]">
                                <div v-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']" :key="day" 
                                    class="p-2 border-r border-b bg-gray-50 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                    {{ day }}
                                </div>
                                
                                <div v-for="(cell, idx) in daysInMonth" :key="idx" 
                                    :class="[
                                        'p-2 border-r border-b relative transition-all group',
                                        cell.padding ? 'bg-gray-50/50' : 'bg-white hover:bg-slate-50',
                                        cell.holiday ? 'bg-red-50/60' : '',
                                        cell.isToday ? 'ring-2 ring-inset ring-blue-500 z-10' : ''
                                    ]">
                                    
                                    <span v-if="!cell.padding" :class="['text-sm', cell.holiday ? 'font-bold text-red-600' : 'text-gray-500']">
                                        {{ cell.day }}
                                    </span>
                                    
                                    <div v-if="cell.holiday" class="mt-1 text-[10px] sm:text-xs leading-tight text-red-800 font-medium">
                                        {{ cell.holiday.name }}
                                        <span v-if="cell.holiday.is_recurring" class="block italic text-[9px] opacity-70">Annual</span>
                                    </div>

                                    <div v-if="!cell.padding" class="absolute top-1 right-1 flex opacity-0 group-hover:opacity-100 transition-opacity bg-white/80 rounded shadow-sm">
                                        <template v-if="cell.holiday">
                                            <EditButton 
                                                class="scale-75" 
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('holiday.edit', cell.holiday.id)" 
                                                :dynamic="true" 
                                            />
                                            <DeleteButton 
                                                class="scale-75" 
                                                :heading="`Delete ${cell.holiday.name}`" 
                                                :admin="$page.props.auth.user.admin" 
                                                :permission="$page.props.auth.user.role?.permissions?.['holiday'] ?? 0" 
                                                :block="cell.isPast" 
                                                :href="route('holiday.destroy', cell.holiday.id)" 
                                            />
                                        </template>
                                        <template v-else>
                                            <CreateButton 
                                                class="scale-75" 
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