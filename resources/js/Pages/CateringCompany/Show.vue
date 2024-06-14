<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';

const props = defineProps({
    catering_company: Object,
});



const breadcrumbs = [
    {
        label: 'Catering Companies',
        href: route('catering_company.index')
    },
    {
        label: props.catering_company.name,
        href: ''
    }
]


</script>

<template>
    <Head title="Role - Show" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                {{ catering_company.name }}
                <Link :href="route('catering_company.edit', catering_company.slug)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link>
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Name</h3>
                            <p>{{ catering_company.name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Contact</h3>
                            <p>{{ catering_company.contact?.first_name }} {{ catering_company.contact?.last_name }}</p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Email</h3>
                            <p><a :href="`mailto:{{ catering_company.contact.email }}`" v-if="catering_company.contact?.email">{{ catering_company.contact.email }}</a></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Phone</h3>
                            <p><a :href="`tel:+{{ catering_company.contact.phone }}`" v-if="catering_company.contact?.phone">{{ catering_company.contact.phone }}</a></p>
                        </div>
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Mobile</h3>
                            <p><a :href="`tel:+{{ catering_company.contact.mobile }}`" v-if="catering_company.contact?.mobile">{{ catering_company.contact.mobile }}</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="py-4" v-if="catering_company.caterers.length">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-4 sm:p-8 grid gap-4">
                        <div>
                            <h3 class="uppercase text-xs font-bold text-primary-500">Caterers</h3>
                            <Table  :loading="false" :columns="2" :items_length="catering_company.caterers?.length ?? 0">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="Name" width="w-64"></TH>
                                    <TH heading="" width="w-14"></TH>
                                </tr>
                            </template>

                                <tr class="border-b border-gray-200" v-for="caterer in catering_company.caterers ?? []" :key="caterer.id">
                                    <td class="p-2 text-left">
                                        <Link :href="route('caterer.show', caterer.id)">
                                            <p class="text-sm">{{ caterer.first_name }} {{ caterer.last_name }}</p>
                                        </Link>
                                    </td>
                                    <td class="p-2 text-right "><Link :href="route('caterer.edit', caterer.id)" class="bg-gray-800 text-white text-sm p-2 rounded">Edit</Link></td>
                                </tr>
                                
                        </Table>
                        </div>
                        
                        
                    </div>
                </div>
            </div>
            
        </div>
    </AuthenticatedLayout>
</template>
