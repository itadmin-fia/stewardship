<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'

const props = defineProps({
    staff: Object,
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
        label: 'Staff',
        href: route('staff.index')
    },
    {
        label: `${props.staff.first_name} ${props.staff.last_name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="Staff - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ staff.first_name }} {{ staff.last_name }}
                <Link :href="route('staff.edit', staff.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">First Name</h3>
                            <p>{{ staff.first_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Last Name</h3>
                            <p>{{ staff.last_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Category</h3>
                            <p><Link :href="route('category.show', staff.category_id)" v-if="staff.category_id">{{ staff.category?.code }} | {{ staff.category?.name }}</Link></p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
