<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'

const props = defineProps({
    menu: Object,
});

const breadcrumbs = [
    {
        label: 'Menu Items',
        href: route('menu.index')
    },
    {
        label: `Menu from ${props.menu.starts_at} - ${props.menu.ends_at}`,
        href: ''
    }
]

</script>

<template>
    <Head title="Menu Item - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ menu.starts_at }}
                <Link :href="route('menu.edit', menu.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Catering Company</h3>
                            <p><Link :href="route('catering_company.show', menu.catering_company.slug)" v-if="menu.catering_company">{{ menu.catering_company?.name }}</Link></p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
