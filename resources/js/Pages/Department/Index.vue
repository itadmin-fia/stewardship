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
    departments: Object,
});

let name = ref(route().params.name ?? '')
let head_of_department = ref(route().params.head_of_department ?? '')
let acting_head_of_department = ref(route().params.acting_head_of_department ?? '')
let leave_approver_for_department = ref(route().params.leave_approver_for_department ?? '')
let sort = ref(route().params.sort ?? 'name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')
console.log(sort);
const loading = ref(false)
watch(name, throttle((value) => getRecords(), 300))
watch(head_of_department, throttle((value) => getRecords(), 300))
watch(acting_head_of_department, throttle((value) => getRecords(), 300))
watch(leave_approver_for_department, throttle((value) => getRecords(), 300))

const getRecords = () => {
    loading.value = true
    router.get(route('department.index'), { 
        only: ['departments'],
        name: name.value, 
        sub_department: sub_department.value,
        head_of_department: head_of_department.value, 
        acting_head_of_department: acting_head_of_department.value, 
        leave_approver_for_department: leave_approver_for_department.value,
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
    getRecords()
}

const breadcrumbs = [
    {
        label: 'Administration',
        href: ''
    },
    {
        label: 'Departments',
        href: ''
    },
]

</script>

<template>
    <Head title="Departments" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Departments
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        <Table  :loading="loading" :columns="5" :items_length="departments.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="name" @setSort="setSort" width="w-56">
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Sub Department Of" sort_label="name" @setSort="setSort" width="w-56">
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Head" sort_label="head_of_department" @setSort="setSort" width="w-48">
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Acting Head" sort_label="acting_head_of_department" @setSort="setSort" width="w-48">
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Leave Approver" sort_label="leave_approver_for_department" @setSort="setSort" width="w-48">
                                    </SortableTH>
                                    <TH heading="" width="w-16">Staff</TH>
                                    <TH heading="" width="w-20"></TH>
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
                                            id="sub_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="sub_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="head_of_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="head_of_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="acting_head_of_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="acting_head_of_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1">
                                        <input
                                            id="leave_approver_for_department"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="leave_approver_for_department"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="department in departments.data" :key="department.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('department.show', department.id)">
                                            {{ department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left" >
                                        <Link :href="route('department.show', department.sub_department_id)" v-if="department.sub_department">
                                            {{ department.sub_department.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left" >
                                        <Link :href="route('staff.show', department.head_id)"v-if="department.head_of_department">
                                            {{ department.head_of_department.first_name }} {{ department.head_of_department.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', department.acting_head_id)" v-if="department.acting_head_of_department">
                                            {{ department.acting_head_of_department.first_name }} {{ department.acting_head_of_department.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        <Link :href="route('staff.show', department.leave_approver_id)" v-if="department.leave_approver_for_department">
                                            {{ department.leave_approver_for_department.first_name }} {{ department.leave_approver_for_department.last_name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">{{ department.staff_count }}</td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.show', department.id)" />
                                            <DeleteButton :heading="`Delete ${department.first_name} ${department.last_name}`" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['department'] ?? 0" :href="route('department.destroy', department.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="departments" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
