<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ChevronLeftIcon, ChevronRightIcon } from '@heroicons/vue/24/outline';
import { computed, onMounted, ref, watch } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import dayjs from 'dayjs';
import BasicLayout from '@/Layouts/BasicLayout.vue';

const props = defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
    selected_menu_item: Object,
    selected_menu_items: Array,
    date: String,
});
let status = ref('')
const form = useForm({});
const today = dayjs().format('YYYY-MM-DD')
let date = ref(route().params.date ? route().params.date : props.date)

watch(date, (value) => {
    submit()
})


const month = computed(() => {
    return dayjs(date.value).format('MMMM')
})
const year = computed(() => {
    return dayjs(date.value).format('YYYY')
})
const submit = () => {
    form.get(route('home', {date: date.value}), {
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
                date: currentDay.format('DD MMM'),
                save_date: currentDay.format('YYYY-MM-DD'),
                meals: true
            })
        } else {
            dayRows.value[currentRow].days.push({
                date: currentDay.format('DD MMM'),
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

onMounted(() => {
    setDays()
})

</script>

<template>
    <Head title="Welcome" />

<BasicLayout>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                                <h2 class="font-bold text-primary-900 text-3xl mb-4">Hotlunch Menu</h2>
                                <p v-if="!$page.props.auth.user">Please <Link class="text-primary-500 hover:underline" rel="stylesheet" href="/login">Log in</Link> to view your selections and/or create an order.</p>
                                <div class="flex items-center justify-between mb-2">
                                    <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="subtractMonth"><ChevronLeftIcon class="h-4 w-4 text-secondary-800"/></button>
                                    <span>{{ month }} {{ year }}</span>
                                    <button class="px-4 py-2 rounded bg-secondary-100 hover:bg-secondary-200" @click.prevent="addMonth"><ChevronRightIcon class="h-4 w-4 text-secondary-800"/></button>
                                    </div>
                                <div class="overflow-x-auto">
                                    <table class="table-fixed border-collapse w-full">
                                        <thead>
                                            <tr class="bg-secondary-200">
                                                <th class="day-tr ">Sun</th>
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
                                                    <button class="font-bold text-xs px-4 py-2 rounded shadow" :class="day.save_date == date ? 'bg-primary-500 text-white' : 'bg-secondary-100 text-secondary-900 hover:bg-secondary-300'" @click.prevent="date = day.save_date" v-if="day.meals">{{ day.date }}</button>
                                                    <div class="font-bold text-xs px-4 py-2" :class="day.save_date == date ? 'bg-primary-500 text-white' : ''" v-else>{{ day.date }}</div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>  
                                </div>
                                <div class="py-4">
                                    <div class="sm:px-6 lg:px-8">
                                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                                            <h3 class="font-bold">{{ selected_menu_item.menu_item.name }}</h3>
                                            <div class="wysiwyg-content" v-html="selected_menu_item.description">
                                            </div>
                                            
                                        </div>
                                        <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid" v-else>
                                            <p class="text-center">There is no menu for this date</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
            </div>
        </div>
    </BasicLayout>
    
</template>
