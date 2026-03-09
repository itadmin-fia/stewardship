<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import InputLabel from '@/Components/InputLabel.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { computed, ref, watch, onMounted } from 'vue';
import { router } from '@inertiajs/vue3'
import throttle from 'lodash/throttle'
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { formatDate, formatDateForUrlParameter } from '@/helpers/dates'
import {formatCentsToPesos} from '@/helpers/currency'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import dayjs from 'dayjs';
import Checkbox from '@/Components/Checkbox.vue'

const props = defineProps({
    selected_menu_item: Object,
    selected_menu_items: Array,
});

const form = useForm({
    calendar: !route().params.calendar || route().params.calendar == 'true' ? true : false
});
const today = dayjs().format('YYYY-MM-DD')

const totalPrice = computed(() => props.selected_menu_item.meal_orders.reduce((total, meal) => total += meal.meal_type.price,0))

const pickedDate = ref(route().params.date ? dayjs(route().params.date) : dayjs())
const formattedDate = computed(() => dayjs(pickedDate.value).format('YYYY-MM-DD'))
watch(pickedDate, (value) => {
    if(value)
    {
        submit()
    }
})

const breadcrumbs = [
    {
        label: 'My Meal Orders',
        href: ''
    },
]

let status = ref('')
const month = computed(() => {
    return dayjs(pickedDate.value).format('MMMM')
})
const year = computed(() => {
    return dayjs(pickedDate.value).format('YYYY')
})
const submit = () => {
    form.get(route('user_meal_order.index', [dayjs(pickedDate.value).format('YYYY-MM-DD')]), {
        preserveScroll: true,
        onSuccess: (response) => {
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

const startDate = ref(route().params.date ? dayjs(route().params.date) : dayjs())
const subtractMonth = () => {
    pickedDate.value = dayjs(pickedDate.value).subtract(1, 'month').format('YYYY-MM-DD')
    setDays()
}
const addMonth = () => {
    pickedDate.value = dayjs(pickedDate.value).add(1, 'month').format('YYYY-MM-DD')
    setDays()
}
const dayRows = ref([]);
const setDays = () => {
    dayRows.value = []
    let currentDay = dayjs(startDate.value.toISOString()).startOf('month')
    let endDay = currentDay.clone().endOf('month')
    let currentRow = 0
    dayRows.value.push({days: []})
    for(let i = 0; i < currentDay.day(); i++)
    {
        dayRows.value[currentRow].days.push('')
    }
    while(currentDay.isBefore(endDay))
    {
        let item = props.selected_menu_items.find(smi => currentDay.isSame(dayjs(smi.date), 'day'))
        if(item) {
            dayRows.value[currentRow].days.push({
                date: currentDay.format('DD MMMM'),
                save_date: currentDay.format('YYYY-MM-DD'),
                has_orders: !!item.meal_orders_count,
                meal_count: item.meal_orders_count
            })
        } else {
            dayRows.value[currentRow].days.push({
                date: currentDay.format('DD MMMM'),
                save_date: currentDay.format('YYYY-MM-DD'),
                has_orders: false,
                meal_count: -1
            })
        }
        
        if(currentDay.day() == 6)
        {
            currentRow++
            dayRows.value.push({days: []})
        }
        currentDay = currentDay.add(1, 'day')
    }
}

onMounted(() => {
    setDays()
})

</script>

<template>
    <Head title="My Meal Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                My Meal Orders
                
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <div class="grid">
                            <div class="mb-4">
                                <Checkbox v-model:checked="form.calendar" label="Calendar View" />
                            </div>
                            <div class="overflow-x-auto" v-if="form.calendar">
                                <div class="flex items-center justify-between mb-2">
                                    <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="subtractMonth"><ChevronLeftIcon class="h-4 w-4 text-secondary-800"/></button>
                                    <span>{{ month }} {{ year }}</span>
                                    <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="addMonth"><ChevronRightIcon class="h-4 w-4 text-secondary-800"/></button>
                                </div>
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="day-tr">Sun</th>
                                            <th class="day-tr">Mon</th>
                                            <th class="day-tr">Tues</th>
                                            <th class="day-tr">Wed</th>
                                            <th class="day-tr">Thurs</th>
                                            <th class="day-tr">Fri</th>
                                            <th class="day-tr">Sat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="week in dayRows" >
                                            <td v-for="day in week.days" class="border border-gray-100 p-2 text-center" :class="{'bg-gray-200': day.meal_count === -1, 'bg-primary-100': today == day.save_date, 'bg-primary-500 text-white': day.save_date == formattedDate}">
                                                <button v-if="day.meal_count > -1" class="px-4 py-2 rounded shadow" :class="day.has_orders ? 'bg-green-100 text-green-900 hover:bg-green-300' : 'bg-red-100 text-red-900 hover:bg-red-300'" @click.prevent="pickedDate = dayjs(day.save_date)">
                                                    <div class="grid gap-2">
                                                        <span class="text-sm font-bold">{{ day.date }}</span>
                                                        <span class="text-xs">{{ day.meal_count }} {{ day.meal_count == 1 ? 'meal' : 'meals' }}</span>
                                                    </div>
                                                </button>
                                                <div class="grid gap-2" v-else>
                                                    <span class="text-sm font-bold">{{ day.date }}</span>
                                                    <span class="text-xs">No Lunch</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>  
                            </div>
                            <div v-else>
                                <div class="flex-1">
                                    <InputLabel for="date" value="Date" class="mb-1" />
                                    <VueDatePicker v-model="pickedDate" auto-apply :format="formatDate" :teleport="true" input-class-name="input" id="date" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                        <h3 class="font-bold">{{ selected_menu_item.menu_item.name }}</h3>
                        <div class="wysiwyg-content" v-html="selected_menu_item.description">
                        </div>
                        <div v-if="selected_menu_item?.meal_orders?.length" class="mt-4 grid">
                            <Table  :loading="false" :columns="3" :items_length="selected_menu_item.meal_orders.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width=""></TH>
                                    <TH heading="Meal Type" width="w-32"></TH>
                                    <TH heading="Price" justify="justify-end" width="w-32"></TH>
                                </tr>
                            </template>
                            <tr class="border-b border-gray-200" v-for="order in selected_menu_item.meal_orders">
                                <td class="p-2 text-left">
                                    {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                </td>
                                <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                <td class="p-2 text-right">{{ formatCentsToPesos(order.meal_type.price) }}</td>
                            </tr>
                            <tr class="bg-secondary-200">
                                <td class="p-2 text-left" colspan="2"></td>
                                <td class="p-2 text-right">{{ formatCentsToPesos(totalPrice) }}</td>
                            </tr>
                        </Table>
                        </div>
                    </div>
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid" v-else>
                        <p class="text-center">There is no menu for this date</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
