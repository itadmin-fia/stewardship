<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import EditButton from '@/Components/EditButton.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import TableHead from '@/Components/TableHead.vue';
import { ArrowPathIcon } from '@heroicons/vue/24/outline';
import { ArrowsUpDownIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    accounts: Object,
    departments: Array,
});

const page = usePage();

const table = ref({
    columns: [
        {
            label: 'Code',
            sortable: true,
            sort_label: 'code',
            width: 'w-36'
        },
        {
            label: 'Name',
            sortable: true,
            sort_label: 'name',
            width: 'w-56'
        },
        {
            label: 'Department',
            sortable: true,
            sort_label: 'department.name',
            width: 'w-40'
        },     
        {
            label: 'Used Budget',
            sortable: true,
            sort_label: 'total',
            width: 'w-36'
        }, 
        {
            label: 'Annual Budget',
            sortable: true,
            sort_label: 'total',
            width: 'w-36'
        },         
    ],
    filter_columns: [
        {
            filter_type: 'text_input',
            filter_name: 'code'
        },
        {
            filter_type: 'text_input',
            filter_name: 'name'
        },
        {
            filter_type: 'object_select',
            filter_name: 'department',
            items: props.departments,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'number_input',
            filter_name: 'used_budget'
        },
        {
            filter_type: 'number_input',
            filter_name: 'annual_budget'
        },
    ],
    filters: {
        code: route().params.code ?? '',
        name: route().params.name ?? '',
        department: route().params.department ?? '',
        annual_budget: route().params.annual_budget ?? '',
        used_budget: route().params.used_budget ?? '',
    },
    sort: route().params.sort ?? 'name',
    sort_direction: route().params.sort_direction ?? 'asc',
    set_filters_value: (key, id = null) => {
        switch (key) {
            case 'department':
                return props.departments.find(cs => cs.id == table.value.filters[key])?.name
            default:
                return '';
        }
    }
})

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('xero_accounts.index'), { 
        only: ['accounts'],
        code: table.value.filters.code, 
        name: table.value.filters.name, 
        department: table.value.filters.department, 
        annual_budget: table.value.filters.annual_budget,
        used_budget: table.value.filters.used_budget,
        sort: table.value.sort, 
        sort_direction: table.value.sort_direction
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

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Xero Accounts',
        href: ''
    },
]

const admin = page.props.auth.user.admin;
const permission = page.props.auth.user.role?.permissions?.['xero_accounts'] ?? 0;
const canAuthorize = admin ? true : permission >= 3;
const canSync = admin ? true : permission >= 4;

const sync = () => {

}

</script>

<template>
    <Head title="Xero Accounts" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center gap-4">
                Xero Accounts
                <div class="flex justify-between gap-4">
                    <Link :href="route('xero_api.auth')" class="inline-flex items-center px-4 py-2 bg-green-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-900 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" v-if="canAuthorize">
                        <ArrowsUpDownIcon class="h-5 w-5 text-white mr-1"/> Xero Authentication
                    </Link>
                    <button :type="type" class="inline-flex items-center px-4 py-2 bg-primary-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-700 focus:bg-primary-700 active:bg-primary-900 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150"
                    @click="sync()" v-if="canSync">
                        <ArrowPathIcon class="h-5 w-5 text-white mr-1"/> Sync Accounts
                    </button>
                </div>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <Table  :loading="loading" :columns="table.columns.length" :items_length="props.accounts.data.length" :min_width="1500">
                            <template v-slot:head>
                                <TableHead 
                                :table="table" 
                                @refresh="refreshList"
                                />
                            </template>

                                <tr class="border-b border-gray-200" v-for="xero_account in accounts.data" :key="xero_account.id">
                                    <td class="p-2 text-left">
                                            {{ xero_account.code }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.name }}
                                    </td>                                    
                                    <td class="p-2 text-left">
                                            {{ xero_account.department.name }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.used_budget }}
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ xero_account.annual_budget }}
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
