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

const props = defineProps({
    purchase_orders: Object,
});

let department = ref(route().params.department ?? '')
let description = ref(route().params.description ?? '')
let sort = ref(route().params.sort ?? 'name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')
const loading = ref(false)
watch(department, throttle((value) => getRecords(), 300))
watch(description, throttle((value) => getRecords(), 300))

const getRecords = () => {
    loading.value = true
    router.get(route('purchase_order.index'), { 
        only: ['purchase_orders'],
        department: department.value, 
        description: description.value,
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
        label: 'Purchase Orders',
        href: ''
    },
    {
        label: 'View Orders',
        href: ''
    },
]

</script>

<template>
    <Head title="Purchase Orders" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Purchase Orders
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="5" :items_length="purchase_orders.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Department" sort_label="department" @setSort="setSort" width="w-56">
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Description" sort_label="description" @setSort="setSort" width="w-56">
                                    </SortableTH>
                                    <TH heading="" width="w-16">Date</TH>
                                    <TH heading="" width="w-16">Supplier</TH>
                                    <TH heading="" width="w-20"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
                                        <input
                                            id="department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="description"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="description"
                                            placeholder="Search"
                                        />
                                    </td>                                    
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="purchase_order in purchase_orders.data" :key="purchase_order.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('department.show', purchase_order.department.id)"v-if="purchase_order.department">
                                            {{ purchase_order.department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('purchase_order.show', purchase_order.id)">
                                            {{ purchase_order.description }}
                                        </Link>
                                    </td>                                    
                                    <td class="p-2 text-left">{{ purchase_order.date }}</td>
                                    <td class="p-2 text-left">{{ purchase_order.supplier }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order.show', purchase_order.id)" />
                                            <DeleteButton :heading="`Delete ${purchase_order.description}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order.destroy', purchase_order.id)" />    
                                        </span>
                                    </td>
                                </tr>
                        </Table>
                        <PaginationLinks :pagination="purchase_orders" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>