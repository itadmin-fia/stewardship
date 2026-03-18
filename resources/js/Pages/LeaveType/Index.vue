<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import CreateButton from '@/Components/CreateButton.vue';
import EditButton from '@/Components/EditButton.vue';
import DeleteButton from '@/Components/DeleteButton.vue';
import PaginationLinks from '@/Components/PaginationLinks.vue';
import Table from '@/Components/Table.vue';
import SmartTH from '@/Components/SmartTH.vue';
import SmartSearch from '@/Components/SmartSearch.vue';
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    leave_types: Object, // Paginated object
    all_types: Array,    // Non-paginated for the SmartSearch DB
});

const loading = ref(false);

// --- Table Configuration ---
const table = ref({
    columns: [
        { label: 'Leave Type Name', sortable: true, sort_label: 'name', width: 'w-64' },
        { label: 'Paid', sortable: true, sort_label: 'is_paid', width: 'w-24' },
        { label: 'Attachment', sortable: true, sort_label: 'requires_attachment', width: 'w-32' },
        { label: 'Neg. Balance', sortable: true, sort_label: 'allow_negative_balance', width: 'w-32' },
    ],
    filters: {
        search: route().params.search ?? '',
        field: route().params.field ?? '',
        id: route().params.id ?? '',
    },
    sort: route().params.sort ?? 'name',
    sort_direction: route().params.sort_direction ?? 'asc',
});

// --- Smart Search Logic ---
const buildSmartDB = () => {
    let $db = [];
    props.all_types.forEach((item) => {
        $db.push({ id: item.id, text: item.name, field: 'Name' });
    });
    return $db;
};

const refreshList = () => {
    loading.value = true;
    router.get(route('leave_type.index'), { 
        only: ['leave_types'],
        search: table.value.filters.search, 
        field: table.value.filters.field,
        id: table.value.filters.id,
        sort: table.value.sort, 
        sort_direction: table.value.sort_direction
    }, {
        preserveState: true,
        onSuccess: () => { loading.value = false; },
        onError: () => { loading.value = false; }
    });
};

const breadcrumbs = [
    { label: 'Leave Management', href: '' },
    { label: 'Admin', href: '' },
    { label: 'Leave Types', href: 'leave_type.index' },
];
</script>

<template>
    <Head title="Leave Types" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Leave Types
                <CreateButton 
                    tooltip="Create Leave Type"
                    :admin="$page.props.auth.user.admin" 
                    :permission="$page.props.auth.user.role?.permissions?.['leave_type'] ?? 0" 
                    :href="route('leave_type.create')" 
                    :dynamic="true"
                />
            </h2>
        </template>

        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white shadow-sm sm:rounded-lg p-4 sm:p-8 grid">
                        
                        <SmartSearch :table="table" :buildDbMethod="buildSmartDB" @refresh="refreshList" v-model="table.filters.search" />

                        <Table :loading="loading" :columns="table.columns.length" :items_length="props.leave_types.data.length" :min_width="1000">
                            <template v-slot:head>
                                <SmartTH :table="table" @refresh="refreshList" />
                            </template>

                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition" v-for="type in props.leave_types.data" :key="type.id">
                                <td class="p-2 font-medium text-gray-900">{{ type.name }}</td>
                                <td class="p-2 text-left">
                                    <span :class="type.is_paid ? 'text-green-600 font-semibold' : 'text-gray-400'">
                                        {{ type.is_paid ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-2 text-left">
                                    <span :class="type.requires_attachment ? 'text-amber-600 font-semibold' : 'text-gray-400'">
                                        {{ type.requires_attachment ? 'Required' : 'None' }}
                                    </span>
                                </td>
                                <td class="p-2 text-left">
                                    <span :class="type.allow_negative_balance ? 'text-blue-600' : 'text-gray-400'">
                                        {{ type.allow_negative_balance ? 'Allowed' : 'No' }}
                                    </span>
                                </td>
                                <td class="p-2 text-right">
                                    <div class="flex gap-2 items-center justify-end">
                                        <EditButton 
                                            :admin="$page.props.auth.user.admin" 
                                            :permission="$page.props.auth.user.role?.permissions?.['leave_type'] ?? 0" 
                                            :href="route('leave_type.edit', type.id)" 
                                            :dynamic="true"
                                        />
                                        <DeleteButton 
                                            :heading="`Delete ${type.name}`" 
                                            :admin="$page.props.auth.user.admin" 
                                            :permission="$page.props.auth.user.role?.permissions?.['leave_type'] ?? 0" 
                                            :href="route('leave_type.destroy', type.id)" 
                                            :message="'Deleting the Leave Type will only perform a soft delete to leave existing Leave Requests intact. \n\nType <b>' + type.name + '</b> below to confirm deletion.'" 
                                            :confirm="type.name"
                                        />
                                    </div>
                                </td>
                            </tr>
                        </Table>

                        <PaginationLinks :pagination="leave_types" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>