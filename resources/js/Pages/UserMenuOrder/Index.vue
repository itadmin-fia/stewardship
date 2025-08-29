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
import { ArrowDownTrayIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    menus: Object,
    catering_companies: Array,
});
const startDate = dayjs().subtract(1, 'month').startOf('month').unix()
let catering_company = ref(route().params.catering_company ?? '')
let sort = ref(route().params.sort ?? 'menus.starts_at')
let sort_direction = ref(route().params.sort_direction ?? 'desc')

watch(catering_company, throttle((value) => {
    refreshList()
}, 300))

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('user_menu_order.index'), { 
        only: ['menus'],
        catering_company: catering_company.value, 
        sort: sort.value, 
        sort_direction: sort_direction.value 
    }, {
        preserveState: true,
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
        label: 'My Menu Orders',
        href: ''
    },
]

const show = (date) => {
    return dayjs(date).startOf('month').unix() > startDate
}

const download = (menu_id, menu_order_id, starts_at) => {
    axios({
        method: 'post',
        url: route('menu.pdf', menu_id),
        data: {
            menu_order_id: menu_order_id,
        },
        responseType: "blob",
    })
    .then((response) => {
        
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement("a");
            fileLink.href = fileURL;
            fileLink.setAttribute(
              "download",
              `menu_${dayjs(new Date(starts_at)).format('MMMM_YYYY')}.pdf`
            );
            document.body.appendChild(fileLink);
            fileLink.click();
    })
    .catch((error) => console.error(error.response))
}


</script>

<template>
    <Head title="My Menu Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                My Menu Orders
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="7" :items_length="menus.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="" width="w-32"></TH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Starts At" sort_label="menus.starts_at" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Catering Company" sort_label="catering_company_name" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <TH heading="Meals" justify="justify-end" width="w-20"></TH>
                                    <TH heading="Cost" justify="justify-end" width="w-32"></TH>
                                    <TH heading="Credits" justify="justify-end" width="w-32"></TH>
                                    <TH heading="Price" justify="justify-end" width="w-32"></TH>
                                   
                                </tr>
                                <tr class="bg-gray-200">
                                    <td></td>
                                    <td class="px-2 py-1">
 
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
                                   
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="menu in menus.data" :key="menu.id">
                                    <td class="p-2 text-center ">
                                        <CreateButton :admin="$page.props.auth.user.admin" :permission="3" :href="route('user_menu_order.create', menu.id)" v-if="!menu.menu_order_id"/>
                                        <span class="flex gap-2 items-center justify-center" v-else>
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="2" :href="route('user_menu_order.edit', [menu.id, menu.menu_order_id])" v-if="show(menu.starts_at)"/> 
                                            <button class="button button-primary" @click.prevent="download(menu.id, menu.menu_order_id, menu.starts_at)"><ArrowDownTrayIcon class="h-4 w-4 text-white"/></button>
                                        </span>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('user_menu_order.show', [menu.id, menu.menu_order_id])" v-if="menu.menu_order_id">
                                            {{ dayjs(new Date(menu.starts_at)).format('MMMM YYYY') }}
                                        </Link>
                                        <span v-else>
                                            {{ dayjs(new Date(menu.starts_at)).format('MMMM YYYY') }}
                                        </span>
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
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="menus" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
