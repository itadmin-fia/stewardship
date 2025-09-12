<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import AddStaffToFamily from '@/Components/AddStaffToFamily.vue';
import AddGuardianToFamily from '@/Components/AddGuardianToFamily.vue';
import AddStudentToFamily from '@/Components/AddStudentToFamily.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import EditButton from '@/Components/EditButton.vue';
import CreateButton from '@/Components/CreateButton.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { PencilIcon } from '@heroicons/vue/24/outline';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';

const props = defineProps({
    family: Object,
    categories: Array,
    meal_types: Array,
    notifications: Array,
    meat_types: Array,
    currentPage: String,
});



const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'People',
        href: ''
    },
    {
        label: 'Families',
        href: route('family.index', {'page': props.currentPage})
    },
    {
        label: props.family.name,
        href: ''
    }
]


</script>

<template>
    <Head title="Family - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ family.name }}
                <span class="flex gap-4 items-center">
                    <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.create')" />
                    <Link :href="route('family.edit', family.id)" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150"><PencilIcon class="h-5 w-5 text-white mr-2"/> Edit</Link>
                </span>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ family.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Code</h3>
                            <p>{{ family.code }}</p>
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
                                <AddStaffToFamily 
                                :family="family" 
                                :meal_types="meal_types"
                                :meat_types="meat_types"
                                :notifications="notifications"
                                :categories="categories.filter(c => c.type == 'staff')"
                                />
                            </h3>
                            <Table  :loading="false" :columns="3" :items_length="family.staff?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Category" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="staff in family.staff ?? []" :key="staff.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', staff.id)">
                                            <p class="text-sm">{{ staff.first_name }} {{ staff.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ staff.category.name }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['staff'] ?? 0" :href="route('staff.edit', staff.id)" />
                                            <DeleteButton :heading="`Remove ${staff.first_name} ${staff.last_name} from Family`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.staff.destroy', [family.id, staff.id])" /> 
                                        </span>
                                    </td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                                Guardians
                                <AddGuardianToFamily 
                                :family="family" 
                                :notifications="notifications"
                                :categories="categories.filter(c => c.type == 'staff')"
                                />
                            </h3>
                            <Table  :loading="false" :columns="3" :items_length="family.guardians?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Relationship" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="guardian in family.guardians ?? []" :key="guardian.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('guardian.show', guardian.id)">
                                            <p class="text-sm">{{ guardian.first_name }} {{ guardian.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ guardian.relationship }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['guardian'] ?? 0" :href="route('guardian.edit', guardian.id)" />
                                            <DeleteButton :heading="`Remove ${guardian.first_name} ${guardian.last_name} from Family`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.guardian.destroy', [family.id, guardian.id])" /> 
                                        </span>
                                    </td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                                Students
                                <AddStudentToFamily 
                                :family="family" 
                                :meal_types="meal_types"
                                :meat_types="meat_types"
                                :notifications="notifications"
                                :categories="categories.filter(c => c.type == 'student')"
                                />
                            </h3>
                            <Table  :loading="false" :columns="4" :items_length="family.students?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Student Number" width="w-44"></TH>
                                    <TH heading="Category" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="student in family.students ?? []" :key="student.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('student.show', student.id)">
                                            <p class="text-sm">{{ student.first_name }} {{ student.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ student.student_number }}</td>
                                    <td class="p-2 text-left">{{ student.category.name }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['student'] ?? 0" :href="route('student.edit', student.id)" />
                                            <DeleteButton :heading="`Remove ${student.first_name} ${student.last_name} from Family`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.student.destroy', [family.id, student.id])" /> 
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
