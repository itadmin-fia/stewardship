<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref, watch, onMounted } from 'vue';
import { formatDateRange } from '@/helpers/dates'
import {formatCentsToPesos} from '@/helpers/currency'
import MenuOrderSummary from '@/Components/MenuOrderSummary.vue'
import Checkbox from '@/Components/Checkbox.vue'
import dayjs from 'dayjs'
import throttle from 'lodash/throttle'
import axios from 'axios';

const props = defineProps({
    menu: Object,
    meal_types: Array,
});

const calendarView = ref(true)

const dayRows = ref([]);

const form = useForm({
    family: true,
    family_id: '',
    guest_id: ''
});

const staff = ref([])
const students = ref([])
const family = ref()
const findingFamily = ref(false)
const families = ref([])

watch(family, throttle((value) => {
        if(value != families.value?.[0]?.name)
        {
            refreshFamilyList()
        }
    }, 300))

const refreshFamilyList = () => {
        if(!family.value) {
            return
        }
        findingFamily.value = true
        axios.post(route('family.list'), {
            name: family.value,
            menu_id: props.menu.id
        }).then((response) => {
            findingFamily.value = false
            families.value = response.data.items
            if(families.value.length <= 1) {
                form.family_id = families.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingFamily.value = false
        })
    }

const guest = ref()
const findingGuest = ref(false)
const guests = ref([])

watch(guest, throttle((value) => {
        if(value != `${guests.value?.[0]?.first_name} ${guests.value?.[0]?.last_name}`)
        {
            refreshGuestList()
        }
    }, 300))

const refreshGuestList = () => {
        if(!guest.value) {
            return
        }
        findingGuest.value = true
        axios.post(route('guest.list'), {
            name: guest.value,
        }).then((response) => {
            findingGuest.value = false
            guests.value = response.data.items
            if(guests.value.length <= 1) {
                form.guest_id = guests.value[0]?.id
            }
        })
        .catch(error => {
            console.error(error)
            findingGuest.value = false
        })
    }

const filteredMenuItems = computed(() => {
    // return props.menu_items
    return Object.groupBy(props.menu_items.filter(mi => mi.catering_company_id == form.catering_company_id), ({meat}) => meat)
})

const setDays = (applyDefaults = false) => {
    staff.value = form.family ? families.value.find(f => f.id == form.family_id)?.staff ?? [] : []
    students.value = form.family ? families.value.find(f => f.id == form.family_id)?.students ?? [] : []
    
    dayRows.value = []
    const changeableDate = dayjs().format('YYYYMMDD')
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
                const disabled = (currentDay.format('YYYYMMDD') < changeableDate)
                dayRows.value[currentRow].days.push({
                    date: currentDay.format('MM/DD/YYYY'),
                    day: currentDay.format('dddd'),
                    disabled: disabled,
                    menu_item: item.menu_item,
                    description: item.description,
                    staff: staff.value.map(s => ({
                        name: `${s.first_name} ${s.last_name}`,
                        credits: s.catering_credits?.reduce((credits, c) => credits += c.credits,0) ?? 0,
                        id: s.id,
                        selected_menu_item_id: item.id,
                        meal_type_id: setMealTypeId(item, s, applyDefaults)
                    })),
                    students: students.value.map(s => ({
                        name: `${s.first_name} ${s.last_name}`,
                        id: s.id,
                        selected_menu_item_id: item.id,
                        meal_type_id: setMealTypeId(item, s, applyDefaults)
                    })),
                    guests: !form.family ? guests.value.map(s => ({
                        name: `${s.first_name} ${s.last_name}`,
                        id: s.id,
                        selected_menu_item_id: item.id,
                        meal_type_id: ''
                    })) : []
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

const setMealTypeId = (item, person, applyDefaults) => {
    return person.disabled_meats?.includes(item.menu_item.meat)
        ? null
        : applyDefaults ? person.meal_type_id : ''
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
                        credits: staff.credits ?? 0,
                        used_credits: 0,
                        cost: 0,
                        price: 0,
                        meal_count: 0
                    }
                }
                const meal_type = props.meal_types.find(mt => mt.id == staff.meal_type_id)
                if(meal_type) {
                    staff_carry[staff.name.replace(' ', '_')].meal_count++
                }
                staff_carry[staff.name.replace(' ', '_')].cost += meal_type?.price ?? 0
                staff_carry[staff.name.replace(' ', '_')].price = Math.max(0, (staff_carry[staff.name.replace(' ', '_')].cost ?? 0) -  staff_carry[staff.name.replace(' ', '_')].credits)
                staff_carry[staff.name.replace(' ', '_')].used_credits = staff_carry[staff.name.replace(' ', '_')].cost - staff_carry[staff.name.replace(' ', '_')].price
                
                return staff_carry
            }, day_carry)
            day_carry = day.students.reduce((student_carry, student) => {
                if(!student_carry[student.name.replace(' ', '_')])
                {
                    student_carry[student.name.replace(' ', '_')] = {
                        cost: 0,
                        price: 0,
                        meal_count: 0
                    }
                }
                const meal_type = props.meal_types.find(mt => mt.id == student.meal_type_id)
                if(meal_type) {
                    student_carry[student.name.replace(' ', '_')].meal_count++
                }
                student_carry[student.name.replace(' ', '_')].cost += meal_type?.price ?? 0
                student_carry[student.name.replace(' ', '_')].price += meal_type?.price ?? 0
                return student_carry
            }, day_carry)

            day_carry = day.guests.reduce((guest_carry, guest) => {
                if(!guest_carry[guest.name.replace(' ', '_')])
                {
                    guest_carry[guest.name.replace(' ', '_')] = {
                        cost: 0,
                        price: 0,
                        meal_count: 0
                    }
                }
                const meal_type = props.meal_types.find(mt => mt.id == guest.meal_type_id)
                if(meal_type) {
                    guest_carry[guest.name.replace(' ', '_')].meal_count++
                }
                guest_carry[guest.name.replace(' ', '_')].cost += meal_type?.price ?? 0
                guest_carry[guest.name.replace(' ', '_')].price += meal_type?.price ?? 0
                return guest_carry
            }, day_carry)

            return day_carry
        }, carry)
        return carry
    }, {}) ?? {total: 0}

    priceGroup['total'] = {
        credits: Object.keys(priceGroup).reduce((t, name) => t += (priceGroup[name].used_credits ?? 0) ,0),
        cost: Object.keys(priceGroup).reduce((t, name) => t += priceGroup[name].cost ,0),
        price: Object.keys(priceGroup).reduce((t, name) => t += priceGroup[name].price ,0),
        meal_count: Object.keys(priceGroup).reduce((t, name) => t += priceGroup[name].meal_count ,0)
    }
    return priceGroup
})


