<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';

const props = defineProps({
    student: Object,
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
        label: 'Students',
        href: route('student.index')
    },
    {
        label: `${props.student.first_name} ${props.student.last_name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="Student - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ student.first_name }} {{ student.last_name }}
                <Link :href="route('student.edit', student.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">First Name</h3>
                            <p>{{ student.first_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Last Name</h3>
                            <p>{{ student.last_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Student Number</h3>
                            <p>{{ student.student_number }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Category</h3>
                            <p><Link :href="route('category.show', student.category_id)" v-if="student.category_id">{{ student.category?.code }} | {{ student.category?.name }}</Link></p>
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
                            <Table  :loading="false" :columns="3" :items_length="((student.family?.students?.length ?? 0) + (student.family?.guardians?.length ?? 0))">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Family Member Type" width="w-44"></TH>
                                    <TH heading="" width="w-44"></TH>
                                </tr>
                            </template>
                                <tr class="border-b border-gray-200" v-for="guardian in student.family?.guardians ?? []" :key="guardian.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('guardian.show', guardian.id)">
                                            <p class="text-sm">{{ guardian.first_name }} {{ guardian.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">Guardian</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <Link :href="route('student.edit', student.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
                                        </span>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-200" v-for="student in student.family?.students ?? []" :key="student.id">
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
