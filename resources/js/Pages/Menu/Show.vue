<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'
import dayjs from 'dayjs'
import { onMounted, ref } from 'vue';

const props = defineProps({
    menu: Object,
});

const breadcrumbs = [
    {
        label: 'Menu Items',
        href: route('menu.index')
    },
    {
        label: `Menu from ${formatDate(new Date(props.menu.starts_at))} - ${formatDate(new Date(props.menu.ends_at))}`,
        href: ''
    }
]

const dayRows = ref([]);

const setDays = () => {

    let currentDay = dayjs(props.menu.starts_at)
    let endDay = dayjs(props.menu.ends_at).add(1, 'day')
    let currentRow = 0
    let initialIndex = props.menu.disable_weekends ? 1 : 0
    dayRows.value.push({days: []})
    for(let i = initialIndex; i < currentDay.day(); i++)
    {
        dayRows.value[currentRow].days.push('')
    }
    while(currentDay.isBefore(endDay))
    {
        let item = props.menu.selected_menu_items.find(smi => currentDay.isSame(dayjs(smi.date), 'day'))
        if(([1,2,3,4,5].includes(currentDay.day()) || !props.menu.disable_weekends))
        {
            if(item) {
                dayRows.value[currentRow].days.push({
                    date: currentDay.format('MM/DD/YYYY'),
                    description: item.description,
                    menu_item: item.menu_item
                })
            } else {
                dayRows.value[currentRow].days.push({
                    date: currentDay.format('MM/DD/YYYY'),
                    description: "",
                    menu_item: null
                })
            }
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
    <Head title="Menu Item - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Menu for {{ formatDate(new Date(menu.starts_at)) }}  - {{formatDate(new Date(props.menu.ends_at))}}
                <Link :href="route('menu.edit', menu.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Catering Company</h3>
                            <p><Link :href="route('catering_company.show', menu.catering_company.slug)" v-if="menu.catering_company">{{ menu.catering_company?.name }}</Link></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div class="grid">
                            <div class="overflow-x-auto">
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="p-2 w-32" v-if="!menu.disable_weekends">Sunday</th>
                                            <th class="p-2 w-32">Monday</th>
                                            <th class="p-2 w-32">Tuesday</th>
                                            <th class="p-2 w-32">Wednesday</th>
                                            <th class="p-2 w-32">Thursday</th>
                                            <th class="p-2 w-32">Friday</th>
                                            <th class="p-2 w-32" v-if="!menu.disable_weekends">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="week in dayRows" >
                                            <td v-for="day in week.days" class="border border-gray-200 p-2 align-top" :class="day ? '' : 'bg-gray-100'">
                                                <div class="grid gap-2" v-if="day">
                                                    <p class="text-sm text-secondary-600">{{ day.date }}</p>
                                                    <div class="grid">
                                                        <h3 class="font-bold">{{ (day.menu_item !== null ? day.menu_item.name : "No Lunch") }}</h3>
                                                        <div class="wysiwyg-content text-xs" v-html="day.description"></div>
                                                    </div>
                                                </div>
                                                <div v-else></div>
                                            </td>
                                        </tr>
                                        <tr v-if="!dayRows.length">
                                            <td :colspan="menu.disable_weekends ? 5 : 7" class="border border-gray-200 p-2 text-center">Select a date range for the menu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
