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
    users: Object,
    roles: Array,
    notifications: Array,
});

let name = ref('')
let email = ref('')
let role = ref('')
let notification = ref('')
let sort = ref('first_name')
let sort_direction = ref('asc')

watch(name, throttle((value) => {
    refreshList()
}, 300))

watch(email, throttle((value) => {
    refreshList()
}, 300))

watch(role, (value) => refreshList())
watch(notification, (value) => refreshList())
const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('user.index'), { 
        only: ['users'],
        name: name.value, 
        email: email.value, 
        role: role.value, 
        notification: notification.value,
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
    router.get(route('user.index'), { name: name.value, sort: sort.value, sort_direction: sort_direction.value }, {
        preserveState: true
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
                        <Table  :loading="loading" :columns="5" :items_length="users.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="first_name" @setSort="setSort" width="w-56">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Email" sort_label="email" @setSort="setSort" width="w-64">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Role" sort_label="role_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <TH heading="Notifications" width="w-44"></TH>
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
                                        <input
                                            id="email"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="email"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <select
                                            id="name"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="role"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="role.id" v-for="role in roles">{{ role.name }}</option>
                                        </select>
                                    </td>
                                    <td class="px-2 py-1">
                                        <select
                                            id="name"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="notification"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="notification.id" v-for="notification in notifications">{{ notification.name }}</option>
                                        </select>
                                    </td>
                                    
                                    <td></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="user in users.data" :key="user.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('user.show', user.id)">
                                            {{ user.first_name }} {{ user.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left"><a :href="`mailto:${user.email}`">{{ user.email }}</a></td>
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
