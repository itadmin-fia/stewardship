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
    menu_items: Object,
    catering_companies: Array,
    meat_types: Array,
});

let name = ref(route().params.name ?? '')
let meat = ref(route().params.meat ?? '')
let catering_company = ref(route().params.catering_company ?? '')
let sort = ref(route().params.sort ?? 'menu_item_name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')

watch(name, throttle((value) => {
    refreshList()
}, 300))

watch(meat, throttle((value) => {
    refreshList()
}, 300))

watch(catering_company, throttle((value) => {
    refreshList()
}, 300))

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('menu_item.index'), { 
        only: ['menu_items'],
        name: name.value, 
        meat: meat.value, 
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
        label: 'Menu Items',
        href: ''
    },
]


</script>

<template>
    <Head title="Menu Items" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Menu Items
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu_item'] ?? 0" :href="route('menu_item.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="4" :items_length="menu_items.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="menu_item_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Meat" sort_label="meat" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Catering Company" sort_label="catering_company_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1">
                                        <input
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="name"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <select
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="meat"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="meat_type" v-for="meat_type in meat_types">{{ meat_type }}</option>
                                        </select>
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
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="menu_item in menu_items.data" :key="menu_item.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('menu_item.show', menu_item.id)">
                                            {{ menu_item.menu_item_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                            {{ menu_item.meat }}
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('category.show', menu_item.catering_company_id)" v-if="menu_item.catering_company_id">
                                            {{ menu_item.catering_company_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu_item'] ?? 0" :href="route('menu_item.edit', menu_item.id)" />
                                            <DeleteButton :heading="`Delete ${menu_item.menu_item_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['menu_item'] ?? 0" :href="route('menu_item.destroy', menu_item.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="menu_items" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
