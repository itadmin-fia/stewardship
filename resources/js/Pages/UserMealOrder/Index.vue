<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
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

const props = defineProps({
    selected_menu_item: Object,
    selected_menu_items: Array,
});

const form = useForm({});
const today = dayjs().format('YYYY-MM-DD')

const totalPrice = computed(() => props.selected_menu_item.meal_orders.reduce((total, meal) => total += meal.meal_type.price,0))

let date = ref(route().params.date ? route().params.date : dayjs().format('YYYY-MM-DD'))

watch(date, (value) => {
    submit()
})

const breadcrumbs = [
    {
        label: 'My Meal Orders',
        href: ''
    },
]

let status = ref('')
const month = computed(() => {
    return dayjs(date.value).format('MMMM')
})
const year = computed(() => {
    return dayjs(date.value).format('YYYY')
})
const submit = () => {
    form.get(route('user.meal_order.index', [date.value]), {
        preserveScroll: true,
        onSuccess: (response) => {
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};
const supply = (order) => {
    form.transform((data) => ({
        date: date.value
    })).post(route('meal_order.supply', order.id), {preserveScroll: true,})
};

const startDate = ref(route().params.date ? dayjs(route().params.date) : dayjs())
const subtractMonth = () => {
    date.value = dayjs(date.value).subtract(1, 'month').format('YYYY-MM-DD')
    setDays()
}
const addMonth = () => {
    date.value = dayjs(date.value).add(1, 'month').format('YYYY-MM-DD')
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
            })
        } else {
            dayRows.value[currentRow].days.push("")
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
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <div class="flex items-center justify-between mb-2">
                            <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="subtractMonth"><ChevronLeftIcon class="h-4 w-4 text-secondary-800"/></button>
                            <span>{{ month }} {{ year }}</span>
                            <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="addMonth"><ChevronRightIcon class="h-4 w-4 text-secondary-800"/></button>
                            </div>
                        <div class="overflow-x-auto">
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="p-2 min-w-56">Sunday</th>
                                            <th class="p-2 min-w-56">Monday</th>
                                            <th class="p-2 min-w-56">Tuesdau</th>
                                            <th class="p-2 min-w-56">Wednesday</th>
                                            <th class="p-2 min-w-56">Thursday</th>
                                            <th class="p-2 min-w-56">Friday</th>
                                            <th class="p-2 min-w-56">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="week in dayRows" >
                                            <td v-for="day in week.days" class="border border-gray-100 p-2" :class="{'bg-gray-200': !day, 'bg-primary-100': today == day.save_date}">
                                                <div class="grid gap-2" v-if="day">
                                                    <button class="font-bold text-xs px-4 py-2 rounded shadow" :class="day.save_date == date ? 'bg-primary-500 text-white' : 'bg-secondary-100 text-secondary-900 hover:bg-secondary-300'" @click.prevent="date = day.save_date">{{ day.date }}</button>
                                                </div>
                                                <div v-else></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>  
                            </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                        <h3 class="font-bold">{{ selected_menu_item.menu_item.name }}</h3>
                        <div class="wysiwyg-content" v-html="selected_menu_item.menu_item.description">
                        </div>
                        <div v-if="selected_menu_item?.meal_orders?.length" class="mt-4">
                            <Table  :loading="false" :columns="3" :items_length="selected_menu_item.meal_orders.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-44"></TH>
                                    <TH heading="Meal Type" width="w-44"></TH>
                                    <TH heading="Price" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="order in selected_menu_item.meal_orders">
                                    <td class="p-2 text-left">
                                        {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                    </td>
                                    <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                    <td class="p-2 text-left">{{ formatCentsToPesos(order.meal_type.price) }}</td>
                                </tr>
                                <tr class="bg-secondary-200">
                                    <td class="p-2 text-left" colspan="2"></td>
                                    <td class="p-2 text-left">{{ formatCentsToPesos(totalPrice) }}</td>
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
