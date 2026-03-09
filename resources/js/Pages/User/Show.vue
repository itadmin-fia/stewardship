<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { formatDate } from '@/helpers/dates'

const props = defineProps({
    user: Object,
    currentPage: String,
});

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
        label: 'Users',
        href: route('user.index', {'page' : props.currentPage})
    },
    {
        label: `${props.user.first_name} ${props.user.last_name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="User - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ user.first_name }} {{ user.last_name }}
                <Link :href="route('user.edit', user.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">First Name</h3>
                            <p>{{ user.first_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Last Name</h3>
                            <p>{{ user.last_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Email</h3>
                            <p><a :href="`mailto:{{ user.email }}`">{{ user.email }}</a></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Role</h3>
                            <p><Link :href="route('role.show', user.role_id)" v-if="user.role_id">{{ user.role?.name }}</Link></p>
                        </div>
                        <div v-if="user.admin">
                            <h3 class="uppercase text-xs font-bold text-primary-500">Super Admin</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Notifications</h3>
                            <ul class="columns-3xs">
                                <li v-for="notification in user.notifications" :key="notification.id">{{ notification.name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                                Family
                            </h3>
                            <Table  :loading="false" :columns="3" :items_length="((user.family?.students?.length ?? 0) + (user.family?.guardians?.length ?? 0))">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Family Member Type" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>
                                <tr class="border-b border-gray-200" v-for="guardian in user.family?.guardians ?? []" :key="guardian.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('guardian.show', guardian.id)">
                                            <p class="text-sm">{{ guardian.first_name }} {{ guardian.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">Guardian</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('guardian.edit', guardian.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-200" v-for="student in user.family?.students ?? []" :key="student.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('student.show', student.id)">
                                            <p class="text-sm">{{ student.first_name }} {{ student.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">Student</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('student.edit', student.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
                                        </span>
                                    </td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
