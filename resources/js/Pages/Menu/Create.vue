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
import Checkbox from '@/Components/Checkbox.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { formatDateRange } from '@/helpers/dates'
import dayjs from 'dayjs'
import WysiwygInput from '@/Components/WysiwygInput.vue';

const props = defineProps({
    catering_companies: Array,
    menu_items: Array,
});



const dayRows = ref([]);

const form = useForm({
    starts_at: new Date(),
    ends_at: new Date(),
    catering_company_id: props.catering_companies.length == 1 ? props.catering_companies[0].id : '',
    disable_weekends: true,
    restrict_order_changes: true,
});

const filteredMenuItems = computed(() => {
    // return props.menu_items
    return props.menu_items.filter(mi => mi.catering_company_id == form.catering_company_id)
})
const groupedFilteredMenuItems = computed(() => {
    return Object.groupBy(filteredMenuItems.value, ({meat}) => meat)
})

let menu_date = ref()
watch(menu_date, () => {
    form.starts_at = menu_date?.value?.[0]
    form.ends_at = menu_date?.value?.[1]
    dayRows.value = []
    setDays()
})

watch(
    () => form.disable_weekends,
    () => {
        dayRows.value = []
        setDays()
    }
)

const setDays = () => {
    if(!form.starts_at || !form.ends_at)
    {
        dayRows.value = []
    }
    let currentDay = dayjs(form.starts_at)
    let endDay = dayjs(form.ends_at).add(1, 'day')
    let currentRow = 0
    let initialIndex = form.disable_weekends ? 1 : 0
    dayRows.value.push({days: []})
    for(let i = initialIndex; i < currentDay.day(); i++)
    {
            dayRows.value[currentRow].days.push('')
    }
    while(currentDay.isBefore(endDay))
    {
        if(([1,2,3,4,5].includes(currentDay.day()) || !form.disable_weekends))
        {
            dayRows.value[currentRow].days.push({
                date: currentDay.format('MM/DD/YYYY'),
                save_date: currentDay.format('YYYY-MM-DD'),
                menu_item_id: '',
                description: ''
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

const breadcrumbs = [
    {
        label: 'Menus',
        href: route('menu.index')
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
        starts_at: dayjs(data.starts_at).format('YYYY-MM-DD'),
        ends_at: dayjs(data.ends_at).format('YYYY-MM-DD'),
        menu_items: dayRows.value.reduce((carry, week) => {
            carry = [
                ...carry,
                ...week.days.filter(d => d?.menu_item_id).map(d => ({
                    date: d.save_date,
                    menu_item_id: d.menu_item_id,
                    description: d.description
                }))
            ]
            return carry
        }, []),
    }))
    .post(route('menu.store'), {
        onSuccess: () => {
            status.value = `Menu successfully created`
            form.reset()
            setTimeout(() => status.value = '', 2000)
        },
        onError: () => {
            status.value = `Please correct the errors and try again`
        }
    });
};

const allowRepeats = ref(false)

const randomSelect = () => {
    let totalItems = filteredMenuItems.value.map(mi => mi.id)
    dayRows.value.forEach(week => {
        week?.days?.filter(d => d.hasOwnProperty('menu_item_id'))?.forEach(day => {
            const index = Math.floor(Math.random() * totalItems.length)
            day.menu_item_id = totalItems[index]
            day.description = filteredMenuItems.value[index].description
            if(!allowRepeats.value)
            {
                totalItems.splice(index,1)
            } 
            if(totalItems.length == 0) {
                totalItems = filteredMenuItems.value.map(mi => mi.id)
            }
        })
    })
}
const setDescription = (day, weekIndex, dayIndex) => {
    dayRows.value[weekIndex].days[dayIndex].description = props.menu_items.find(mi => mi.id == day.menu_item_id)?.description
    // day.description = props.menu_items.find(mi => mi.id == day.menu_item_id)?.description
    console.log(props.menu_items.find(mi => mi.id == day.menu_item_id)?.description)
}
</script>

<template>
    <Head title="Menu - Create" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Menu</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">

                            <div class="grid">
                                <InputLabel for="catering_company_id" value="Catering Company"/>
                                <select class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="catering_company_id" id="catering_company_id" v-model.number="form.catering_company_id">
                                    <option value="">- Select -</option>
                                    <option :value="catering_company.id" v-for="catering_company in catering_companies">{{ catering_company.name }}</option>
                                </select>
                            </div>
                            <div class="bg-gray-50 border border-gray-100 rounded p-4 flex gap-8 items-center">
                                <div>
                                    <Checkbox v-model:checked="form.restrict_order_changes" label="Restrict orders from being changed close to order day" />
                                </div>
                                <div>
                                    <Checkbox v-model:checked="form.disable_weekends" label="Disable Weekends" />
                                </div>
                                
                                <div class="flex-1">
                                    <InputLabel for="menu_date" value="Menu Date Range" class="mb-1" />
                                    <VueDatePicker  range v-model="menu_date" :format="formatDateRange" :teleport="true" input-class-name="input" id="menu_date" />
                                </div>
                            </div>
                            <div class="bg-gray-50 border border-gray-100 rounded p-4 flex gap-8 justify-between items-center">
                                <div>
                                    <Checkbox v-model:checked="allowRepeats" label="Allow Repeats" />
                                </div>
                                <button class="bg-primary-800 hover:bg-primary-900 text-white p-4 py-2 rounded shadow" @click.prevent="randomSelect">Make Random Meal Selection</button>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="p-2 w-56" v-if="!form.disable_weekends">Sunday</th>
                                            <th class="p-2 w-56">Monday</th>
                                            <th class="p-2 w-56">Tuesday</th>
                                            <th class="p-2 w-56">Wednesday</th>
                                            <th class="p-2 w-56">Thursday</th>
                                            <th class="p-2 w-56">Friday</th>
                                            <th class="p-2 w-56" v-if="!form.disable_weekends">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(week, weekIndex) in dayRows" >
                                            <td v-for="(day, dayIndex) in week.days" class="align-top" :class="day && day.menu_item_id ? '' : 'bg-gray-200'">
                                                <div class="grid gap-2 border border-gray-300 p-2" v-if="day?.date">
                                                    <h4 class="font-bold text-xs">{{ day.date }}</h4>
                                                    <div class="grid gap-2">
                                                        <select name="" class="text-xs w-full" id="" v-model="day.menu_item_id" @change="setDescription(day, weekIndex, dayIndex)">
                                                            <option value="">- Select -</option>
                                                            <option :value="null">No Catering</option>
                                                            <optgroup v-for="(meat, key) in groupedFilteredMenuItems" :label="key">
                                                                <option :value="menu_item.id" v-for="menu_item in meat">{{ menu_item.name }}</option>
                                                            </optgroup>
                                                        </select>
                                                        <div class="grid bg-white">
                                                            <WysiwygInput
                                                                v-model="day['description']"
                                                                v-if="day.description"
                                                            />
                                                        </div>
                                                    </div>
                                                </div>
                                                <div v-else></div>
                                            </td>
                                        </tr>
                                        <tr v-if="!dayRows.length">
                                            <td :colspan="form.disable_weekends ? 5 : 7" class="border border-gray-200 p-2 text-center">Select a date range for the menu</td>
                                        </tr>
                                    </tbody>
                                </table>
                                
                            </div>

                            <FormFooter 
                            :cancel_href="route('menu.index')" 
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
