<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import AddStaffToDepartment from '@/Components/AddStaffToDepartment.vue';

const props = defineProps({
    department: Object,
    categories: Array,
    meal_types: Array,
    notifications: Array,
    meat_types: Array,
});



const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Departments',
        href: route('department.index')
    },
    {
        label: props.department.name,
        href: ''
    }
]


</script>

<template>
    <Head title="Department - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ department.name }}
                <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.edit', department.id)" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ department.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Sub Department Of</h3>
                            <p>
                                <Link :href="route('department.show', department.sub_department_id)" v-if="department.sub_department">
                                    {{ department.sub_department.name }}
                                </Link>
                                <span class="text-red-600" v-else>None</span>
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Head of Department</h3>
                            <p>
                                <Link :href="route('staff.show', department.head_of_department?.id)" v-if="department.head_of_department">
                                {{ department.head_of_department?.first_name }} {{ department.head_of_department?.last_name }}
                                </Link>
                                <span class="text-red-600" v-else>None</span>
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Acting Head of Department</h3>
                            <p>
                                <Link :href="route('staff.show', department.acting_head_of_department?.id)" v-if="department.acting_head_of_department">
                                {{ department.acting_head_of_department?.first_name }} {{ department.acting_head_of_department?.last_name }}
                                </Link>
                                <span class="text-red-600" v-else>None</span>
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Leave Approver for Department</h3>
                            <p>
                                <Link :href="route('staff.show', department.acting_head_of_department?.id)" v-if="department.acting_head_of_department">
                                {{ department.acting_head_of_department?.first_name }} {{ department.acting_head_of_department?.last_name }}
                                </Link>
                                <span class="text-red-600" v-else>None</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                                Staff
                                <AddStaffToDepartment 
                                :department="department" 
                                :meal_types="meal_types"
                                :meat_types="meat_types"
                                :notifications="notifications"
                                :categories="categories.filter(c => c.type == 'staff')"
                                />
                            </h3>
                            <Table  :loading="false" :columns="2" :items_length="department.staff?.length ?? 0">
                                <template v-slot:head>
                                    <tr class="border-b-2 border-gray-800">
                                        <TH heading="Name" width=""></TH>
                                        <TH heading="" width="w-44"></TH>
                                    </tr>
                                </template>
                                <tr class="border-b border-gray-200" v-for="staff in department.staff ?? []" :key="staff.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', staff.id)">
                                            <p class="text-sm">{{ staff.first_name }} {{ staff.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                        <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['staff'] ?? 0" :href="route('staff.edit', staff.id)" />
                                        <DeleteButton :heading="`Remove ${staff.first_name} ${staff.last_name} from Department`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.staff.destroy', [department.id, staff.id])" /> 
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
