<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FormFooter from '@/Components/FormFooter.vue';
import NameInputs from '@/Components/NameInputs.vue';
import NotificationsSelectionList from '@/Components/NotificationsSelectionList.vue'
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import { formatDateRange, formatDate } from '@/helpers/dates'
import WysiwygInput from '@/Components/WysiwygInput.vue';
import dayjs from 'dayjs'

const props = defineProps({
    menu: Object,
    catering_companies: Array,
    menu_items: Array,
});



const dayRows = ref([]);

const form = useForm({
    starts_at: new Date(props.menu.starts_at),
    ends_at: new Date(props.menu.ends_at),
    catering_company_id: props.menu.catering_company_id,
    disable_weekends: props.menu.disable_weekends,
    restrict_order_changes: props.menu.restrict_order_changes,
});

const filteredMenuItems = computed(() => {
    // return props.menu_items
    return Object.groupBy(props.menu_items.filter(mi => mi.catering_company_id == form.catering_company_id), ({meat}) => meat)
})

let menu_date = ref([new Date(props.menu.starts_at), new Date(props.menu.ends_at)])
watch(menu_date, () => {
    form.starts_at = menu_date?.value?.[0]
    form.ends_at = menu_date?.value?.[1]
    dayRows.value = []
    setDays()
})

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
                description: '',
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
const setDescription = (day, weekIndex, dayIndex) => {
    dayRows.value[weekIndex].days[dayIndex].description = props.menu_items.find(mi => mi.id == day.menu_item_id)?.description
}
onMounted(() => {
    let currentDay = dayjs(props.menu.starts_at)
    let endDay = dayjs(props.menu.ends_at).add(1, 'day')
    let currentRow = 0
    let initialIndex = form.disable_weekends ? 1 : 0
    dayRows.value.push({days: []})
    for(let i = initialIndex; i < currentDay.day(); i++)
    {
        dayRows.value[currentRow].days.push('')
    }
    while(currentDay.isBefore(endDay))
    {
        let item = props.menu.selected_menu_items.find(smi => currentDay.isSame(dayjs(smi.date), 'day'))
        if(([1,2,3,4,5].includes(currentDay.day()) || !form.disable_weekends))
        {
            if(item) {
                dayRows.value[currentRow].days.push({
                    date: currentDay.format('MM/DD/YYYY'),
                    save_date: currentDay.format('YYYY-MM-DD'),
                    menu_item_id: item.menu_item_id,
                    description: item.description
                })
            } else {
                dayRows.value[currentRow].days.push({
                date: currentDay.format('MM/DD/YYYY'),
                save_date: currentDay.format('YYYY-MM-DD'),
                menu_item_id: '',
                description: '',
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
})

const breadcrumbs = [
    {
        label: 'Menus',
        href: route('menu.index')
    },
    {
        label: `${ formatDate(new Date(props.menu.starts_at)) }  - ${formatDate(new Date(props.menu.ends_at))}`,
        href: route('menu.show', props.menu.id)
    },
    {
        label: 'Edit',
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
                ...week.days.filter(d => d.menu_item_id).map(d => ({
                    date: d.save_date,
                    menu_item_id: d.menu_item_id,
                    description: d.description
                }))
            ]
            return carry
        }, []),
    }))
    .put(route('menu.update', props.menu.id), {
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
</script>

<template>
    <Head title="Menu - Edit" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Menu</h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8">
                        
                        
                        <form @submit.prevent="submit" class="grid gap-4">

                            <div class="grid">
                                <InputLabel for="catering_company_id" value="Catering Company"/>
                                <select disabled class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="catering_company_id" id="catering_company_id" v-model.number="form.catering_company_id">
                                    <option value="">- Select -</option>
                                    <option :value="catering_company.id" v-for="catering_company in catering_companies">{{ catering_company.name }}</option>
                                </select>
                            </div>

                            <div>
                                <Checkbox v-model:checked="form.restrict_order_changes" label="Restrict orders from being changed close to order day" />
                            </div>

                            <div>
                                <InputLabel for="menu_date" value="Menu Date Range" class="mb-1" />
                                <VueDatePicker disabled  range v-model="menu_date" :format="formatDateRange" :teleport="true" input-class-name="input" id="menu_date" timezone="UTC"/>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="table-fixed border-collapse w-full">
                                    <thead>
                                        <tr class="bg-secondary-200">
                                            <th class="p-2 min-w-56"  v-if="!form.disable_weekends">Sunday</th>
                                            <th class="p-2 min-w-56">Monday</th>
                                            <th class="p-2 min-w-56">Tuesday</th>
                                            <th class="p-2 min-w-56">Wednesday</th>
                                            <th class="p-2 min-w-56">Thursday</th>
                                            <th class="p-2 min-w-56">Friday</th>
                                            <th class="p-2 min-w-56"  v-if="!form.disable_weekends">Saturday</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(week, weekIndex) in dayRows" >
                                            <td v-for="(day, dayIndex) in week.days" class="border border-gray-300 p-2 align-top" :class="day && day.menu_item_id ? '' : 'bg-gray-200'">
                                                <div class="grid gap-2" v-if="day">
                                                    <h4 class="font-bold text-xs">{{ day.date }}</h4>
                                                    <div class="grid">
                                                        <select name="" class="text-xs w-full" id="" v-model="day.menu_item_id" @change="setDescription(day, weekIndex, dayIndex)">
                                                            <option value="">- Select -</option>
                                                            <option :value="null">No Catering</option>
                                                            <optgroup v-for="(meat, key) in filteredMenuItems" :label="key">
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
                            primary_label="Update" 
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
