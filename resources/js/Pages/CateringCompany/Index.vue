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
import { PhoneIcon, AtSymbolIcon, DevicePhoneMobileIcon } from '@heroicons/vue/24/outline'

const props = defineProps({
    catering_companies: Object,
});

let name = ref(route().params.name ?? '')
let sort = ref(route().params.sort ?? 'first_name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')

watch(name, throttle((value) => {
    refreshList()
}, 300))


const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('catering_company.index'), { 
        only: ['catering_companies'],
        name: name.value, 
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
        label: 'Catering Companies',
        href: ''
    },
]


</script>

<template>
    <Head title="Catering Companies" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Catering Companies
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['catering_company'] ?? 0" :href="route('catering_company.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="5" :items_length="catering_companies.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <TH heading="Contact" width="w-44"></TH>
                                    <TH heading="Email" width="w-44"></TH>
                                    <TH heading="Phones" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
                                        <input
                                            id="name"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="name"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td colspan="4"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="catering_company in catering_companies.data" :key="catering_company.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('catering_company.show', catering_company.slug)">
                                            {{ catering_company.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ catering_company.contact?.first_name }} {{ catering_company.contact?.last_name }}
                                    </td>
                                    <td class="p-2 text-left">
                                        <a class="inline-flex gap-1 items-center" :href="`mailto:${catering_company.contact?.email}`" v-if="catering_company.contact?.email"><AtSymbolIcon class="h-5 w-5 text-primary-200" /> {{ catering_company.contact?.email }}</a>
                                    </td>
                                    <td class="p-2 text-left">
                                        <span class="grid gap-4">
                                            <a class="inline-flex gap-1 items-center" :href="`tel:+${catering_company.contact?.phone}`" v-if="catering_company.contact?.phone"><PhoneIcon class="h-5 w-5 text-primary-200" /> {{ catering_company.contact?.phone }}</a>
                                            <a class="inline-flex gap-1 items-center" :href="`tel:+${catering_company.contact?.mobile}`" v-if="catering_company.contact?.mobile"><DevicePhoneMobileIcon class="h-5 w-5 text-primary-200" /> {{ catering_company.contact?.mobile }}</a>
                                        </span>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['catering_company'] ?? 0" :href="route('catering_company.edit', catering_company.slug)" />
                                            <DeleteButton :heading="`Delete ${catering_company.name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['catering_company'] ?? 0" :href="route('catering_company.destroy', catering_company.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="catering_companies" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
