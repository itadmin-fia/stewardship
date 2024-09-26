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
    caterers: Object,
    catering_companies: Array,
});

let name = ref(route().params.name ?? '')
let catering_company = ref(route().params.catering_company ?? '')
let sort = ref(route().params.sort ?? 'first_name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')

watch(name, throttle((value) => {
    refreshList()
}, 300))

watch(catering_company, throttle((value) => {
    refreshList()
}, 300))

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('caterer.index'), { 
        only: ['caterers'],
        name: name.value, 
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
        label: 'Caterers',
        href: ''
    },
]


</script>

<template>
    <Head title="Caterers" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Caterers
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['caterer'] ?? 0" :href="route('caterer.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="3" :items_length="caterers.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="first_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Catering Company" sort_label="catering_company_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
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
                                    <td class="px-2 py-1">
                                        <select
                                            id="name"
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

                                <tr class="border-b border-gray-200" v-for="caterer in caterers.data" :key="caterer.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('caterer.show', caterer.id)">
                                            {{ caterer.first_name }} {{ caterer.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('category.show', caterer.catering_company_id)" v-if="caterer.catering_company_id">
                                            {{ caterer.catering_company_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['caterer'] ?? 0" :href="route('caterer.edit', caterer.id)" />
                                            <DeleteButton :heading="`Delete ${caterer.first_name} ${caterer.last_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['caterer'] ?? 0" :href="route('caterer.destroy', caterer.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="caterers" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
