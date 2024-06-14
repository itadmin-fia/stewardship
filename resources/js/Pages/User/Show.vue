<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'

const props = defineProps({
    user: Object,
});

const breadcrumbs = [
    {
        label: 'Users',
        href: route('user.index')
    },
    {
        label: `${props.user.first_name} ${props.user.last_name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="User - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ user.first_name }} {{ user.last_name }}
                <Link :href="route('user.edit', user.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">First Name</h3>
                            <p>{{ user.first_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Last Name</h3>
                            <p>{{ user.last_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Email</h3>
                            <p><a :href="`mailto:{{ user.email }}`">{{ user.email }}</a></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Role</h3>
                            <p><Link :href="route('role.show', user.role_id)" v-if="user.role_id">{{ user.role?.name }}</Link></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Notifications</h3>
                            <ul class="columns-3xs">
                                <li v-for="notification in user.notifications" :key="notification.id">{{ notification.name }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
