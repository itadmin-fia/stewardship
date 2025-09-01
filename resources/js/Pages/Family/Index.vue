<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import AddStaffToFamily from '@/Components/AddStaffToFamily.vue';
import AddGuardianToFamily from '@/Components/AddGuardianToFamily.vue';
import AddStudentToFamily from '@/Components/AddStudentToFamily.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3'
import throttle from 'lodash/throttle'
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import SortableTH from '@/Components/SortableTH.vue';
import TH from '@/Components/TH.vue';

defineProps({
    families: Object,
    categories: Array,
    meal_types: Array,
    notifications: Array,
    meat_types: Array,
});

let name = ref(route().params.name ?? '')
let code = ref(route().params.code ?? '')
let sort = ref(route().params.sort ?? 'name')
let sort_direction = ref(route().params.sort_direction ?? 'asc')
const loading = ref(false)
watch(name, throttle((value) => getRecords(), 300))

const getRecords = () => {
    loading.value = true
    router.get(route('family.index'), { 
        only: ['families'],
        name: name.value, 
        code: code.value, 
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
        label: 'People',
        href: ''
    },
    {
        label: 'Families',
        href: ''
    },
]
const form = useForm({});
const block = (family) => {
    form.transform((data) => ({
    })).post(route('family.block', family.id), {preserveScroll: true})
};

const unblock = (family) => {
    form.transform((data) => ({
    })).delete(route('family.unblock', family.id), {preserveScroll: true})
};


</script>

<template>
    <Head title="Families" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Families
                <CreateButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.create')" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white grid shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <Table  :loading="loading" :columns="7" :items_length="families.data.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Name" sort_label="name" @setSort="setSort" width="w-44">
                                        
                                    </SortableTH>
                                    <SortableTH :sort="sort" :sort_direction="sort_direction" heading="Code" sort_label="code" @setSort="setSort" width="w-32">
                                        
                                    </SortableTH>
                                    <TH heading="" width="w-72">Staff</TH>
                                    <TH heading="" width="w-72">Guardians</TH>
                                    <TH heading="" width="w-80">Students</TH>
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
                                            id="code"
                                            type="text"
                                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm text-xs"
                                            v-model="code"
                                            placeholder="Search"
                                        />
                                    </td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                    <td class="px-2 py-1"></td>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="family in families.data" :key="family.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('family.show', family.id)">
                                            {{ family.name }}
                                        </Link>
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ family.code }}
                                    </td>
                                    <td class="p-2 text-left">
                                        <div class="flex items-center gap-4">
                                            <AddStaffToFamily 
                                            :family="family" 
                                            :meal_types="meal_types"
                                            :meat_types="meat_types"
                                            :notifications="notifications"
                                            :categories="categories.filter(c => c.type == 'staff')"
                                            />
                                            <div class="grid gap-2">
                                                <Link :href="route('staff.show', staff.id)" v-for="staff in family.staff">
                                                    {{ staff.first_name }} {{ staff.last_name }}
                                                </Link>
                                            </div>

                                        </div>
                                    </td>
                                    <td class="p-2 text-left">
                                        <div class="flex items-center gap-4">
                                            <AddGuardianToFamily 
                                            :family="family" 
                                            :notifications="notifications"
                                            :categories="categories.filter(c => c.type == 'staff')"
                                            />
                                            <div class="grid gap-2">
                                                <Link :href="route('guardian.show', guardian.id)" v-for="guardian in family.guardians">
                                                    {{ guardian.first_name }} {{ guardian.last_name }}
                                                </Link>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-2 text-left">
                                        <div class="flex items-center gap-4">
                                            <AddStudentToFamily 
                                            :family="family" 
                                            :meal_types="meal_types"
                                            :meat_types="meat_types"
                                            :notifications="notifications"
                                            :categories="categories.filter(c => c.type == 'student')"
                                            />
                                            <div class="grid gap-2">
                                                <Link :href="route('student.show', student.id)" v-for="student in family.students">
                                                    {{ student.first_name }} {{ student.last_name }}
                                                </Link>
                                            </div>

                                        </div>
                                    </td>
                                    <td class="p-2 text-right">
                                        <span class="flex gap-2 items-center justify-end">
                                        <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="unblock(family)"
                                        v-if="family.blocked_from_ordering"
                                        >Unblock</button>
                                        <button class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-primary-500 active:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition ease-in-out duration-150" @click.prevent="block(family)"
                                        v-else
                                        >Block</button>
                                        
                                            <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.edit', family.id)" />
                                            <DeleteButton heading="Delete Category" :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['family'] ?? 0" :href="route('family.destroy', family.id)" />    
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                        <PaginationLinks :pagination="families" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
