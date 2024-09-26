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
import TableHead from '@/Components/TableHead.vue'

const props = defineProps({
    users: Object,
    roles: Array,
    notifications: Array,
});

const personTypes = [
    'caterer',
    'guardian',
    'staff',
    'student',
]

const table = ref({
    columns: [
        {
            label: 'Name',
            sortable: true,
            sort_label: 'first_name',
            width: 'w-56'
        },
        {
            label: 'Email',
            sortable: true,
            sort_label: 'email',
            width: 'w-64'
        },
        {
            label: 'Family',
            sortable: true,
            sort_label: 'families.name',
            width: 'w-28'
        },
        {
            label: 'Person Type',
            sortable: false,
            width: 'w-48'
        },
        {
            label: 'Role',
            sortable: true,
            sort_label: 'role_name',
            width: 'w-48'
        },
        {
            label: 'Notifications',
            sortable: false,
            width: 'w-48'
        }   
    ],
    filter_columns: [
        {
            filter_type: 'text_input',
            filter_name: 'name'
        },
        {
            filter_type: 'text_input',
            filter_name: 'email'
        },
        {
            filter_type: 'text_input',
            filter_name: 'family'
        },
        {
            filter_type: 'select',
            filter_name: 'person',
            items: personTypes,
        },
        {
            filter_type: 'object_select',
            filter_name: 'role',
            items: props.roles,
            item_value: 'id',
            item_label: 'name',
        },
        {
            filter_type: 'object_select',
            filter_name: 'notification',
            items: props.notifications,
            item_value: 'id',
            item_label: 'name',
        },
    ],
    filters: {
        name: route().params.name ?? '',
        family: route().params.family ?? '',
        email: route().params.email ?? '',
        person: route().params.person ?? '',
        role: route().params.role ?? '',
        notifications: route().params.notifications ?? [],
    },
    sort: route().params.sort ?? 'first_name',
    sort_direction: route().params.sort_direction ??'asc',
    set_filters_value: (key, id = null) => {
        switch (key) {
            case 'email':
            case 'name':
            case 'person':
            case 'family':
                return table.value.filters[key]
            case 'role':
                return props.roles.find(cs => cs.id == table.value.filters[key])?.name
            case 'notifications':
                return props.notifications.find(cs => cs.id == id)?.name
            default:
                return '';
        }
    }
})

const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('user.index'), { 
        only: ['users'],
        name: table.value.filters.name, 
        family: table.value.filters.family, 
        email: table.value.filters.email, 
        role: table.value.filters.role, 
        notification: table.value.filters.notification,
        person: table.value.filters.person,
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
        label: 'Users',
        href: ''
    },
]


</script>

<template>
    <Head title="Users" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Users
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['user'] ?? 0" :href="route('user.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="table.columns.length + 2" :items_length="users.data.length">
                            <template v-slot:head>
                                <TableHead 
                                :table="table" 
                                @refresh="refreshList"
                                />
                            </template>

                                <tr class="border-b border-gray-200" v-for="user in users.data" :key="user.id">
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-center">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['user'] ?? 0" :href="route('user.edit', user.id)" />  
                                        </span>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('user.show', user.id)">
                                            {{ user.first_name }} {{ user.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left"><a :href="`mailto:${user.email}`">{{ user.email }}</a></td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('family.show', user.family_id)" v-if="user.family_id">
                                                {{ user.family_name }}
                                            </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <div class="flex gap-2 flex-wrap">
                                            <Link :href="route('staff.show', user.staff_id)" v-if="user.staff_id">
                                                Staff
                                            </Link>
                                            <Link :href="route('guardian.show', user.guardian_id)" v-if="user.guardian_id">
                                                Guardian
                                            </Link>
                                            <Link :href="route('student.show', user.student_id)" v-if="user.student_id">
                                                Student
                                            </Link>
                                            <Link :href="route('caterer.show', user.caterer_id)" v-if="user.caterer_id">
                                                Caterer
                                            </Link>
                                        </div>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('role.show', user.role_id)" v-if="user.role_id">
                                            {{ user.role_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <div class="flex gap-2 flex-wrap">
                                            <span v-for="n in user.notifications">
                                                {{ n.name }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['user'] ?? 0" :href="route('user.edit', user.id)" />
                                            <DeleteButton :heading="`Delete ${user.first_name} ${user.last_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['user'] ?? 0" :href="route('user.destroy', user.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="users" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
