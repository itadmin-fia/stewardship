<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';

const props = defineProps({
    category: Object,
});



const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Categories',
        href: route('category.index')
    },
    {
        label: props.category.name,
        href: ''
    }
]


</script>

<template>
    <Head title="Category - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ category.name }}
                <Link :href="route('category.edit', category.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ category.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Code</h3>
                            <p>{{ category.code }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Type</h3>
                            <p>{{ category.type }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4" v-if="category.students.length">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Students</h3>
                            <Table  :loading="false" :columns="3" :items_length="category.students?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="Student Number" width="w-14"></TH>
                                    <TH heading="" width="w-14"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="student in category.students ?? []" :key="student.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('student.show', student.id)">
                                            <p class="text-sm">{{ student.first_name }} {{ student.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ student.student_number }}</td>
                                    <td class="p-2 text-right "><Link :href="route('student.edit', student.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link></td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            <div class="py-4" v-if="category.staff.length">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Staff</h3>
                            <Table  :loading="false" :columns="2" :items_length="category.staff?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="" width="w-14"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="s in category.staff ?? []" :key="s.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', s.id)">
                                            <p class="text-sm">{{ s.first_name }} {{ s.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right "><Link :href="route('staff.edit', s.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link></td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
