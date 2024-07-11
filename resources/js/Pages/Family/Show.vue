<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import AddStaffToFamily from '@/Components/AddStaffToFamily.vue';
import AddGuardianToFamily from '@/Components/AddGuardianToFamily.vue';
import AddStudentToFamily from '@/Components/AddStudentToFamily.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';

const props = defineProps({
    family: Object,
});



const breadcrumbs = [
    {
        label: 'Families',
        href: route('family.index')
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
                <Link :href="route('family.edit', family.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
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
                    </div>
                </div>
            </div>
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500 flex justify-between items-center">
                                Staff
                                <AddStaffToFamily :family="family" />
                            </h3>
                            <Table  :loading="false" :columns="2" :items_length="family.staff?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="staff in family.staff ?? []" :key="staff.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', staff.id)">
                                            <p class="text-sm">{{ staff.first_name }} {{ staff.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('staff.edit', staff.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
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
                                <AddGuardianToFamily :family="family" />
                            </h3>
                            <Table  :loading="false" :columns="2" :items_length="family.guardians?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="guardian in family.guardians ?? []" :key="guardian.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('guardian.show', guardian.id)">
                                            <p class="text-sm">{{ guardian.first_name }} {{ guardian.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('guardian.edit', guardian.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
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
                                <AddStudentToFamily :family="family" />
                            </h3>
                            <Table  :loading="false" :columns="3" :items_length="family.students?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Student Number" width="w-44"></TH>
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
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('student.edit', student.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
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
