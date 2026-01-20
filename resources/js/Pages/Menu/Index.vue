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
import NotifyCatererButton from '@/Components/NotifyCatererButton.vue'
import { ArrowDownTrayIcon, PlusIcon, PaperAirplaneIcon, CreditCardIcon } from '@heroicons/vue/24/outline';
import { formatDate } from '@/helpers/dates'
import dayjs from 'dayjs'
import { forEach } from 'lodash';

const props = defineProps({
    menus: Object,
    catering_companies: Array,
});

let catering_company = ref(route().params.catering_company ?? '')
let sort = ref(route().params.sort ?? 'starts_at')
let sort_direction = ref(route().params.sort_direction ?? 'desc')

watch(catering_company, throttle((value) => {
    refreshList()
}, 300))

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('menu.index'), { 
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

const sendFamilyEmailNotification = (menu_id) => {
    router.post(route('menu.families.notification', menu_id), {}, {
        preserveState: true,
        onSuccess: () => {
            
        },
        onError: () => {
            
        }
    })
}

const allotCredits = (menu_id) => {
    router.post(route('menu.staff.credits.store', menu_id), {}, {
        preserveState: true,
        onSuccess: () => {
            
        },
        onError: () => {
            
        }
    })
}

// const sendCatererEmailNotification = (menu_id) => {
//     router.post(route('menu.caterer.notification', menu_id), {}, {
//         preserveState: true,
//         onSuccess: () => {
            
//         },
//         onError: () => {
            
//         }
//     })
// }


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
        label: 'Menus',
        href: ''
    },
]

const download = (menu_id, fileType) => {
    axios({
        method: 'post',
        url: route('menu.report', menu_id),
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
                `menu_${menu_id}.csv`
            );
            document.body.appendChild(fileLink);
            fileLink.click();
        } else if (fileType == 'pdf') {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement("a");
            fileLink.href = fileURL;
            fileLink.setAttribute(
              "download",
              `menu_${menu_id}.pdf`
            );
            document.body.appendChild(fileLink);
            fileLink.click();
        }
        
    })
    .catch((error) => console.error(error.response))
}
const startDate = dayjs().subtract(1, 'month').startOf('month').unix()
const show = (date) => {
    return dayjs(date).startOf('month').unix() > startDate
}
</script>

<template>
    <Head title="Menus" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Menus
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu'] ?? 0" :href="route('menu.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="8" :items_length="menus.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Starts At" sort_label="starts_at" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Catering Company" sort_label="catering_company_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <TH heading="" width="w-48"></TH>
                                    <TH heading="" width="w-52"></TH>
                                    <TH heading="" width="w-52"></TH>
                                    <TH heading="" width="w-44"></TH>
                                    <TH heading="" width="w-28"></TH>
                                    <TH heading="" width="w-36"></TH>
                                </tr>
                                <tr class="bg-gray-200">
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
                                    <td></td>
                                    <td></td>
                                </tr>
                            </template>
                                
                                <tr class="border-b border-gray-200" v-for="menu in menus.data" :key="menu.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('menu.show', menu.id)">
                                            {{ dayjs(new Date(menu.starts_at)).format('MMMM YYYY') }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('catering_company.show', menu.catering_company_id)" v-if="menu.catering_company_id">
                                            {{ menu.catering_company_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <button class="button button-primary" v-if="show(menu.starts_at)" @click="allotCredits(menu.id)"><CreditCardIcon class="h-5 w-5 text-white mr-2"/> Allot Credits</button>
                                    </td>
                                    <td class="p-2 text-left">
                                        <NotifyCatererButton :heading="`Send Email Notification To Caterer`" :menu="menu" v-if="show(menu.starts_at)"/>
                                    </td>
                                    <td class="p-2 text-left">
                                        <button class="button button-primary" v-if="show(menu.starts_at)" @click="sendFamilyEmailNotification(menu.id)"><PaperAirplaneIcon class="h-5 w-5 text-white mr-2"/> Notify Families</button>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('menu_order.create', menu.id)" class="button button-primary" v-if="show(menu.starts_at)">
                                            <PlusIcon class="h-5 w-5 text-white mr-2"/> Menu Order
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <button class="button button-primary" @click.prevent="download(menu.id, 'csv')"><ArrowDownTrayIcon class="h-5 w-5 text-white mr-2"/> Report</button>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu'] ?? 0" :href="route('menu.edit', menu.id)" />
                                            <DeleteButton :heading="`Delete Menu`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu'] ?? 0" :href="route('menu.destroy', menu.id)" :message="'Deleting the Menu will also delete all orders \nfor this menu and is not recommended. \n\nType <b>' + dayjs(new Date(menu.starts_at)).format('MMMM YYYY') + '</b> below to confirm deletion.'" :confirm="dayjs(new Date(menu.starts_at)).format('MMMM YYYY')" />    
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
