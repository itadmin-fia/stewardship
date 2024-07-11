<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'
import dayjs from 'dayjs'
import { onMounted, ref, computed } from 'vue';
import {formatCentsToPesos} from '@/helpers/currency'

const props = defineProps({
    menu: Object,
    menu_order: Object,
    staff: Array,
    students: Array,
});

const breadcrumbs = [
    {
        label: 'Menu Items',
        href: route('menu_order.index')
    },
    {
        label: `Menu Order from ${formatDate(new Date(props.menu.starts_at))} - ${formatDate(new Date(props.menu.ends_at))}`,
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
                    menu_item: item.menu_item,
                    description: item.description,
                    staff: props.staff.map((s) => {
                        const mealOrder = props.menu_order.meal_orders.find(mo => mo.selected_menu_item_id == item.id && mo.orderable_type == 'App\\Models\\Staff' && mo.orderable_id == s.id);
                        return {
                            name: `${s.first_name} ${s.last_name}`,
                            id: s.id,
                            selected_menu_item_id: item.id,
                            meal_order_id: mealOrder?.id ?? null,
                            meal_type: mealOrder?.meal_type?.name ?? '',
                            meal_type_price: mealOrder?.meal_type?.price ?? null,
                        };
                    }),
                    students: props.students.map((s) => {
                        const mealOrder = props.menu_order.meal_orders.find(mo => mo.selected_menu_item_id == item.id && mo.orderable_type == 'App\\Models\\Student' && mo.orderable_id == s.id)
                        return {
                            name: `${s.first_name} ${s.last_name}`,
                            id: s.id,
                            selected_menu_item_id: item.id,
                            meal_order_id: mealOrder?.id ?? null,
                            meal_type: mealOrder?.meal_type?.name ?? '',
                            meal_type_price: mealOrder?.meal_type?.price ?? null,
                        }
                    })
                })
            } else {
                dayRows.value[currentRow].days.push("")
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

const totalPrice = computed(() => {
    
    if(!dayRows.value) {
        return {total: 0}
    }



    const priceGroup = dayRows.value?.reduce((carry, week) => {
        carry = week.days.filter(d => d).reduce((day_carry, day) => {
            day_carry = day.staff.reduce((staff_carry, staff) => {
                if(!staff_carry[staff.name.replace(' ', '_')])
                {
                    staff_carry[staff.name.replace(' ', '_')] = {
                        price: 0,
                        meal_count: 0
                    }
                }
                if(staff.meal_type_price) {
                    staff_carry[staff.name.replace(' ', '_')].meal_count++
                }
                staff_carry[staff.name.replace(' ', '_')].price += staff.meal_type_price ?? 0
                
                return staff_carry
            }, day_carry)
            day_carry = day.students.reduce((student_carry, student) => {
                if(!student_carry[student.name.replace(' ', '_')])
                {
                    student_carry[student.name.replace(' ', '_')] = {
                        price: 0,
                        meal_count: 0
                    }
                }
                if(student.meal_type_price) {
                    student_carry[student.name.replace(' ', '_')].meal_count++
                }
                student_carry[student.name.replace(' ', '_')].price += student.meal_type_price ?? 0
                return student_carry
            }, day_carry)

            return day_carry
        }, carry)
        return carry
    }, {}) ?? {total: 0}

    priceGroup['total'] = {
        price: Object.keys(priceGroup).reduce((t, name) => t += priceGroup[name].price ,0),
        meal_count: Object.keys(priceGroup).reduce((t, name) => t += priceGroup[name].meal_count ,0)
    }
    return priceGroup
})

onMounted(() => {
    setDays()
})

</script>

<template>
    <Head title="Menu Order - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Menu Order for {{ formatDate(new Date(menu.starts_at)) }}  - {{formatDate(new Date(props.menu.ends_at))}}
                <Link :href="route('menu_order.edit', [menu.id, menu_order.id])" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4 relative">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Catering Company</h3>
                            <p><Link :href="route('catering_company.show', menu.catering_company.slug)" v-if="menu.catering_company">{{ menu.catering_company?.name }}</Link></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Family</h3>
                            <p><Link :href="route('family.show', menu_order.family.id)" v-if="menu_order.family_id">{{ menu_order.family?.name }}</Link></p>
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
                                            <th class="p-2 w-64" v-if="!menu.disable_weekends">Sunday</th>
                                            <th class="p-2 w-64">Monday</th>
                                            <th class="p-2 w-64">Tuesday</th>
                                            <th class="p-2 w-64">Wednesday</th>
                                            <th class="p-2 w-64">Thursday</th>
                                            <th class="p-2 w-64">Friday</th>
                                            <th class="p-2 w-64" v-if="!menu.disable_weekends">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="week in dayRows" >
                                            <td v-for="day in week.days" class="border border-gray-200 align-top" :class="day ? '' : 'bg-gray-100'">
                                                <div class="menu_order_day_td " v-if="day">
                                                    <div class="grid h-full bg-secondary-50 p-2">
                                                        <p class="text-sm text-secondary-600">{{ day.date }}</p>
                                                        <div class="grid">
                                                            <h3 class="font-bold">{{day.menu_item.name}}</h3>
                                                            <div class="wysiwyg-content text-xs" v-html="day.description"></div>
                                                        </div>
                                                    </div>
                                                    <div class="grid p-2">
                                                            <div v-for="staff in day.staff" >
                                                                <label for="" class="text-xs text-primary-600">{{ staff.name }}</label>
                                                                <p class="text-sm" v-if="staff.meal_type">{{ staff.meal_type }} | {{ formatCentsToPesos(staff.meal_type_price) }}</p>
                                                                <p class="text-sm text-red-600" v-else>No Order</p>
                                                            </div>
                                                            <div v-for="student in day.students">
                                                                <label for="" class="text-xs text-primary-600">{{ student.name }}</label>
                                                                <p class="text-sm" v-if="student.meal_type">{{ student.meal_type }} | {{ formatCentsToPesos(student.meal_type_price) }}</p>
                                                                <p class="text-sm text-red-600" v-else>No Order</p>
                                                            </div>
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
                                <div class="fixed bottom-4 left-4 bg-white p-8 rounded-md shadow-lg z-50">
                                    <div class="grid gap-8 grid-cols-3">
                                        <span class="font-bold">Name</span>
                                        <span class="font-bold text-right">Meal Count</span>
                                        <span class="font-bold text-right">Price</span>
                                    </div>
                                    <div v-for="(item, name) in totalPrice" class="grid gap-8 grid-cols-3" :class="{'border-t-2 border-primary-900 pt-1': name == 'total'}">
                                        <span class="capitalize">{{ name.replaceAll('_', ' ') }}</span>
                                        <span class="text-right">{{ item.meal_count }}</span>
                                        <span class="font-bold text-primary-600 text-right">{{ formatCentsToPesos(item.price) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
