<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Breadcrumbs from '@/Components/Breadcrumbs.vue';
import { Head } from '@inertiajs/vue3';
import Table from '@/Components/Table.vue';
import TH from '@/Components/TH.vue';
import { formatDateTime } from '@/helpers/dates'
import StackTraceButton from '@/Components/StackTraceButton.vue'
import DeleteButton from '@/Components/DeleteButton.vue'

defineProps({
    logs: Array
});

const breadcrumbs = [
    {
        label: 'Logs',
        href: ''
    },
]


</script>

<template>
    <Head title="Logs" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight flex justify-between items-center">
                Logs
                <DeleteButton heading="Delete Logs" :admin="$page.props.auth.user?.admin ?? false" :permission="0" :href="route('log.destroy')" />    
            </h2>
        </template>
        <div>
            <Breadcrumbs :breadcrumbs="breadcrumbs" />
            <div class="py-4">
                <div class="sm:px-6 lg:px-8">
                    <div class="bg-white grid shadow-sm sm:rounded-lg p-4 sm:p-8">
                        <Table  :loading="false" :columns="4" :items_length="logs.length">
                            <template v-slot:head>
                                <tr class="border-b-2 border-gray-800">
                                    <TH heading="" width="w-24"></TH>
                                    <TH heading="Time" width="w-44"></TH>
                                    <TH heading="Type" width="w-44"></TH>
                                    <TH heading="Message" width="w-96"></TH>
                                </tr>
                                
                            </template>

                                <tr class="border-b border-gray-200" v-for="(log, index) in logs" :key="index">
                                    <td class="p-2 text-left">
                                        <StackTraceButton :stack_trace="log.stackTrace"  />
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ formatDateTime(new Date(log.timestamp)) }}
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ log.type }}
                                    </td>
                                    <td class="p-2 text-left">
                                        {{ log.message }}
                                    </td>
                                    <td class="p-2 text-right ">
                                        <span class="flex gap-2 items-center justify-end">
                                            
                                        </span>
                                    </td>
                                </tr>

                        </Table>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
