<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import { formatDate } from '@/helpers/dates'

const props = defineProps({
    menu_item: Object,
});

const breadcrumbs = [
    {
        label: 'Menu Items',
        href: route('menu_item.index')
    },
    {
        label: `${props.menu_item.name}`,
        href: ''
    }
]

</script>

<template>
    <Head title="Menu Item - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ menu_item.name }}
                <Link :href="route('menu_item.edit', menu_item.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ menu_item.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Meat</h3>
                            <p class="capitalize">{{ menu_item.meat }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Catering Company</h3>
                            <p><Link :href="route('catering_company.show', menu_item.catering_company.slug)" v-if="menu_item.catering_company">{{ menu_item.catering_company?.name }}</Link></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Description</h3>
                            <div class="wysiwyg-content" v-html="menu_item.description"></div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
