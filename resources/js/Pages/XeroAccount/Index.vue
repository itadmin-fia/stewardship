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

defineProps({
    accounts: Object,
    types: Array,
});

let name = ref(route().params.name ?? '')
let code = ref(route().params.code ?? '')
let type = ref(route().params.type ?? '')
let sort = ref(route().params.sort ?? 'name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')
const loading = ref(false)
watch(name, throttle((value) => getRecords(), 300))
watch(code, throttle((value) => getRecords(), 300))
watch(type, throttle((value) => getRecords(), 300))

const getRecords = () => {
    loading.value = true
    router.get(route('xero_accounts.index'), { 
        only: ['accounts'],
        name: name.value, 
        code: code.value, 
        type: type.value, 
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
    getRecords()
}

const breadcrumbs = [
    {
        label: 'Xero Accounts',
        href: ''
    },
]


</script>

<template>
    <Head title="Xero Accounts" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Categories
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['xero_accounts'] ?? 0" :href="route('xero_accounts.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white grid shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <Table  :loading="loading" :columns="4" :items_length="accounts?.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Code" sort_label="code" @setSort="setSort" width="w-64">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="Name" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Type" sort_label="type" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <TH heading="Tax Code" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
                                        <input
                                            id="code"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="code"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="name"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="name"
                                            placeholder="Search"
                                        />
                                    </td>                                    
                                    <td class="px-2 py-1">
                                        <select
                                            id="type"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs capitalize"
                                            v-model="type"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="type" v-for="type in types">{{ type }}</option>
                                        </select>
                                    </td>
                                    <td class="px-2 py-1">Tax Code</td>
                                    <td class="px-2 py-1"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="xero_account in accounts.data" :key="xero_account.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('xero_accounts.show', xero_account.id)">
                                            {{ xero_account.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.code }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.type }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.tax_code }}
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['xero_accounts'] ?? 0" :href="route('xero_accounts.edit', xero_account.id)" />
                                            <DeleteButton heading="Delete" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['xero_accounts'] ?? 0" :href="route('xero_accounts.destroy', xero_account.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="accounts" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
