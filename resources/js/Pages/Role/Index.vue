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
    roles: Object,
});

let name = ref(route().params.name ?? '')
let sort = ref(route().params.sort ?? 'name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')
const loading = ref(false)
watch(name, throttle((value) => {
    loading.value = true
    router.get(route('role.index'), { 
        only: ['roles'],
        name: value, 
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
}, 300))

const setSort = (newSort) => {
    if(sort.value == newSort)
    {
        sort_direction.value = sort_direction.value == 'asc' ? 'desc' : 'asc'
    } else {
        sort.value = newSort
        sort_direction.value = 'asc'
    }
    router.get(route('role.index'), { name: name.value, sort: sort.value, sort_direction: sort_direction.value }, {
        preserveState: true
    })
}

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Authentication',
        href: ''
    },
    {
        label: 'Roles',
        href: ''
    },
]


</script>

<template>
    <Head title="Roles" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Roles
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['role'] ?? 0" :href="route('role.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white grid shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <Table  :loading="loading" :columns="2" :items_length="roles.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="name" @setSort="setSort" width="w-96">
                                        
                                    </SortableTH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                                <tr class="bg-gray-200">
                                    <td class="px-2 py-1" colspan="2">
                                        <input
                                            id="name"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="name"
                                            placeholder="Search"
                                        />
                                    </td>
                                    
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="role in roles.data" :key="role.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('role.show', role.id)">
                                            {{ role.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['role'] ?? 0" :href="route('role.edit', role.id)" />
                                            <DeleteButton heading="Delete Role" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['role'] ?? 0" :href="route('role.destroy', role.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="roles" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
