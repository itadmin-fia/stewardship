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
    students: Object,
    categories: Array,
});

let name = ref(route().params.name ?? '')
let student_number = ref(route().params.student_number ?? '')
let category = ref(route().params.category ?? '')
let sort = ref(route().params.sort ?? 'first_name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')

watch(name, throttle((value) => {
    refreshList()
}, 300))

watch(student_number, throttle((value) => {
    refreshList()
}, 300))

watch(category, (value) => refreshList())
const loading = ref(false)
const refreshList = () => {
    loading.value = true
    router.get(route('student.index'), { 
        only: ['students'],
        name: name.value, 
        student_number: student_number.value, 
        category: category.value, 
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
    refreshList()
}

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
        href: ''
    },
]


</script>

<template>
    <Head title="Students" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Students
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['student'] ?? 0" :href="route('student.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="4" :items_length="students.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="first_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Student Number" sort_label="student_number" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Category" sort_label="category_name" @setSort="setSort" width="w-48">
                                        
                                    </SortableTH>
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
                                            id="student_number"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="student_number"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <select
                                            id="name"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="category"
                                        >
                                        <option value="">- Select -</option>
                                        <option :value="category.id" v-for="category in categories">{{ category.name }}</option>
                                        </select>
                                    </td>
                                    
                                    
                                    <td></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="student in students.data" :key="student.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('student.show', student.id)">
                                            {{ student.first_name }} {{ student.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ student.student_number }}</td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('category.show', student.category_id)" v-if="student.category_id">
                                            {{ student.category_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['student'] ?? 0" :href="route('student.edit', student.id)" />
                                            <DeleteButton :heading="`Delete ${student.first_name} ${student.last_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['student'] ?? 0" :href="route('student.destroy', student.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="students" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