const breadcrumbs = [
    {
        label: 'Menu Orders',
        href: route('menu_order.index')
    },
    {
        label: 'Create',
        href: ''
    }
]

let status = ref('')

const submit = () => {
    form
    .transform((data) => ({
        ...data,
        credits: totalPrice.value.total.credits,
        price: totalPrice.value.total.price,
        cost: totalPrice.value.total.cost,
        meal_counts: totalPrice.value.total.meal_count,
        meal_orders: dayRows.value.reduce((carry, week) => {    
        carry = [
                ...carry,
                ...week.days.filter(d => d).reduce((day_carry, day) => {
                    day_carry = [
                        ...day_carry,
                        ...day.staff.filter(s => s.meal_type_id).reduce((staff_carry, s) => {
                            staff_carry.push({
                                meal_type_id: s.meal_type_id,
                                orderable_id: s.id,
                                orderable_type: 'Staff',
                                selected_menu_item_id: s.selected_menu_item_id
                            })
                            return staff_carry
                        }, []),
                        ...day.students.filter(s => s.meal_type_id).reduce((student_carry, s) => {
                            student_carry.push({
                                meal_type_id: s.meal_type_id,
                                orderable_id: s.id,
                                orderable_type: 'Student',
                                selected_menu_item_id: s.selected_menu_item_id
                            })
                            return student_carry
                        }, []),
                        ...day.guests.filter(s => s.meal_type_id).reduce((guest_carry, s) => {
                            guest_carry.push({
                                meal_type_id: s.meal_type_id,
                                orderable_id: s.id,
                                orderable_type: 'Guest',
                                selected_menu_item_id: s.selected_menu_item_id
                            })
                            return guest_carry
                        }, [])
                    ]
                    return day_carry
                }, [])
            ]
            return carry
        }, [])
    }))
    .post(route('menu_order.store', props.menu.id), {
        onSuccess: () => {
            status.value = `Menu Order successfully created`
            form.reset()
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

const defaultSelect = () => {
    setDays(true);
}

onMounted(() => {
    setDays();
})
</script>

<template>
    <Head title="Menu Order - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Menu Order</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4 relative">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div class="p-8 bg-gray-50 grid gap-4">
                            <div class="mb-4">
                                <Checkbox v-model:checked="form.family" label="Family" />
                            </div>
                            <div class=" grid gap-4" v-if="form.family">
                                <div class="grid gap-4">
                                    <div>
                                        <InputLabel for="family" value="Family Search by Name" />
                    
                                        <TextInput
                                            id="family"
                                            name="family" 
                                            type="text"
                                            class="mt-1 block w-full"
                                            placeholder="Search"
                                            v-model="family"
                                        />
                                    </div>
                                </div>
                                <div class="grid place-content-center pt-4" v-if="findingFamily">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <div class="grid mt-2" v-show="families.length && !findingFamily">
                                    <select id="families" dusk="family-list" :size="families.length" v-model="form.family_id" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                                        <option :value="family.id" v-for="family in families">{{ family.name }}</option>
                                    </select>
                                </div>
                    
                                <InputError class="mt-2" :message="form.errors.family_id" />
    
                                <button @click.prevent="setDays(false)" class="button button-primary" :disabled="!form.family_id">Build Calendar For Family</button>
                            </div>
                            <div class=" grid gap-4" v-else>
                                <div class="grid gap-4">
                                    <div>
                                        <InputLabel for="guest" value="Guest Search by Name" />
                    
                                        <TextInput
                                            id="guest"
                                            name="guest" 
                                            type="text"
                                            class="mt-1 block w-full"
                                            placeholder="Search"
                                            v-model="guest"
                                        />
                                    </div>
                                </div>
                                <div class="grid place-content-center pt-4" v-if="findingGuest">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                                <div class="grid mt-2" v-show="guests.length && !findingGuest">
                                    <select id="guests" dusk="guest-list" :size="guests.length" v-model="form.guest_id" class="border-gray-300 focus:border-secondary-500 focus:ring-secondary-500 rounded-md shadow-sm overflow-hidden">
                                        <option :value="guest.id" v-for="guest in guests">{{ guest.first_name }} {{ guest.last_name }}</option>
                                    </select>
                                </div>
                    
                                <InputError class="mt-2" :message="form.errors.guest_id" />
    
                                <button @click.prevent="setDays(false)" class="button button-primary" :disabled="!form.guest_id">Build Calendar For Guest</button>
                            </div>

                        </div>
                        <div class="mb-4">
                            <Checkbox v-model:checked="calendarView" label="Calendar View" />
                        </div>
                        <div class="mb-4" v-if="dayRows.length">
                            <button class="bg-primary-800 hover:bg-primary-900 text-white p-4 py-2 rounded shadow" @click.prevent="defaultSelect">Select All With Default Meal Types</button>
                        </div>
                        
                        <form @submit.prevent="submit" class="grid gap-4" v-if="dayRows.length">

                            <div class="overflow-x-auto" v-if="calendarView">
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="p-2 w-56" v-if="!menu.disable_weekends">Sunday</th>
                                            <th class="p-2 w-56">Monday</th>
                                            <th class="p-2 w-56">Tuesday</th>
                                            <th class="p-2 w-56">Wednesday</th>
                                            <th class="p-2 w-56">Thursday</th>
                                            <th class="p-2 w-56">Friday</th>
                                            <th class="p-2 w-56" v-if="!menu.disable_weekends">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="week in dayRows" >
                                            <td v-for="day in week.days" class="border border-gray-200 align-top" :class="day ? '' : 'bg-gray-100'">
                                                    <div class="menu_order_day_td" v-if="day" >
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
                                                            
                                                                    <select name="" class="text-xs w-full" id="" v-model="staff.meal_type_id" :disabled="day.disabled">
                                                                        <option value="">- Select -</option>
                                                                        <option :value="null">No Meal</option>
                                                                        <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                                    </select>
                                                            </div>
                                                            <div v-for="student in day.students">
                                                                <label for="" class="text-xs text-primary-600">{{ student.name }}</label>
                                                                <select name="" class="text-xs w-full" id="" v-model="student.meal_type_id" :disabled="day.disabled">
                                                                    <option value="">- Select -</option>
                                                                    <option :value="null">No Meal</option>
                                                                    <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                                </select>
                                                            </div>
                                                            <div v-for="guest in day.guests">
                                                                <label for="" class="text-xs text-primary-600">{{ guest.name }}</label>
                                                                <select name="" class="text-xs w-full" id="" v-model="guest.meal_type_id" :disabled="day.disabled">
                                                                    <option value="">- Select -</option>
                                                                    <option :value="null">No Meal</option>
                                                                    <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <div class="bg-gray-100" v-else></div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else>
                                <div v-for="week in dayRows" class="grid gap-4">
                                    <template v-for="day in week.days">
                                        <div  class="border border-gray-200 align-to rounded-md" v-if="day">
                                                <div class="menu_order_day_td"  >
                                                    <div class="grid h-full bg-secondary-50 p-2">
                                                        <p class="text-sm text-secondary-600">{{ day.day }} {{ day.date }}</p>
                                                        <div class="grid">
                                                            <h3 class="font-bold">{{day.menu_item.name}}</h3>
                                                            <div class="wysiwyg-content text-xs" v-html="day.description"></div>
                                                        </div>
                                                    </div>
                                                    <div class="grid p-2 items-end">
                                                        <div v-for="staff in day.staff" >
                                                            <label for="" class="text-xs text-primary-600">{{ staff.name }}</label>
                                                        
                                                                <select name="" class="text-xs w-full" id="" v-model="staff.meal_type_id" :disabled="day.disabled">
                                                                    <option value="">- Select -</option>
                                                                    <option :value="null">No Meal</option>
                                                                    <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                                </select>
                                                        </div>
                                                        <div v-for="student in day.students">
                                                            <label for="" class="text-xs text-primary-600">{{ student.name }}</label>
                                                            <select name="" class="text-xs w-full" id="" v-model="student.meal_type_id" :disabled="day.disabled">
                                                                <option value="">- Select -</option>
                                                                <option :value="null">No Meal</option>
                                                                <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                            </select>
                                                        </div>
                                                        <div v-for="guest in day.guests">
                                                            <label for="" class="text-xs text-primary-600">{{ guest.name }}</label>
                                                            <select name="" class="text-xs w-full" id="" v-model="guest.meal_type_id" :disabled="day.disabled">
                                                                <option value="">- Select -</option>
                                                                <option :value="null">No Meal</option>
                                                                <option :value="meal_type.id" v-for="meal_type in meal_types">{{ meal_type.name }} | {{ formatCentsToPesos(meal_type.price) }}</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                        </div>
                                    </template>
                                </div>
                            </div>  
                            <MenuOrderSummary :total_price="totalPrice" />
                            <FormFooter 
                            :cancel_href="route('user_menu_order.index')" 
                            :processing="form.processing" 
                            primary_label="Create" 
                            :errors="form.errors" 
                            :status="status" 
                            />
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
