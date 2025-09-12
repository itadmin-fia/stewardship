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
    purchase_order: Object,
    priorities: Array,
    statuses: Array,
    currentPage: String,
});



const breadcrumbs = [
    {
        label: 'Purchase Orders',
        href: route('purchase_order.index', {'page': props.currentPage})
    },
    {
        label: props.purchase_order.name,
        href: ''
    }
]


</script>

<template>
    <Head title="Purchase Order - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ department.name }}
                <EditButton :admin="$page.props.auth.user.admin" :permission="$page.props.auth.user.role?.permissions?.['purchase_order'] ?? 0" :href="route('purchase_order.edit', purchase_order.id)" />
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Department</h3>
                            <p>
                                <Link :href="route('department.show', purchase_order.department?.id)" v-if="purchase_order.department">
                                    {{ purchase_order.department.name }}
                                </Link>
                                <span class="text-red-600" v-else>None</span>
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Project Description</h3>
                            <p>
                                {{ purchase_order.description }}
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Date</h3>
                            <p>
                                {{ purchase_order.date }}
                            </p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Supplier</h3>
                            <p>
                                {{ purchase_order.supplier }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
