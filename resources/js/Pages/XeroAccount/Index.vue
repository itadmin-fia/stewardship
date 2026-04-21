<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import EditButton from '@/Components/EditButton.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import { router, usePage, Link } from '@inertiajs/vue3'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import TableHead from '@/Components/TableHead.vue';
import { ArrowPathIcon } from '@heroicons/vue/24/outline';
import { ArrowsUpDownIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    accounts: Object,
    departments: Array,
    xero_api: Object,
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
            sort_label: 'used_budget',
            width: 'w-36'
        }, 
        {
            label: 'Annual Budget',
            sortable: true,
            sort_label: 'annual_budget',
            width: 'w-36'
        },     
        {
            label: 'Pending Budget',
            sortable: true,
            sort_label: 'pending_budget',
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
        {
            filter_type: 'number_input',
            filter_name: 'pending_budget'
        },
    ],
    filters: {
        code: route().params.code ?? '',
        name: route().params.name ?? '',
        department: route().params.department ?? '',
        annual_budget: route().params.annual_budget ?? '',
        used_budget: route().params.used_budget ?? '',
        pending_budget: route().params.pending_budget ?? '',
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

const status = ref('');
const progressText = ref('');
const loading = ref(false);
const sync_total = ref(0);
const sync_progress = ref(0);
const refreshList = () => {
    loading.value = true
    router.get(route('xero_account.index'), { 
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
const permission = page.props.auth.user.role?.permissions?.['xero_account'] ?? 0;
const canAuthorize = admin ? true : permission >= 3;
const canSync = admin ? true : permission >= 4;

// Calculate dynamic dates
const today = new Date();

// 10 months before today
const dateFrom = new Date(today.getFullYear(), today.getMonth() - 10, today.getDate())
  .toISOString().split('T')[0];

// 12 months after today
const dateTo = new Date(today.getFullYear(), today.getMonth() + 12, today.getDate())
  .toISOString().split('T')[0];

const endpoints = [
    { name: 'Accounts', options: '?page=1&pageSize=25&where=Status="ACTIVE"&order=Name' },
    // Using template literals to inject the dynamic variables
    { name: 'Budgets', options: `/940f0a1e-3247-4197-911a-041cbcac590a?DateFrom=${dateFrom}&DateTo=${dateTo}` },
    { name: 'Contacts', options: '?where=IsSupplier%3D%3DTrue' },
    { name: 'Invoices', options: '?page=1&pageSize=25&where=Status="PAID"' },
    { name: 'Organisation', options: '' },
    { name: 'PurchaseOrders', options: '?page=1&pageSize=25&Status=BILLED' },
    { name: 'Reports', options: '/TrialBalance' }
];

var budget_data = {};
var balance_data = {};

const sync_xero_accounts = () => {
    var endpoint = endpoints.find(e => e.name == 'Budgets');    

    loading.value = true;
    progressText.value = 'Fetching Budget Data from Xero...';
    axios.get(route('xero_api.get', props.xero_api), { params: { endpoint: endpoint.name, options: endpoint.options } }).then((response) => {
        budget_data = response.data.api_data;
        get_balance_data();
    })
    .catch(error => {
        status.value = `Please correct the errors and try again`
    })
}

const get_balance_data = () => {
    var endpoint = endpoints.find(e => e.name == 'Reports');    

    progressText.value = 'Fetching Balance Data from Xero...';
    axios.get(route('xero_api.get', props.xero_api), { params: { endpoint: endpoint.name, options: endpoint.options } }).then((response) => {
        balance_data = response.data.api_data;
        
        setTimeout(() => status.value = '', 2000)
        sync_total.value = props.accounts.data.length;
        sync_progress.value = 0;
        process_sync();
    })
    .catch(error => {
        status.value = `Please correct the errors and try again`
    }) 
}

const process_sync = () => {
    progressText.value = 'Updating ' + props.accounts.data.length.toString() + ' Xero Accounts';
    props.accounts.data.forEach((account) => {
        var budget = budget_data.Budgets[0].BudgetLines.find(bgt => bgt.AccountCode == account.code);
        var expenses =  balance_data.Reports[0].Rows.find(r => r.Title == "Expenses");
        var balance = expenses.Rows.find(exp => exp.Cells[0].Value.includes(account.code))
        account.annual_budget = 0.00;
        account.used_budget = 0.00;
        account.pending_budget = 0.00;
        if(budget != undefined)
        {
            var annual = 0.00;
            budget.BudgetBalances.forEach((line) => {
                annual += line.Amount;
            });
            account.annual_budget = annual;
        }
        if(balance != undefined)
        {
            account.used_budget = parseFloat(balance.Cells[3].Value ?? 0.00);
            account.name = balance.Cells[0].Value.replace('(' + account.code + ')' , '');
        }
        if(isNaN(account.used_budget))
        {
            account.used_budget = 0.00;
        }
    });    
    axios.post(route('xero_account.bulk_update'), { xero_accounts: props.accounts.data } )
        .then((response) => {
            props.accounts.data = response.data.accounts;
            progressText.value = response.data.updated.toString() + ' Xero Accounts were updated.';
            setTimeout(() => loading.value = false, 2000);
        })
        .catch(error => {
            console.error(error);
        }) 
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
                    @click="sync_xero_accounts()" v-if="canSync">
                        <ArrowPathIcon class="h-5 w-5 text-white mr-1"/> Sync Accounts
                    </button>
                </div>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="encapsulate">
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
                                        <td class="p-2 text-right">
                                                {{ $format.php(xero_account.used_budget) }}
                                        </td>
                                        <td class="p-2 text-right">
                                                {{ $format.php(xero_account.annual_budget) }}
                                        </td>
                                        <td class="p-2 text-right">
                                                {{ $format.php(xero_account.pending_budget) }}
                                        </td>
                                        <td class="p-2 text-right ">
                                            <span class="flex gap-2 items-center justify-end">
                                                <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['xero_account'] ?? 0" :href="route('xero_account.edit', xero_account.id)" />
                                            </span>
                                        </td>
                                    </tr>
                            </Table>
                            <div class="flex flex-col md:flex-row gap-4">
                                <div class="flex-1">{{ status }}</div>
                            </div>                
                            <PaginationLinks :pagination="accounts" />
                        </div>
                    </div>
                </div>
                <div id="loader-wrapper" v-if="loading">
                    <div id="loader" style="top:10%;"></div>
                    <div id="progress" style="top:11%;text-align:center;display:block;position:relative;font-size: 40px;color:white">{{ progressText }}</div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
