<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import CommentDialog from '@/Components/CommentDialog.vue';

const props = defineProps({
    role: Object,
    permissions: Object,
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
        label: 'Roles',
        href: route('role.index')
    },
    {
        label: props.role.name,
        href: ''
    }
]

const permissionLevel = (permission_number) => {
    switch (permission_number) {
        case 0:
            return 'None'
        case 1:
            return 'View'
        case 2:
            return 'Edit'
        case 3:
            return 'Create'
        case 4:
            return 'Delete'
        case 5:
            return 'Complete'
    
        default:
            return 'Unspecified'
    }
}


</script>

<template>
    <Head title="Role - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ role.name }}
                <CommentDialog :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['role'] ?? 0" :object_id="props.role.id" :object_type="'role'"></CommentDialog>
                <Link :href="route('role.edit', role.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ role.name }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Users</h3>
                            <Table  :loading="false" :columns="2" :items_length="role.users?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="auto"></TH>
                                    <TH heading="" width="w-14"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="user in role.users ?? []" :key="user.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('user.show', user.id)">
                                            <p class="text-sm">{{ user.first_name }} {{ user.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right "><Link :href="route('user.edit', user.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link></td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div class="grid gap-4">
                            <div v-for="(permission_category, category_name) in permissions" class="rounded bg-gray-50 border border-gray-100 p-4 grid gap-2">
                                <h3 class="uppercase text-xs font-bold text-primary-500">{{ category_name.replaceAll('_', ' ') }}</h3>
                                <div class="grid gap-8 grid-cols-2 sm:grid-cols-3 lg:grid-cols-4">
                                    <div class="flex flex-col flex-1" v-for="(permission) in permissions[category_name]">
                                        <span class="font-bold capitalize mr-2">{{permission.replaceAll('_', ' ')}}:</span><span class="text-secondary-600">{{ permissionLevel(role.permissions[permission]) }}</span>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
        </div>
    </AuthenticatedLayout>
</template>
