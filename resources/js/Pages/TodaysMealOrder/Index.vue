<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head, useForm } from '@inertiajs/vue3';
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
import { formatDateTimeTZ } from '@/helpers/dates';
import { InboxIcon, InboxArrowDownIcon, InboxStackIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    selected_menu_item: Object,
});

const form = useForm({});
const today = dayjs().format('YYYY-MM-DD')
let date = ref(dayjs().format('YYYY-MM-DD'))

const mealOrders = computed(() => {
    return props.selected_menu_item.meal_orders.sort((a, b) => {
        if ((categoryOrder[a.orderable.category?.code] ?? 0) < (categoryOrder[b.orderable.category?.code] ?? 0)) {
            return -1;
        }
        else if ((categoryOrder[a.orderable.category?.code] ?? 0) > (categoryOrder[b.orderable.category?.code] ?? 0)) {
            return 1;
        }
        return compNames(a, b);
    })
})

const breadcrumbs = [
    {
        label: 'Today\'s Meal Orders',
        href: ''
    },
]

const categoryOrder = {
    'KG': 1,
    'ES': 2,
    'MS': 3,
    'HS': 4,
    'SSPT': 5,
    'SS': 5,
    'FT': 5,
    'PT': 5
}

const compNames = (a, b) => {
    if (`${a.orderable.first_name} ${a.orderable.last_name}` < `${b.orderable.first_name} ${b.orderable.last_name}`) {
        return -1;
    }
    if (`${a.orderable.first_name} ${a.orderable.last_name}` > `${b.orderable.first_name} ${b.orderable.last_name}`) {
        return 1;
    }
    return 0;
}

let status = ref('')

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

</script>
<template>
    <Head title="Today's Meal Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Today's Meal Orders
                
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />

            <div class="py-4" v-if="!selected_menu_item?.menu_item">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid" >
                        <p class="text-center">There are no meal orders for today</p>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4" v-if="selected_menu_item?.menu_item">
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
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                        <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                            Unsupplied
                        </h3>
                        <div v-if="selected_menu_item?.meal_orders?.length" class="mt-4">
                            <Table  :loading="false" :columns="4" :items_length="selected_menu_item.meal_orders.length" :freeze_columns="1" :min_width="1050">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" class="w-64"></TH>
                                    <TH heading="Category" class="w-44"></TH>                                    
                                    <TH heading="Ordered" class="w-52"></TH>
                                    <TH heading="Meal Type" class="w-44"></TH>
                                    <TH heading="" class="w-32"></TH>
                                </tr>
                            </template>
                                <tr class="border-b border-gray-200" v-for="order in mealOrders.filter(o => !o.supplied)">
                                    <td class="p-2 text-left w-64 truncate">                                        
                                        <InboxIcon v-if="order.meal_type.code == 'ER'" class="h-5 w-5 inline-block mr-2"/>
                                        <span style="color: blue;" v-if="order.meal_type.code == 'R'"><InboxArrowDownIcon class="h-5 w-5 inline-block mr-2"/></span>
                                        <span style="color: green;" v-if="order.meal_type.code == 'H'"><InboxStackIcon stroke="green" class="h-5 w-5 inline-block mr-2"/></span>
                                        {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ order.orderable.category?.name }}
                                    </td>                                    
                                    <td class="p-2 text-left">{{ formatDateTimeTZ(order.created_at) }}</td>
                                    <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                    <td class="p-2 text-right"><button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="supply(order)" :disabled="selected_menu_item.finalized">Supply</button></td>
                                </tr>
                            </Table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                        <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                            Supplied
                        </h3>
                        <div v-if="selected_menu_item?.meal_orders?.length">
                            <Table  :loading="false" :columns="4" :items_length="selected_menu_item.meal_orders.length" :freeze_columns="1" :min_width="1050">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" class="w-64"></TH>
                                    <TH heading="Category" class="w-44"></TH>                                    
                                    <TH heading="Supplied" class="w-52"></TH>
                                    <TH heading="Meal Type" class="w-44"></TH>
                                    <TH heading="" class="w-32"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="order in mealOrders.filter(o => o.supplied)">
                                    <td class="p-2 text-left w-64">
                                        <InboxIcon v-if="order.meal_type.code == 'ER'" class="h-5 w-5 inline-block mr-2"/>
                                        <span style="color: blue;" v-if="order.meal_type.code == 'R'"><InboxArrowDownIcon class="h-5 w-5 inline-block mr-2"/></span>
                                        <span style="color: green;" v-if="order.meal_type.code == 'H'"><InboxStackIcon stroke="green" class="h-5 w-5 inline-block mr-2"/></span>
                                        {{ order.orderable.first_name }} {{ order.orderable.last_name }}
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ order.orderable.category?.name }}
                                    </td>                                    
                                    <td class="p-2 text-left">{{ formatDateTimeTZ(order.updated_at) }}</td>
                                    <td class="p-2 text-left">{{ order.meal_type.name }}</td>
                                    <td class="p-2 text-right"><button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unsupply(order)" :disabled="selected_menu_item.finalized">Unsupply</button></td>
                                </tr>
                            </Table>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-2" v-if="selected_menu_item?.menu_item">
                        <button class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unfinalize()" v-if="selected_menu_item.finalized">Unfinalize</button>
                        <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="finalize()" v-else>Finalize</button>
                    </div>
                    
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>
