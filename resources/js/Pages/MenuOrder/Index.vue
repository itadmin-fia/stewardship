<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3'
import throttle from 'lodash/throttle'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import SortableTH from '@/Components/SortableTH.vue';
import TH from '@/Components/TH.vue';
import { formatDate } from '@/helpers/dates'
import dayjs from 'dayjs'
import {formatCentsToPesos} from '@/helpers/currency'

const props = defineProps({
    menus: Object,
    catering_companies: Array,
});

let family_name = ref(route().params.family_name ?? '')
let guest = ref(route().params.guest ?? '')
let catering_company = ref(route().params.catering_company ?? '')
let sort = ref(route().params.sort ?? 'menus.starts_at')
let sort_direction = ref(route().params.sort_direction ?? 'desc')

watch(family_name, throttle((value) => {
    refreshList()
}, 800))
watch(guest, throttle((value) => {
    refreshList()
}, 800))
watch(catering_company, throttle((value) => {
    refreshList()
}, 800))

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('menu_order.index'), { 
        only: ['menus'],
        family_name: family_name.value,
        guest: guest.value, 
        catering_company: catering_company.value, 
        sort: sort.value, 
        sort_direction: sort_direction.value 
    }, {
        preserveState: false,
        onSuccess: () => {
            loading.value = false
        },
        onError: () => {
            loading.value = false
        }
    })
}

const setSort = (newSort) => {
    if(sort.value == newSort)
    {
        sort_direction.value = sort_direction.value == 'asc' ? 'desc' : 'asc'
    } else {
        sort.value = newSort
        sort_direction.value = 'asc'
    }
    refreshList()
}

const breadcrumbs = [
    {
        label: 'Menu Orders',
        href: ''
    },
]


</script>

<template>
    <Head title="Menu Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Menu Orders
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="9" :items_length="menus.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Starts At" sort_label="menus.starts_at" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Family" sort_label="family_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Guest" sort_label="guests.first_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Catering Company" sort_label="catering_company_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <TH heading="Meals" justify="justify-end" width="w-44"></TH>
                                    <TH heading="Cost" justify="justify-end" width="w-44"></TH>
                                    <TH heading="Credits" justify="justify-end" width="w-44"></TH>
                                    <TH heading="Price" justify="justify-end" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
 
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="family_name"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="family_name"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="guest"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="guest"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <select
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="catering_company"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="catering_company.id" v-for="catering_company in catering_companies">{{ catering_company.name }}</option>
                                        </select>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="menu in menus.data" :key="menu.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('menu_order.show', [menu.id, menu.menu_order_id])" v-if="menu.menu_order_id">
                                            {{ dayjs(new Date(menu.starts_at)).format('MMMM YYYY') }}
                                        </Link>
                                        <span v-else>
                                            {{ dayjs(new Date(menu.starts_at)).format('MMMM YYYY') }}
                                        </span>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('family.show', menu.family_id)" v-if="menu.family_id">
                                            {{ menu.family_name }} <span v-if="menu.family_code">| {{ menu.family_code }}</span>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('guest.show', menu.guest_id)" v-if="menu.guest_id">
                                            {{ menu.first_name }} {{ menu.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('catering_company.show', menu.catering_company_id)" v-if="menu.catering_company_id">
                                            {{ menu.catering_company_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right">
                                            {{ menu.meal_counts }}
                                    </td>
                                    <td class="p-2 text-right">
                                            {{ formatCentsToPesos(menu.cost) }}
                                    </td>
                                    <td class="p-2 text-right">
                                            {{ formatCentsToPesos(menu.credits) }}
                                    </td>
                                    <td class="p-2 text-right">
                                            {{ formatCentsToPesos(menu.price) }}
                                    </td>
                                    <td class="p-2 text-right ">
                                        <CreateButton :admin="$page.props.auth.user.admin" :permission="3" :href="route('menu_order.create', menu.id)" v-if="!menu.menu_order_id"/>
                                        <span class="flex gap-2 items-center justify-end" v-else>
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="2" :href="route('menu_order.edit', [menu.id, menu.menu_order_id])" />
                                            <DeleteButton :heading="`Delete Menu`" :admin="$page.props.auth.user.admin" :permission="4" :href="route('menu_order.destroy', menu.menu_order_id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="menus" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
