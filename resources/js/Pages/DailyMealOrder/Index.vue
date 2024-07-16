<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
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
let date = ref(route().params.date ? route().params.date : dayjs().format('YYYY-MM-DD'))


const totalPrice = computed(() => props.selected_menu_item.meal_orders.reduce((total, meal) => total += meal.meal_type.price,0))

watch(date, (value) => {
    submit()
})

const breadcrumbs = [
    {
        label: 'Daily Meal Orders',
        href: ''
    },
]

const canSeePrice = usePage().props.auth.user.role || usePage().props.auth.user.admin

let status = ref('')
const month = computed(() => {
    return dayjs(date.value).format('MMMM')
})
const year = computed(() => {
    return dayjs(date.value).format('YYYY')
})
const submit = () => {
    form.get(route('daily.meal_order.index', [date.value]), {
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

const download = (fileType) => {
    axios({
        method: 'post',
        url: route('selected_menu_item.report', props.selected_menu_item.id),
        data: {
            file_type: fileType,
        },
        responseType: fileType == 'csv' ? 'json' : "blob",
    })
    .then((response) => {
        if(fileType == 'csv') {
            var fileLink = document.createElement("a");
            fileLink.href = response.data.href;
            fileLink.setAttribute(
                "download",
                `selected_menu_item_${props.selected_menu_item.id}.csv`
            );
            document.body.appendChild(fileLink);
            fileLink.click();
        } else if (fileType == 'pdf') {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement("a");
            fileLink.href = fileURL;
            fileLink.setAttribute(
              "download",
              `selected_menu_item_${props.selected_menu_item.id}.pdf`
            );
            document.body.appendChild(fileLink);
            fileLink.click();
        }
        
    })
    .catch((error) => console.error(error.response))
}

const mealTypes = computed(() => {

    const mealTypesGroup = props.selected_menu_item.meal_orders.reduce((carry, order) => {
        if(!carry[order.meal_type.name]) {
            carry[order.meal_type.name] = 0
        }
        carry[order.meal_type.name]++
        return carry
    }, {})

    return mealTypesGroup
})

const supply = (order) => {
    form.transform((data) => ({
        date: date.value
    })).post(route('meal_order.supply', order.id), {preserveScroll: true})
};

const unsupply = (order) => {
    form.transform((data) => ({
        date: date.value
    })).delete(route('meal_order.unsupply', order.id), {preserveScroll: true})
};

const finalize = () => {
    form.transform((data) => ({
    })).post(route('selected_menu_item.finalize', props.selected_menu_item.id), {preserveScroll: true})
};

const unfinalize = () => {
    form.transform((data) => ({
    })).delete(route('selected_menu_item.unfinalize', props.selected_menu_item.id), {preserveScroll: true})
};

const isFuture = computed(() => {
    return  dayjs().startOf('day').unix() < dayjs(date.value).startOf('day').unix()
})

onMounted(() => {
    setDays()
})

</script>

<template>
    <Head title="Daily Meal Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Daily Meal Orders
                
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
                                            <td v-for="day in week.days" class="border border-gray-100 p-2 text-center" :class="{'bg-gray-200': !day, 'bg-primary-100': today == day.save_date}">
                                                    <button class="font-bold text-xs px-4 py-2 rounded shadow" :class="day.save_date == date ? 'bg-primary-500 text-white' : 'bg-secondary-100 text-secondary-900 hover:bg-secondary-300'" @click.prevent="date = day.save_date" v-if="day">{{ day.date }}</button>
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
                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="grid gap-4">
                                <h3 class="font-bold">
                                    {{ selected_menu_item.menu_item.name }}
                                </h3>
                                <div class="wysiwyg-content" v-html="selected_menu_item.description">
                                </div>
                            </div>
                            <div class="sm:col-start-2 lg:col-start-3">
                                <div class="grid gap-4 bg-secondary-50 rounded-md p-4">
                                    <button class="button button-primary" @click.prevent="download('csv')" v-if="canSeePrice">Download Report</button>
                                    <h3 class="font-bold flex gap-4 justify-between items-center">
                                        <span>Meal Type Orders</span>
                                    </h3>
                                    <div class="grid gap-1">
                                        <div class="flex gap-4 justify-between items-center border-b border-gray-200" v-for="(count, name) in mealTypes">
                                            <div>{{ name }}</div>
                                            <div>{{ count }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        


                        <div v-if="selected_menu_item?.meal_orders?.length" class="mt-4">
                            <Table  :loading="false" :columns="canSeePrice ? 3 : 2" :items_length="selected_menu_item.meal_orders.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name"></TH>
                                    <TH heading="Meal Type" width="w-44"></TH>
                                    <TH heading="Price" width="w-44" v-if="canSeePrice"></TH>
                                    <TH heading="Supplied" justify="justify-end" width="w-44" v-if="!isFuture"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="order in selected_menu_item.meal_orders">
                                    <td class="p-2 text-left">
                                        {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                    </td>
                                    <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                    <td class="p-2 text-left" v-if="canSeePrice">{{ formatCentsToPesos(order.meal_type.price) }}</td>
                                    <td class="p-2 text-right" v-if="!isFuture">
                                        <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="supply(order)" :disabled="selected_menu_item.finalized" v-if="!order.supplied">Supply</button>
                                        <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unsupply(order)" :disabled="selected_menu_item.finalized" v-else>Unsupply</button>
                                    </td>
                                </tr>
                                <tr class="bg-secondary-200" v-if="canSeePrice">
                                    <td class="p-2 text-left" colspan="2"></td>
                                    <td class="p-2 text-left">{{ formatCentsToPesos(totalPrice) }}</td>
                                    <td class="p-2 text-left" colspan="1" v-if="!isFuture"></td>
                                </tr>

                        </Table>
                        </div>
                        <div class="bg-white grid gap-2" v-if="selected_menu_item?.menu_item && !isFuture">
                            <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unfinalize()" v-if="selected_menu_item.finalized">Unfinalize</button>
                            <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="finalize()" v-else>Finalize</button>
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
