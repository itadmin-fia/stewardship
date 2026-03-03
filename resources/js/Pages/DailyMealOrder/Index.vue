<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import InputLabel from '@/Components/InputLabel.vue';
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch, getCurrentInstance } from 'vue';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { formatDate } from '@/helpers/dates'
import {formatCentsToPesos} from '@/helpers/currency'
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import dayjs from 'dayjs';
import Checkbox from '@/Components/Checkbox.vue'
import { formatDateTimeTZ } from '@/helpers/dates';

const props = defineProps({
    selected_menu_item: Object,
    selected_menu_items: Array,
});

const form = useForm({
    calendar: !route().params.calendar || route().params.calendar == 'true' ? true : false
});
const today = dayjs().format('YYYY-MM-DD')
const mealOrders = computed(() => {
    return props.selected_menu_item.meal_orders.sort((a, b) => {
        if (`${a.orderable.first_name} ${a.orderable.last_name}` < `${b.orderable.first_name} ${b.orderable.last_name}`) {
            return -1;
        }
        if (`${a.orderable.first_name} ${a.orderable.last_name}` > `${b.orderable.first_name} ${b.orderable.last_name}`) {
            return 1;
        }
        return 0;
    })
})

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
        label: 'Daily Meal Orders',
        href: ''
    },
]

const canSeePrice = usePage().props.auth.user.role || usePage().props.auth.user.admin

let status = ref('')
const month = computed(() => {
    return dayjs(pickedDate.value).format('MMMM')
})
const year = computed(() => {
    return dayjs(pickedDate.value).format('YYYY')
})
const submit = () => {
    form.get(route('daily.meal_order.index', [dayjs(pickedDate.value).format('YYYY-MM-DD')]), {
        preserveScroll: true,
        onSuccess: (response) => {
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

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
    let currentDay = dayjs(formattedDate.value).startOf('month')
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
                meals: true
            })
        } else {
            dayRows.value[currentRow].days.push({
                date: currentDay.format('DD MMMM'),
                save_date: currentDay.format('YYYY-MM-DD'),
                meals: false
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
        date: pickedDate.value
    })).post(route('meal_order.supply', order.id), {preserveScroll: true})
};

const unsupply = (order) => {
    form.transform((data) => ({
        date: pickedDate.value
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
    return  dayjs().startOf('day').unix() < dayjs(pickedDate.value).startOf('day').unix()
})

function scrollTable() {
    var vue = getCurrentInstance();
    var col = vue.refs.supplied;
    if (col) {
      col.$el.scrollIntoView({behavior: 'smooth'});
    }
}

onMounted(() => {
    setDays();
    scrollTable();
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
                        <div class="mb-4">
                            <Checkbox v-model:checked="form.calendar" label="Calendar View" />
                        </div>
                        <div v-if="form.calendar" class="grid">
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
                                            <td v-for="day in week.days" class="border border-gray-100 p-2 text-center" :class="{'bg-gray-200': !day.meals, 'bg-primary-100': today == day.save_date}">
                                                <button class="font-bold text-xs px-4 py-2 rounded shadow" :class="day.save_date == formattedDate ? 'bg-primary-500 text-white' : 'bg-secondary-100 text-secondary-900 hover:bg-secondary-300'" @click.prevent="pickedDate = dayjs(day.save_date)" v-if="day.meals">{{ day.date }}</button>
                                                <div class="font-bold text-xs px-4 py-2" :class="day.save_date == formattedDate ? 'bg-primary-500 text-white' : ''" v-else>{{ day.date }}</div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>  
                            </div>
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
                        


                        <div v-if="selected_menu_item?.meal_orders?.length" class="mt-4 grid">
                            <Table  :loading="false" :columns="canSeePrice ? 4 : 3" :items_length="selected_menu_item.meal_orders.length" :freeze_columns="1" :min_width="1050">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" class="w-56"></TH>                                    
                                    <TH heading="Ordered" class="w-52"></TH>
                                    <TH heading="Price" class="w-44" v-if="canSeePrice"></TH>
                                    <TH heading="Meal Type" class="w-44"></TH>
                                    <TH heading="Supplied" justify="justify-end" class="w-32" v-if="!isFuture" ref="supplied"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="order in mealOrders">
                                    <td class="p-2 text-left w-56 truncate">
                                        <b>                                  
                                            <span v-if="order.meal_type.code == 'ER'">E</span>
                                            <span style="color: green;" v-if="order.meal_type.code == 'R'">R</span>
                                            <span style="color: red;" v-if="order.meal_type.code == 'H'">H</span>
                                        </b>
                                        {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                    </td>                                    
                                    <td class="p-2 text-left">{{ formatDateTimeTZ(order.created_at) }}</td>
                                    <td class="p-2 text-left" v-if="canSeePrice">{{ formatCentsToPesos(order.meal_type.price) }}</td>
                                    <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                    <td class="p-2 text-right" v-if="!isFuture">
                                        <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="supply(order)" :disabled="selected_menu_item.finalized" v-if="!order.supplied">Supply</button>
                                        <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unsupply(order)" :disabled="selected_menu_item.finalized" v-else>Unsupply</button>
                                    </td>
                                </tr>
                                <tr class="bg-secondary-200" v-if="canSeePrice">
                                    <td class="p-2 text-left" style="display: none;"></td>
                                    <td class="p-2 text-left" colspan="2"></td>
                                    <td class="p-2 text-left">{{ formatCentsToPesos(totalPrice) }}</td>
                                    <td class="p-2 text-left" colspan="1"></td>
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
